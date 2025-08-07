<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function index()
    {
        return Inertia::render('dashboard/profile/profile-index');
    }

    public function update(ProfileRequest $request, $user)
    {
        auth()->user()->update($request->validated());

        return back();
    }
}
