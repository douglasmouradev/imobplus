<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'imoveis.ver',
            'imoveis.gerenciar',
            'clientes.ver',
            'clientes.gerenciar',
            'leads.ver',
            'leads.gerenciar',
            'equipe.ver',
            'equipe.gerenciar',
            'financeiro.ver',
            'financeiro.gerenciar',
            'configuracoes.gerenciar',
            'billing.gerenciar',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $dono = Role::findOrCreate('dono');
        $dono->syncPermissions($permissions);

        $gerente = Role::findOrCreate('gerente');
        $gerente->syncPermissions([
            'imoveis.ver', 'imoveis.gerenciar',
            'clientes.ver', 'clientes.gerenciar',
            'leads.ver', 'leads.gerenciar',
            'equipe.ver',
            'financeiro.ver',
        ]);

        $corretor = Role::findOrCreate('corretor');
        $corretor->syncPermissions([
            'imoveis.ver',
            'clientes.ver', 'clientes.gerenciar',
            'leads.ver', 'leads.gerenciar',
        ]);

        Role::findOrCreate('super_admin');
    }
}
