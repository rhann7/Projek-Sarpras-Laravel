<?php

namespace App\Http\Controllers;

use App\Filters\BorrowingFilters;
use App\Http\Requests\BorrowingRequest;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = BorrowingFilters::apply($request)
            ->with('details.unit.item', 'details.unit.location')
            ->latest()
            ->get();

        $statusOptions = [
            ['value' => 'pending', 'label' => 'Menunggu'],
            ['value' => 'approved', 'label' => 'Disetujui'],
            ['value' => 'rejected', 'label' => 'Ditolak'],
        ];

        return $this->jsonOrView(
            ['data' => $borrowings],
            'borrowings.index',
            compact('borrowings', 'statusOptions')
        );
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('user', 'details.unit.item');

        return $this->jsonOrView(
            ['data' => $borrowing],
            'borrowings.show',
            compact('borrowing')
        );
    }

    public function getByCart($cartId)
    {
        $borrowing = Borrowing::with(['details.unit.item', 'details.unit.location'])
            ->where('cart_id', $cartId)
            ->where('status', '!=', 'returned')
            ->first();

        if (!$borrowing) {
            return response()->json(['message' => 'Borrowing not found'], 404);
        }

        return response()->json(['data' => $borrowing]);
    }

    public function store(BorrowingRequest $request)
    {
        $user = Auth::user();

        $cart = $user->carts()
            ->where('status', 'active')
            ->where('id', $request->cart_id)
            ->with('cartItems.unit')->first();

        if (!$cart || $cart->cartItems->isEmpty()) {
            return back()->withErrors('Keranjang kosong atau tidak ditemukan.');
        }

        $borrowingData = $request->only(['cart_id', 'borrowed_at', 'returned_at', 'description']);
        $borrowingData['user_id'] = $user->id;
        $borrowingData['status'] = 'pending';

        $borrowing = Borrowing::create($borrowingData);

        foreach ($cart->cartItems as $cartItem) {
            BorrowingDetail::create([
                'borrowing_id' => $borrowing->id,
                'unit_id'      => $cartItem->unit_id,
            ]);

            $cartItem->unit->update(['status' => 'reserved']);
        }

        $cart->update(['status' => 'submitted']);

        $this->logActivity(
            Auth::id(),
            'Pembuatan',
            'Borrowing',
            $borrowing->id,
            "Pengajuan peminjaman oleh {$user->name}."
        );

        return $this->jsonOrView(
            ['data' => $borrowing],
            redirect()->route('borrowings.index')
        );
    }

    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return response()->json(['Error' => 'Peminjaman ini sudah diproses.'], 422);
        }

        $borrowing->update(['status' => 'approved']);

        $borrowing->loadMissing('details.unit.item');
        $borrowing->details->each(
            fn($detail) =>
            optional($detail->unit)->update(['status' => 'borrowed'])
        );

        $this->logActivity(
            $borrowing->user_id,
            'Penerimaan',
            'Borrowing',
            $borrowing->id,
            'Peminjaman oleh ' . $borrowing->user->name . ' disetujui.'
        );

        return $this->jsonOrView(
            ['message' => 'Peminjaman disetujui.'],
            redirect()->route('borrowings.index')
        );
    }

    public function reject(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return response()->json(['Error' => 'Peminjaman ini sudah diproses.'], 422);
        }

        $borrowing->update(['status' => 'rejected']);

        $borrowing->loadMissing('details.unit');
        $borrowing->details->each(
            fn($detail) =>
            optional($detail->unit)->update(['status' => 'available'])
        );

        if ($borrowing->cart) {
            $borrowing->cart->cartItems()->delete();
            $borrowing->cart->update(['status' => 'active']);
        }

        $this->logActivity(
            $borrowing->user_id,
            'Penolakan',
            'Borrowing',
            $borrowing->id,
            'Peminjaman oleh ' . $borrowing->user->name . ' ditolak.'
        );

        return $this->jsonOrView(
            ['message' => 'Peminjaman ditolak.'],
            redirect()->route('borrowings.index')
        );
    }

    public function destroy(Borrowing $borrowing)
    {
        $borrowing->loadMissing('details.unit');

        $borrowing->details->each(function ($detail) {
            if ($detail->unit && in_array($detail->unit->status, ['reserved', 'borrowed'])) {
                $detail->unit->update(['status' => 'available']);
            }
        });

        $borrowing->details()->delete();
        $borrowing->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'Borrowing',
            $borrowing->id,
            'Peminjaman dihapus oleh admin.'
        );

        return redirect()->route('borrowings.index');
    }
}