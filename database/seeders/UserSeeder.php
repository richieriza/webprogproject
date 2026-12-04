<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'role' => 'admin',
            'username' => 'admin',
            'full_name' => 'Aku Admin',
            'email' => 'adminTokapedia@binus.ac.id',
            'password' => bcrypt('admin123'),
            'address' => 'Jl. Raya Kb. Jeruk No.27, RT.1/RW.9, Kemanggisan, Kec. Palmerah, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11530',
        ]);

        User::create([
            'role' => 'member',
            'username' => 'member',
            'full_name' => 'Kau Member',
            'email' => 'memberTokapedia@binus.ac.id',
            'password' => bcrypt('member123'),
            'address' => 'Jl. Kyai H. Syahdan No.9, RT.6/RW.12, Kemanggisan, Kec. Palmerah, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11480'
        ]);
    }
}
