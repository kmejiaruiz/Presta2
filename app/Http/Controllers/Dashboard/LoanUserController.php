<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoanUserController extends Controller
{
    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $loan->users()->syncWithoutDetaching([$request->user_id]);

        return back();
    }

    public function destroy(Request $request, Loan $loan, User $user): RedirectResponse
    {
        $loan->users()->detach($user->id);

        return back();
    }
}
