<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientLoanRequest;
use App\Models\Client;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClientLoanController extends Controller
{
    public function index(Client $client): Response
    {
        return Inertia::render('dashboard/client/loan/loan-index', [
            'client' => $client,
        ]);
    }

    public function create(Client $client): Response
    {
        return Inertia::render('dashboard/client/loan/loan-create', [
            'client' => $client,
        ]);
    }

    public function store(ClientLoanRequest $request, Client $client): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validated();

        $data['end_date'] = $data['start_date'];
        $data['user_id'] = auth()->id();

        if (auth()->user()->can('AUTORIZAR PRESTAMO')) {
            $data['authorized_by'] = auth()->id();
            $data['authorized_at'] = now();
        }

        $created = $client->loans()->create($data);

        $payments = [];
        $lastDate = $data['start_date'];

        for ($index = 0; $index < $data['payment_quantity']; $index++) {

            $amountToPay = $data['payment_amount'];

            if ($index === $data['payment_quantity'] - 1 && $data['last_payment_amount']) {
                $amountToPay = $data['last_payment_amount'];
            }

            $payments[] = [
                'amount_to_pay' => $amountToPay,
                'date_to_pay' => $lastDate,
            ];

            $lastDate = match ($data['frequency']) {
                'SEMANAL' => Carbon::parse($lastDate)->addWeek()->format('Y-m-d'),
                'QUINCENAL' => Carbon::parse($lastDate)->addDays(15)->format('Y-m-d'),
                'LUNES A VIERNES' => Carbon::parse($lastDate)->addWeekday()->format('Y-m-d'),
                default => $lastDate,
            };
        }

        $created->update([
            'end_date' => $payments[count($payments) - 1]['date_to_pay'],
        ]);

        $created->payments()->createMany($payments);

        return redirect()->route('dashboard.clients.loans.show', [
            'client' => $client->id,
            'loan' => $created->id,
        ]);
    }

    public function show(Client $client, int $loan): Response
    {
        $loan = $client->loans()->findOrFail($loan);

        return Inertia::render('dashboard/client/loan/loan-show', [
            'client' => $client,
            'loan' => $loan->load(['user', 'authorizer', 'users']),
            'payments' => $loan->payments()->orderBy('date_to_pay')->with('user:id,name')->get(),
            'media' => $loan->getMedia('garantias'),
            'users' => User::query()
                ->whereHas('roles', function ($query) {
                    $query->where('name', UserRoleEnum::GESTOR_DE_COBRO);
                })
                ->get(['id', 'name', 'username', 'status']),
        ]);
    }

    public function update(Request $request, $client, Loan $loan)
    {
        if ($request->get('action') === 'APROBAR') {
            $loan->update([
                'authorized_by' => auth()->id(),
                'authorized_at' => now(),
            ]);
        }

        if ($request->get('action') === 'ELIMINAR') {
            $loan->payments()->delete();
            $loan->clearMediaCollection('*');
            $loan->forceDelete();

            return redirect()->route('dashboard.clients.show', $client);
        }

        return back();
    }
}
