<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['login' => 'Conf2027'],
            [
                'fullname' => 'Главный Администратор',
                'phone' => '8(999)000-00-00',
                'email' => 'admin@conf.ru',
                'password' => Hash::make('Demo77'),
                'role' => 'admin'
            ]
        );
    }
}