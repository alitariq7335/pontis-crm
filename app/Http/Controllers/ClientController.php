<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of all clients.
     */
    public function index()
    {
        $clients = Client::latest()->paginate(15);
        return view('crm/clients', compact('clients'));
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        return view('crm/createclient');
    }

    /**
     * Store a newly created client in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'status' => 'nullable|string|max:255',
            'scope_type' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'trade' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
            'lead_status' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'sp_name' => 'nullable|string|max:255',
            'sp_email' => 'nullable|email|max:255',
            'sp_phone' => 'nullable|string|max:255',
        ]);

        $client = Client::create($validated);

        return redirect()->route('clients')
            ->with('success', 'Client created successfully.');
    }

    /**
     * Display the specified client.
     */
    public function show(Client $client)
    {
        $client->load('projects');
        return view('crm/clients.show', compact('client'));
    }

    /**
     * Show the form for editing the specified client.
     */
    public function edit(Client $client)
    {
        return view('crm/clients.edit', compact('client'));
    }

    /**
     * Update the specified client in database.
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'company' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'status' => 'nullable|string|max:255',
            'scope_type' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'trade' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
            'lead_status' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'sp_name' => 'nullable|string|max:255',
            'sp_email' => 'nullable|email|max:255',
            'sp_phone' => 'nullable|string|max:255',
        ]);

        $client->update($validated);

        return redirect()->route('clients')
            ->with('success', 'Client updated successfully.');
    }

    /**
     * Remove the specified client from database.
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients')
            ->with('success', 'Client deleted successfully.');
    }
}