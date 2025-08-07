<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::query()
            ->when(
                $request->get('status') === 'NO_AUTORIZADO',
                fn ($query) => $query->whereNull('authorized_by')
            )
            ->when(
                $request->get('status') === 'EN_CURSO',
                fn ($query) => $query->whereNotNull('authorized_by')
                    ->whereDate('start_date', '<=', now()->format('Y-m-d'))
                    ->whereDate('end_date', '>=', now()->format('Y-m-d'))
                    ->where('total_amount', '>', function ($query) {
                        $query->selectRaw('SUM(amount_paid)')
                            ->from('payments')
                            ->whereColumn('payments.loan_id', 'loans.id');
                    })
            )
            ->when(
                $request->get('status') === 'COMPLETADO',
                fn ($query) => $query->whereNotNull('authorized_by')
                    ->where('total_amount', '<=', function ($query) {
                        $query->selectRaw('SUM(amount_paid)')
                            ->from('payments')
                            ->whereColumn('payments.loan_id', 'loans.id');
                    })
            )
            ->when(
                $request->get('status') === 'EXPIRADO',
                fn ($query) => $query->whereNotNull('authorized_by')
                    ->whereDate('end_date', '<', now()->format('Y-m-d'))
                    ->where('total_amount', '>', function ($query) {
                        $query->selectRaw('SUM(amount_paid)')
                            ->from('payments')
                            ->whereColumn('payments.loan_id', 'loans.id');
                    })
            )
            ->when(
                $request->get('client'),
                fn ($query, $value) => $query->whereHas('client', function ($query) use ($value) {
                    $query->where('name', 'like', "%{$value}%")
                        ->orWhere('identification_number', 'like', "%{$value}%")
                        ->orWhere('phone', 'like', "%{$value}%");
                })
            )
            ->when(
                auth()->user()->hasRole(UserRoleEnum::GESTOR_DE_COBRO),
                fn ($query) => $query->onlyMyLoan()
            )
            ->with(['client:id,name'])
            ->orderBy('authorized_by')
            ->latest()
            ->paginate();

        return Inertia::render('dashboard/loan/loan-index', [
            'loans' => $loans,
        ]);
    }
}
