<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CashCountRequest;
use App\Models\CashCount;
use App\Models\Denomination;
use App\Models\Payment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CashCountController extends Controller
{
    public function index(Request $request): Response
    {
        $cashCounts = CashCount::with(['creator:id,name', 'user:id,name'])
            ->latest()
            ->paginate();

        return Inertia::render('dashboard/cash-count/cash-count-index', [
            'cashCounts' => $cashCounts,
        ]);
    }

    public function create(Request $request): Response
    {
        $users = User::has('payments')->get(['id', 'name']);

        if ($request->filled(['from', 'to', 'user_id'])) {
            $payments = Payment::query()
                ->when(
                    $request->get('user_id'),
                    fn ($query, $value) => $query->where('user_id', $value)
                )
                ->whereBetween('paid_at', $request->only(['from', 'to']))
                ->selectRaw(' SUM(amount_paid) as total, COUNT(*) as count ')
                ->first();
        }

        return Inertia::render('dashboard/cash-count/cash-count-create', [
            'users' => $users,
            'payments' => $payments ?? null,
            'denominations' => Denomination::buildDenominations(),
        ]);
    }

    public function store(CashCountRequest $request)
    {
        $user = auth()->user();

        $cashCount = $user->cashCounts()->create($request->safe()->except('denominations'));

        $cashCount->denominations()->createMany($request->denominations);

        return redirect()->route('dashboard.cash-count.index');
    }

    public function show(CashCount $cashCount)
    {
        $pdf = Pdf::loadView('pdf.cash-count', [
            'cashCount' => $cashCount,
            'denominations' => $cashCount->denominations()
                ->orderBy('currency')
                ->orderBy('amount', 'desc')
                ->where('quantity', '>', 0)
                ->get(),
        ]);

        $pdf->setPaper('A4');

        return $pdf->download('arqueo-de-caja-'.$cashCount->code.'.pdf');
    }
}
