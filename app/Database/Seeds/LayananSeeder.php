<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_layanan' => 'Cuci + Kering',
                'harga_per_kg' => 7000,
                'estimasi_hari' => 2,
                'deskripsi' => 'Cuci dan dikeringkan saja',
            ],
            [
                'nama_layanan' => 'Cuci + Setrika',
                'harga_per_kg' => 10000,
                'estimasi_hari' => 3,
                'deskripsi' => 'Cuci, kering, dan disetrika rapi',
            ],
            [
                'nama_layanan' => 'Express (1 Hari)',
                'harga_per_kg' => 15000,
                'estimasi_hari' => 1,
                'deskripsi' => 'Selesai dalam 1 hari',
            ],
            [
                'nama_layanan' => 'Cuci Sepatu',
                'harga_per_kg' => 25000,
                'estimasi_hari' => 3,
                'deskripsi' => 'Cuci sepatu per pasang',
            ],
        ];

        // Simple Queries
        $this->db->table('layanan')->insertBatch($data);
    }
}
