<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'role_id' => 1,
                'name' => 'Sebastian Caicedo',
                'email' => 'sebasadmin@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 3,
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 3,
                'name' => 'Jane Doe',
                'email' => 'jane.doe@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 3,
                'name' => 'Alice Manager',
                'email' => 'alice.manager@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 3,
                'name' => 'Bob Manager',
                'email' => 'bob.manager@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Charlie Aponte',
                'email' => 'charlie@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'David Giraldo',
                'email' => 'david@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Emma Guason',
                'email' => 'emma@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Frank Garcia',
                'email' => 'frank@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Grace Galindo',
                'email' => 'grace@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Henry Borrero',
                'email' => 'henry@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Ivy Kuin',
                'email' => 'ivy@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Jack Jackson',
                'email' => 'jack@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Karen Ulloa',
                'email' => 'karen@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'role_id' => 2,
                'name' => 'Liam Malik',
                'email' => 'liam@example.com',
                'password' => Hash::make('password'),
            ],
        ]);
    }
}
