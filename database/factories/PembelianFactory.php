<?php

namespace Database\Factories;

use App\Models\Pembelian;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembelianFactory extends Factory
{
    public function definition(): array
    {
        $jumlah = fake()->numberBetween(1, 100);
        $harga = fake()->numberBetween(5000, 50000);

        return [
            'supplier_id' => Supplier::inRandomOrder()->first()->id,
            'nomor_faktur' => fake()->unique()->numerify('FKT-####'),
            'tanggal_pembelian' => fake()->date(),
            'nama_obat' => fake()->randomElement([
                'Paracetamol',
                'Amoxicillin',
                'Ibuprofen',
                'Vitamin C',
                'Cetirizine',
                'Antasida',
                'Omeprazole',
                'Bodrex',
                'Panadol',
                'Betadine',
            ]),
            'jumlah' => $jumlah,
            'harga_beli' => $harga,
            'total' => $jumlah * $harga,
        ];
    }
}