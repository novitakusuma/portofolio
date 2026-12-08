<?php

use Illuminate\Database\Seeder;

class NamaGudangsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Model\Lokasi::insert([
            [
            'id'                =>1,
              'kd_lokasi'  		=> 'P',
              'nm_lokasi'		=> 'PABRIK',
            ],
            [
                'id'            =>2,
                'kd_lokasi'  		=> 'G',
                'nm_lokasi'		=> 'GUDANG',
            ],
            [
                'id'            =>3,
                'kd_lokasi'  		=> 'K',
                'nm_lokasi'		=> 'KANTIN',
            ],
            [
                'id'            =>4,
                'kd_lokasi'  		=> 'C',
                'nm_lokasi'		=> 'CAFE',
            ],
        ]);
    }
}
