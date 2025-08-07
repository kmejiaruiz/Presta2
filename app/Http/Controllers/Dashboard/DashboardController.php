<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $wallet = Loan::query()
            ->whereNotNull('authorized_by')
            ->sum('total_amount');

        $totalAmountExpired = Loan::query()
            ->whereNotNull('authorized_by')
            ->whereDate('end_date', '<', now()->toDateString())
            ->leftJoin('payments', 'payments.loan_id', '=', 'loans.id')
            ->selectRaw('loans.id, loans.total_amount, COALESCE(SUM(payments.amount_paid), 0) as paid')
            ->groupBy('loans.id', 'loans.total_amount', 'loans.end_date', 'loans.authorized_by')
            ->havingRaw('loans.total_amount > COALESCE(SUM(payments.amount_paid), 0)')
            ->get()
            ->sum(fn ($loan) => $loan->total_amount - $loan->paid);

        $totalLate = Payment::query()
            ->join('loans', 'payments.loan_id', '=', 'loans.id')
            ->whereNotNull('loans.authorized_by')
            ->whereDate('loans.end_date', '>=', now()->toDateString())
            ->whereDate('payments.date_to_pay', '<', now()->toDateString())
            ->isPending()
            ->sum('payments.amount_to_pay');

        $stats = [
            [
                'group' => 'Clientes',
                'items' => [
                    [
                        'title' => 'Total',
                        'value' => Client::count(),
                    ],
                    [
                        'title' => 'Activos',
                        'value' => Client::query()
                            ->whereHas('loans', function ($query) {
                                $query->where('start_date', '<=', now()->format('Y-m-d'))
                                    ->where('end_date', '>=', now()->format('Y-m-d'));
                            })
                            ->count(),
                    ],
                    [
                        'title' => 'Vencidos',
                        'value' => Client::query()
                            ->whereHas('loans', function ($query) {
                                $query->whereNotNull('authorized_by')
                                    ->whereDate('end_date', '<', now()->format('Y-m-d'))
                                    ->where('total_amount', '>', function ($query) {
                                        $query->selectRaw('SUM(amount_paid)')
                                            ->from('payments')
                                            ->whereColumn('payments.loan_id', 'loans.id');
                                    });
                            })
                            ->count(),
                    ],
                ],
            ],
            [
                'group' => 'Prestamos',
                'items' => [
                    [
                        'title' => 'Cartera',
                        'value' => 'C$'.number_format($wallet, 2),
                        'description' => 'Total en prestamos con intereses',
                    ],
                    [
                        'title' => 'Monto vencido',
                        'value' => 'C$'.number_format($totalAmountExpired, 2),
                        'description' => 'Total en prestamos vencidos',
                    ],
                    [
                        'title' => 'Monto atrasado',
                        'value' => 'C$'.number_format($totalLate, 2),
                        'description' => 'Total en pagos atrasados',
                    ],
                ],
            ],
        ];

        $months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sept', 'Oct', 'Nov', 'Dic'];

        $clientsByMonth = Client::query()
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as total'))
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->get();

        $clients = [];

        foreach ($months as $key => $month) {
            $clients[] = $clientsByMonth->where('month', $key + 1)->sum('total') ?: 0;
        }

        return Inertia::render('index', [
            'stats' => $stats,
            'months' => $months,
            'clients' => $clients,
        ]);
    }
}
