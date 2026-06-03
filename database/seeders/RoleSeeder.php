<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'Admin', 'label' => 'admin', 'description' => 'Rol de Administrador'],
            ['name' => 'User', 'label' => 'user', 'description' => 'Rol de Usario Regular'],
            ['name' => 'Employee', 'label' => 'employee', 'description' => 'Rol de empleado regular'],
        ]);
    }
}
