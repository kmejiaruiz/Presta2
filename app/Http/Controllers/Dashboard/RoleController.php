<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Jobs\SyncRolePermissionJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): Response
    {
        $roles = Role::query()
            ->with('permissions:id,name')
            ->where('name', '!=', UserRoleEnum::ROOT)
            ->get(['id', 'name']);

        $roles = $roles->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')->toArray(),
            ];
        });

        return Inertia::render('dashboard/role/role-index', [
            'roles' => $roles,
            'permissions' => Permission::all(['id', 'name', 'group'])->groupBy('group'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        SyncRolePermissionJob::dispatch();

        return back();
    }

    public function update(RoleRequest $request): RedirectResponse
    {
        foreach ($request->get('roles') as $role) {
            $found = Role::findById($role['id']);
            $found->syncPermissions($role['permissions'] ?? []);
        }

        return back();
    }
}
