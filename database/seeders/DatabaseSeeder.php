<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@stockopname.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Staff user
        User::create([
            'name' => 'Staff',
            'email' => 'staff@stockopname.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // Sample inventory
        $items = [
            ['name' => 'Ayam', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Protein', 'qty' => 10, 'low_at' => 2],
            ['name' => 'Ikan', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Protein', 'qty' => 5, 'low_at' => 1],
            ['name' => 'Daging', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Protein', 'qty' => 3, 'low_at' => 1],
            ['name' => 'Udang', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Protein', 'qty' => 2, 'low_at' => 0.5],
            ['name' => 'Cumi', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Protein', 'qty' => 1.5, 'low_at' => 0.5],
            ['name' => 'Bayam', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Vegetable', 'qty' => 3, 'low_at' => 1],
            ['name' => 'Wortel', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Vegetable', 'qty' => 5, 'low_at' => 1],
            ['name' => 'Tomat', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Vegetable', 'qty' => 4, 'low_at' => 1],
            ['name' => 'Nasi Putih', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Karbohidrat', 'qty' => 8, 'low_at' => 2],
            ['name' => 'Kentang', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Karbohidrat', 'qty' => 6, 'low_at' => 1],
            ['name' => 'Jeruk', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Fruits', 'qty' => 3, 'low_at' => 1],
            ['name' => 'Susu Cair', 'unit' => 'liter', 'type' => 'Wet Stock', 'sub_category' => 'Dairy', 'qty' => 4, 'low_at' => 1],
            ['name' => 'Keju', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Dairy', 'qty' => 2, 'low_at' => 0.5],
            ['name' => 'Daun Bawang', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Fresh Aromatic', 'qty' => 1.5, 'low_at' => 0.5],
            ['name' => 'Seledri', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Fresh Aromatic', 'qty' => 1, 'low_at' => 0.5],
            ['name' => 'Jahe', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Herbs&Paste', 'qty' => 2, 'low_at' => 0.5],
            ['name' => 'Bawang Putih', 'unit' => 'kg', 'type' => 'Wet Stock', 'sub_category' => 'Herbs&Paste', 'qty' => 3, 'low_at' => 1],
            ['name' => 'Beras', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Karbohidrat', 'qty' => 50, 'low_at' => 10],
            ['name' => 'Tepung Terigu', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Karbohidrat', 'qty' => 10, 'low_at' => 2],
            ['name' => 'Mie Kering', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Karbohidrat', 'qty' => 8, 'low_at' => 2],
            ['name' => 'Tahu Goreng', 'unit' => 'pcs', 'type' => 'Dry Stock', 'sub_category' => 'Protein', 'qty' => 20, 'low_at' => 5],
            ['name' => 'Tempe', 'unit' => 'pcs', 'type' => 'Dry Stock', 'sub_category' => 'Protein', 'qty' => 15, 'low_at' => 5],
            ['name' => 'Minyak Goreng', 'unit' => 'liter', 'type' => 'Dry Stock', 'sub_category' => 'Minyak&Sauce', 'qty' => 12, 'low_at' => 3],
            ['name' => 'Saos Sambal', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Minyak&Sauce', 'qty' => 8, 'low_at' => 2],
            ['name' => 'Saos Tomat', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Minyak&Sauce', 'qty' => 6, 'low_at' => 2],
            ['name' => 'Kecap Manis', 'unit' => 'liter', 'type' => 'Dry Stock', 'sub_category' => 'Minyak&Sauce', 'qty' => 5, 'low_at' => 1],
            ['name' => 'Kerupuk Udang', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Snack', 'qty' => 3, 'low_at' => 1],
            ['name' => 'Biskuit', 'unit' => 'pcs', 'type' => 'Dry Stock', 'sub_category' => 'Crackers', 'qty' => 24, 'low_at' => 6],
            ['name' => 'Sarden Kaleng', 'unit' => 'kaleng', 'type' => 'Dry Stock', 'sub_category' => 'Canned', 'qty' => 24, 'low_at' => 6],
            ['name' => 'Teh Kotak', 'unit' => 'pcs', 'type' => 'Dry Stock', 'sub_category' => 'Drink', 'qty' => 30, 'low_at' => 10],
            ['name' => 'Kulit Pangsit', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Pastry', 'qty' => 3, 'low_at' => 1],
            ['name' => 'Bumbu Instan', 'unit' => 'pcs', 'type' => 'Dry Stock', 'sub_category' => 'Herbs&Spices', 'qty' => 30, 'low_at' => 10],
            ['name' => 'Merica Bubuk', 'unit' => 'kg', 'type' => 'Dry Stock', 'sub_category' => 'Herbs&Spices', 'qty' => 2, 'low_at' => 0.5],
            ['name' => 'Gula Pasir', 'unit' => 'kg', 'type' => 'Karung/Ball', 'sub_category' => null, 'qty' => 20, 'low_at' => 5],
            ['name' => 'Garam', 'unit' => 'kg', 'type' => 'Karung/Ball', 'sub_category' => null, 'qty' => 5, 'low_at' => 1],
            ['name' => 'Telur', 'unit' => 'pcs', 'type' => 'Karung/Ball', 'sub_category' => null, 'qty' => 30, 'low_at' => 10],
            ['name' => 'Sabun Cuci Piring', 'unit' => 'liter', 'type' => 'Others', 'sub_category' => null, 'qty' => 5, 'low_at' => 1],
            ['name' => 'Pembersih Kaca', 'unit' => 'liter', 'type' => 'Others', 'sub_category' => null, 'qty' => 3, 'low_at' => 1],
            ['name' => 'Sabun Tangan', 'unit' => 'liter', 'type' => 'Others', 'sub_category' => null, 'qty' => 4, 'low_at' => 1],
            ['name' => 'Lap Microfiber', 'unit' => 'pcs', 'type' => 'Others', 'sub_category' => null, 'qty' => 10, 'low_at' => 3],
            ['name' => 'Kantong Sampah', 'unit' => 'pcs', 'type' => 'Others', 'sub_category' => null, 'qty' => 50, 'low_at' => 10],
        ];

        foreach ($items as $item) {
            InventoryItem::create($item + ['created_by' => 1]);
        }
    }
}
