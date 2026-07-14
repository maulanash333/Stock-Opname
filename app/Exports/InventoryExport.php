<?php

namespace App\Exports;

use App\Models\InventoryItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return InventoryItem::orderBy('type')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return ['Kategori', 'Nama Barang', 'Stok Tersedia', 'Satuan', 'Minimal Stok', 'Status'];
    }

    public function map($item): array
    {
        return [
            $item->type,
            $item->name,
            (float) $item->qty,
            $item->unit,
            (float) $item->low_at,
            $item->is_low_stock ? 'Low Stock' : 'Tersedia',
        ];
    }
}
