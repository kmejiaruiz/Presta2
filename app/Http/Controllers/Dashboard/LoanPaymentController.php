<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoanPaymentRequest;
use App\Models\Loan;

class LoanPaymentController extends Controller
{
    public function update(LoanPaymentRequest $request, Loan $loan, int $payment)
    {
        if (auth()->user()->hasRole(UserRoleEnum::GESTOR_DE_COBRO) && $loan->users()->where('users.id', auth()->id())->doesntExist()) {
            abort(403, 'No estas autorizado para realizar esta acción');
        }

        $validated = $request->validated();
        $payment = $loan->payments()->findOrFail($payment);

        if (isset($validated['amount_paid']) && ! $payment->paid_at) {
            $validated['paid_at'] = now();
            $validated['user_id'] = auth()->id();
        }

        $payment->update($validated);

        return back();
    }
}
