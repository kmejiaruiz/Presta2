<?php

namespace Database\Seeders;

use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Kenet Picado',
                'username' => 'kenetpicado',
                'password' => 'password',
                'status' => UserStatusEnum::ACTIVO,
                'role' => UserRoleEnum::ROOT,
            ],
            [
                'name' => 'Jairo Paniagua',
                'username' => 'jairopaniagua',
                'password' => 'password',
                'status' => UserStatusEnum::ACTIVO,
                'role' => UserRoleEnum::ROOT,
            ],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => 'password',
                'status' => UserStatusEnum::ACTIVO,
                'role' => UserRoleEnum::GERENTE_GENERAL,
            ],
            [
                'name' => 'Gerente General',
                'username' => 'gerente',
                'password' => 'password',
                'status' => UserStatusEnum::ACTIVO,
                'role' => UserRoleEnum::CAJERO,
            ],
            [
                'name' => 'Gestor de Cobro',
                'username' => 'gestor',
                'password' => 'password',
                'status' => UserStatusEnum::ACTIVO,
                'role' => UserRoleEnum::GESTOR_DE_COBRO,
            ],
        ];

        foreach ($users as $user) {
            $created = User::create([
                'name' => $user['name'],
                'username' => $user['username'],
                'password' => $user['password'],
                'status' => $user['status'],
            ]);

            $created->assignRole($user['role']);
        }
    }
}
