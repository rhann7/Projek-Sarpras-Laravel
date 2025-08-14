<?php

namespace App\Services;

use App\Exports\SarprasExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\{User, Cart, Location, Category, Item, Unit, Used, Borrowing, Returning, Log};

class ExportService
{
    protected function getExportConfigs()
    {
        return [
            'users' => [
                'model' => User::class,
                'headings' => ['ID', 'Nama', 'Email', 'Role', 'Asal', 'Tanggal Dibuat'],
                'mappings' => ['id', 'name', 'email', 'role', 'origin', fn($row) => $row->created_at->format('Y-m-d H:i:s')],
                'filename' => 'users.xlsx'
            ],
            'locations' => [
                'model' => Location::class,
                'headings' => ['ID', 'Nama Lokasi', 'Tanggal Dibuat'],
                'mappings' => ['id', 'name', fn($row) => $row->created_at->format('Y-m-d H:i:s')],
                'filename' => 'locations.xlsx'
            ],
            'categories' => [
                'model' => Category::class,
                'headings' => ['ID', 'Nama Kategori', 'Tanggal Dibuat'],
                'mappings' => ['id', 'name', fn($row) => $row->created_at->format('Y-m-d H:i:s')],
                'filename' => 'categories.xlsx'
            ],
            'carts' => [
                'model' => Cart::class,
                'headings' => ['ID', 'Pemilik', 'Jumlah Keranjang', 'Tanggal'],
                'mappings' => ['id', 'user.name', fn($row) => $row->user->carts()->count(), fn($row) => $row->created_at->format('Y-m-d H:i:s')],
                'filename' => 'carts.xlsx'
            ],
            'items' => [
                'model' => Item::class,
                'headings' => ['ID', 'Nama Item', 'Merek', 'Asal Barang', 'Tipe', 'Kategori', 'Jumlah Unit', 'Tanggal Dibuat'],
                'mappings' => [
                    'id', 'name', 'brand', 'origin',
                    fn($row) => $row->reusable ? 'Sekali Pakai' : 'Bisa Digunakan Kembali',
                    fn($row) => $row->category->name ?? '-',
                    fn($row) => $row->units()->count(),
                    fn($row) => $row->created_at->format('Y-m-d H:i:s')
                ],
                'filename' => 'items.xlsx'
            ],
            'units' => [
                'model' => Unit::class,
                'headings' => ['ID', 'ID Induk Barang', 'Kode Unit', 'Nama Unit', 'Lokasi Unit', 'Kondisi', 'Tanggal Dibuat'],
                'mappings' => [
                    'id', 
                    fn($row) => $row->item->id, 'unit_code', 
                    fn($row) => $row->item, 
                    fn($row) => $row->location->name,
                    fn($row) => $row->condition ? 'Bagus' : 'Rusak',
                    fn($row) => $row->created_at->format('Y-m-d H:i:s')
                ],
                'filename' => 'units.xlsx'
            ],
            'useds' => [
                'model' => Used::class,
                'headings' => ['ID', 'ID Unit', 'Kode Unit', 'Nama Unit', 'Peminjam', 'ID Peminjaman', 'ID Pengembalian', 'Tanggal Peminnjaman - Pengembalian'],
                'mappings' => [
                    'id', 'unit_id', 'unit.unit_code', 'unit.item.name', 'user.name', 'borrowing_id', 'returning_id',
                    fn($row) => date('Y-m-d H:i:s', strtotime($row->borrowing->borrow_start)) . ' - ' . date('Y-m-d H:i:s', strtotime($row->returning->returned_at)),
                ],
                'filename' => 'used-items.xlsx'
            ],
            'borrowings' => [
                'model' => Borrowing::class,
                'headings' => ['ID', 'Peminjam', 'Jumlah Unit', 'Kode Unit Dipinjam', 'Tanggal Pinjam', 'Tanggal Kembali', 'Deskripsi'],
                'mappings' => [
                    'id', 'user.name',
                    fn($row) => $row->details->count(),
                    fn($row) => $row->details->map(fn($d) => $d->unit->unit_code ?? '-')->implode(', '),
                    fn($row) => date('Y-m-d H:i:s', strtotime($row->borrowed_at)),
                    fn($row) => date('Y-m-d H:i:s', strtotime($row->returned_at)),
                    'description'
                ],
                'filename' => 'borrowings.xlsx'
            ],
            'returnings' => [
                'model' => Returning::class,
                'headings' => ['ID', 'ID Keranjang', 'ID Peminjaman', 'Peminjam', 'Kode Unit Dikembalikan', 'Status Unit', 'Tanggal Kembali'],
                'mappings' => [
                    'id',
                    fn($row) => $row->details->map(fn($d) => $d->returning->borrowing->cart_id),
                    'borrowing_id', 'user.name',
                    fn($row) => $row->details->map(fn($d) => $d->unit->unit_code ?? '-')->implode(', '),
                    fn($row) => $row->details->groupBy('status')->map(function ($group, $status) {
                        $label = match ($status) {
                            'returned' => 'Dikembalikan', 'used' => 'Terpakai', default => ucfirst($status),
                        };
                        return count($group) . ' ' . $label;
                    })->implode(', '),
                    fn($row) => date('Y-m-d H:i:s', strtotime($row->returned_at))
                ],
                'filename' => 'returnings.xlsx'
            ]
        ];
    }

    public function export($type)
    {
        $exportConfigs = $this->getExportConfigs();

        if (!isset($exportConfigs[$type])) {
            throw new \Exception("Export type '{$type}' not found");
        }

        $config = $exportConfigs[$type];

        return Excel::download(
            new SarprasExport(
                $config['model'],
                $config['headings'],
                $config['mappings'],
                ucfirst($type)
            ),
            $config['filename']
        );
    }

    public function getAvailableExports()
    {
        return array_keys($this->getExportConfigs());
    }
}