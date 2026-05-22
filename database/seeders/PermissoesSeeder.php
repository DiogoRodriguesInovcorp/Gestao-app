<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissoesSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'clientes',
            'fornecedores',
            'contactos',
            'propostas',
            'encomendas',
            'encomendas_fornecedor',
            'faturas_fornecedor',
            'conta_corrente_clientes',
            'contas_bancarias',
            'arquivo',
            'calendario',
            'utilizadores',
            'permissoes',
            'configuracoes',
            'empresa',
            'logs',
            'artigos',
            'ordens_trabalho',
        ];

        foreach ($menus as $menu) {
            foreach (['create', 'read', 'update', 'delete'] as $acao) {
                Permission::firstOrCreate([
                    'name' => "$menu.$acao",
                ]);
            }
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);

        $admin->syncPermissions(Permission::all());

        $user = User::where('email', 'rodriguesdidi25@gmail.com')->first();

        if ($user) {
            $user->assignRole('admin');
        }
    }
}
