<?php

namespace App\Http\Controllers;

use App\Filters\UserFilters;
use App\Models\Cart;
use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function updatePasswordHandler(array & $validated)
    {
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
    }

    public function index(Request $request)
    {
        $users = UserFilters::apply($request)->get();
        $origins = UserFilters::origins();

        return $this->jsonOrView(
            ['data' => $users], 'users.index',
            compact('users', 'origins')
        );
    }

    public function show(User $user)
    {
        if ($user->role === 'admin' && Auth::id() !== $user->id) {
            return $this->errorResponse('Tidak dapat melihat data admin lain.', 403, 'users.index');
        }

        $carts = Cart::with('cartItems')->where('user_id', $user->id)->get();

        return $this->jsonOrView(
            ['data' => $user, 'cart' => $carts], 'users.show',
            compact('user', 'carts')
        );
    }

    public function create()
    {
        return view('users.create');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function auth()
    {
        return view('login');
    }

    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            ...$validated, 'password' => Hash::make($validated['password'])
        ]);

        $this->logActivity(
            Auth::id(),
            'Penambahan',
            'User',
            $user->id,
            "Registrasi {$user->name} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $user], redirect()->route('users.index')
        );
    }

    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();

        $this->updatePasswordHandler($validated);

        $user->update($validated);

        $this->logActivity(
            Auth::id(),
            'Pembaruan',
            'User',
            $user->id,
            "Pengeditan {$user->name} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $user], redirect()->route('users.index')
        );
    }

    public function destroy(User $user)
    {
        $user->delete();

        $this->logActivity(
            Auth::id(),
            'Penghapusan',
            'User',
            $user->id,
            "Penghapusan {$user->name} oleh admin."
        );

        return $this->jsonOrView(
            ['data' => $user], redirect()->route('users.index')
        );
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            if (request()->expectsJson()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Email atau password salah.'
                ], 401);
            }

            return back()->withErrors(['error' => 'Email atau password salah.']);
        }

        $this->logActivity(
            $user->id,
            'Login',
            'User',
            $user->id,
            "{$user->name} melakukan login."
        );

        Auth::login($user);

        $token = $user->createToken('authToken')->plainTextToken;

        return $this->jsonOrView(
            ['user' => $user, 'token' => $token], 
            redirect()->route('dashboard')
        );
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $this->logActivity($user->id, 'Logout', 'User', $user->id, "{$user->name} melakukan logout.");

            if ($user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            }
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}