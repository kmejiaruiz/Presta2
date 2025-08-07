<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());

        $loans = Loan::query()
            ->isAuthorized()
            ->with([
                'client:id,name,address,phone',
                'payments' => fn ($query) => $query->date($date)->isPending()->select('payments.id', 'loan_id', 'amount_to_pay'),
            ])
            ->whereHas('payments', fn ($query) => $query->date($date)->isPending())
            ->when(
                auth()->user()->hasRole(UserRoleEnum::GESTOR_DE_COBRO),
                fn ($query) => $query->onlyMyLoan()
            )
            ->when(
                $request->get('client'),
                fn ($query, $value) => $query->whereHas('client', fn ($query) => $query->where('name', 'like', "%{$value}%"))
            )
            ->when(
                $request->get('frequency'),
                fn ($query, $value) => $query->where('frequency', $value)
            )
            ->select('id', 'client_id', 'frequency')
            ->paginate();

        return Inertia::render('dashboard/payments/payments-index', [
            'loans' => $loans,
            'frequencies' => Loan::FREQUENCIES,
        ]);
    }
}
