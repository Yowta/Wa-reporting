<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['kode_barang' => '001', 'nama' => 'Lip Cream Matte', 'merek' => 'Wardah'],
            ['kode_barang' => '002', 'nama' => 'Cheeklit Cream Blush', 'merek' => 'Emina'],
            ['kode_barang' => '003', 'nama' => 'Powerstay Matte Powder Foundation', 'merek' => 'Make Over'],
            ['kode_barang' => '004', 'nama' => 'Copy Paste Breathable Cushion', 'merek' => 'Somethinc'],
            ['kode_barang' => '005', 'nama' => 'Urban Lip Cream Matte', 'merek' => 'Implora'],
            ['kode_barang' => '006', 'nama' => 'Ultra Cover Cushion', 'merek' => 'Luxcrime'],
            ['kode_barang' => '007', 'nama' => 'Hi-Matte Lip Cream', 'merek' => 'Purbasari'],
            ['kode_barang' => '008', 'nama' => 'Magnifique Lip Liquide Matte', 'merek' => 'Madame Gie'],
            ['kode_barang' => '009', 'nama' => 'Lip Coat', 'merek' => 'BLP Beauty'],
            ['kode_barang' => '010', 'nama' => 'Perfect Matte Lip Coat', 'merek' => 'Dear Me Beauty'],
            ['kode_barang' => '011', 'nama' => 'Super Stay Matte Ink', 'merek' => 'Maybelline'],
            ['kode_barang' => '012', 'nama' => 'Infallible 24H Fresh Wear Foundation', 'merek' => 'L\'Oréal Paris'],
            ['kode_barang' => '013', 'nama' => 'ColorStay Foundation', 'merek' => 'Revlon'],
            ['kode_barang' => '014', 'nama' => 'Pro Filt\'r Soft Matte Foundation', 'merek' => 'Fenty Beauty'],
            ['kode_barang' => '015', 'nama' => 'Matte Lipstick', 'merek' => 'MAC Cosmetics'],
            ['kode_barang' => '016', 'nama' => 'Radiant Creamy Concealer', 'merek' => 'NARS'],
            ['kode_barang' => '017', 'nama' => 'Dior Addict Lip Glow', 'merek' => 'Dior Beauty'],
            ['kode_barang' => '018', 'nama' => 'Easy Bake Loose Powder', 'merek' => 'Huda Beauty'],
            ['kode_barang' => '019', 'nama' => 'Epic Ink Liner', 'merek' => 'NYX Professional Makeup'],
            ['kode_barang' => '020', 'nama' => 'Soft Pinch Liquid Blush', 'merek' => 'Rare Beauty'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['kode_barang' => $product['kode_barang']],
                $product
            );
        }
    }
}
