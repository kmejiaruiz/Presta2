<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = User::query()
            ->orderByDesc('last_activity')
            ->with('roles:id,name')
            ->when(
                $request->get('name'),
                fn ($query, $value) => $query->where('name', 'like', "%{$value}%")
            )
            ->when(
                $request->get('status'),
                fn ($query, $value) => $query->where('status', $value)
            )
            ->when(
                $request->get('role'),
                fn ($query, $value) => $query->whereHas('roles', function ($query) use ($value) {
                    $query->where('name', $value);
                })
            )
            ->when(
                ! auth()->user()->hasRole(UserRoleEnum::ROOT),
                fn ($query) => $query->whereDoesntHave('roles', function ($query) {
                    $query->where('name', UserRoleEnum::ROOT->value);
                })
            )
            ->paginate();

        $roles = Role::query()
            ->when(
                ! auth()->user()->hasRole(UserRoleEnum::ROOT),
                fn ($query, $value) => $query->where('name', '!=', UserRoleEnum::ROOT)
            )
            ->get(['id', 'name']);

        return Inertia::render('dashboard/user/user-index', [
            'users' => $users,
            'roles' => $roles,
            'status' => UserStatusEnum::cases(),
            'resetPasswordUrlIndex' => Inertia::optional(function () use ($request) {
                return URL::temporarySignedRoute(
                    'reset-password.index',
                    now()->addMinutes(30),
                    ['username' => $request->get('username')]
                );
            }),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        $user->syncRoles($request->get('role'));

        return back();
    }
}
