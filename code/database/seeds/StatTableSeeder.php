<?php

use Illuminate\Database\Seeder;

class StatTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Model\Status_permintaan::insert([
            [
            'id'                =>1,
              'status'  		=> 'DIBUAT',
              'ket'		=> null,
            ],
            [
                'id'            =>2,
                'status'		=> 'CETAK',
                'ket'		=> null,
            ],
            [
                'id'            =>3,
                'status'		=> 'PENDING',
                'ket'		=> null,
            ],
            [
                'id'            =>4,
                'status'		=> 'BATAL',
                'ket'		=> null,
            ],
        ]);
    }
}
