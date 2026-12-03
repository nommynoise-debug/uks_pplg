<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

         User::updateOrCreate(
            ['email' => 'inilulu@ukatel.sch.id'],
            [
                'name' => 'lulululu',
                'password' => Hash::make('1234567890'),
            ]
        );
    }
}
