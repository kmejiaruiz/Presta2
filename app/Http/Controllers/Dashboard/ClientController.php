<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClientController extends Controller
{
    public function index(Request $request): Response
    {
        $clients = Client::query()
            ->when(
                $request->get('name'),
                fn ($query, $name) => $query->where('name', 'like', "%{$name}%")
            )
            ->when(
                $request->get('phone'),
                fn ($query, $phone) => $query->where('phone', 'like', "%{$phone}%")
            )
            ->when(
                $request->get('status'),
                fn ($query, $status) => $query->where('status', $status)
            )
            ->when(
                $request->get('identification_number'),
                fn ($query, $from) => $query->where('identification_number', 'like', "%{$from}%")
            )
            ->when(
                auth()->user()->hasRole(UserRoleEnum::GESTOR_DE_COBRO),
                fn ($query) => $query->where('user_id', auth()->id())
                    ->orWhereHas('loans.users', function ($query) {
                        $query->where('users.id', auth()->id());
                    })
            )
            ->paginate();

        return Inertia::render('dashboard/client/client-index', [
            'clients' => $clients,
            'statuses' => User::STATUSES,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('dashboard/client/client-create', [
            'statuses' => User::STATUSES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request)
    {
        $created = auth()->user()->clients()->create($request->validated());

        return redirect()->route('dashboard.clients.show', ['client' => $created->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client): Response
    {
        $loans = $client
            ->loans()
            ->orderBy('authorized_by')
            ->when(
                auth()->user()->hasRole(UserRoleEnum::GESTOR_DE_COBRO),
                fn ($query) => $query->onlyMyLoan()
            )
            ->latest()
            ->paginate();

        return Inertia::render('dashboard/client/client-show', [
            'client' => $client->load('user'),
            'loans' => $loans,
            'media' => $client->getMedia('documents'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        return Inertia::render('dashboard/client/client-create', [
            'client' => $client,
            'statuses' => User::STATUSES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $request, Client $client)
    {
        $client->update($request->validated());

        return redirect()->route('dashboard.clients.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        //
    }
}
