<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePasswordRequest;

class UpdatePasswordController extends Controller
{
    public function __invoke(UpdatePasswordRequest $request): \Illuminate\Http\RedirectResponse
    {
        auth()->user()->update([
            'password' => $request->get('password'),
        ]);

        return back();
    }
}
