<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        // Spatie Permission umumnya expose role lewat relasi `roles`, bukan field `role`
        // jadi kita normalisasi supaya Inertia mengirim `auth.user.role` sebagai string.
        $normalizedUser = null;
        if ($user) {
            $user->loadMissing('roles');

            $normalizedUser = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'role' => $user->roles->first()?->name,
                'roles' => $user->roles->map(fn ($role) => [
                    'id' => $role->id,
                    'name' => $role->name,
                ])->values(),
            ];
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $normalizedUser,
                // Ubah baris ini agar mengambil permission dari Role-nya juga:
                'permissions' => $request->user() ? $request->user()->getAllPermissions()->pluck('name') : [],
                'roles' => $request->user() ? $request->user()->getRoleNames() : [],
            ],
        ]);
    }
}
