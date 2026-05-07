<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Oli', 'Body', 'Kaki-kaki'];

        foreach ($categories as $cat){
            \App\Models\Sparepart::create([
                'name'  => "Oli 10w -30 $cat",
                'merk'  => "Shell $cat",
                'price' => 60000,
                'stock' => 50,
            ]);
        }
    }
}
