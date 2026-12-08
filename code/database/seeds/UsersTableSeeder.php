<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\User::insert([
            [
            'id'  			=> 1,
            'name'  			=> 'ROOT',
            'username'		=> 'it@fagetti',
            'email' 			=> 'it@fagetti.com',
            'password'		=> bcrypt('it123'),
            'akses'		    => 'root',
            'remember_token'	=> NULL,
            'created_at'      => \Carbon\Carbon::now(),
            'updated_at'      => \Carbon\Carbon::now()
            ],
            [
            'id'  			=> 2,
            'name'  			=> 'IVON',
            'username'		=> 'adm_pabrik',
            'email' 			=> 'adm_pabrik@fgt.com',
            'password'		=> bcrypt('12345678'),
            'akses'		    => 'P',
            'remember_token'	=> NULL,
            'created_at'      => \Carbon\Carbon::now(),
            'updated_at'      => \Carbon\Carbon::now()
            ],
            [
            'id'  			=> 3,
            'name'  			=> 'SUMARYONO',
            'username'		=> 'adm_gudang',
            'email' 			=> 'adm_gudang@fgt.com',
            'password'		=> bcrypt('12345678'),
            'akses'		    => 'G',
            'remember_token'	=> NULL,
            'created_at'      => \Carbon\Carbon::now(),
            'updated_at'      => \Carbon\Carbon::now()
            ],
            [
            'id'  			=> 4,
            'name'  			=> 'KANTIN',
            'username'		=> 'adm_kantin',
            'email' 			=> 'adm_kantin@fgt.com',
            'password'		=> bcrypt('12345678'),
            'akses'		    => 'K',
            'remember_token'	=> NULL,
            'created_at'      => \Carbon\Carbon::now(),
            'updated_at'      => \Carbon\Carbon::now()
            ]
        ]);
    }
}
