<?php

namespace App\Http\Controllers;

use App\Models\ClientProjects;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientProjectsController extends Controller
{
    /**
     * Display a listing of all crm/
     */
    public function index()
    {
        $projects = ClientProjects::with('client')->latest()->paginate(15);
        return view('crm/projects', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $clients = Client::orderBy('name')->get();
        return view('crm/createproject', compact('clients'));
    }

    /**
     * Store a newly created project in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'eid' => 'required|exists:clients,eid',
            'project_name' => 'required|string|max:255',
            'project_scope' => 'nullable|string',
            'status' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
            'details' => 'nullable|string',
            'type' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'rates' => 'nullable|numeric',
            'obstacles' => 'nullable|string',
            'division' => 'nullable|string|max:255',
            'bid_proposal' => 'nullable|string',
        ]);

        $project = ClientProjects::create($validated);

        return redirect()->route('projects')
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified project.
     */
    public function show(ClientProjects $project)
    {
        $project->load('client');
        return view('crm/projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(ClientProjects $project)
    {
        $clients = ClientProjects::orderBy('project_name')->get();
        return view('crm/projects.edit', compact('project', 'clients'));
    }

    /**
     * Update the specified project in database.
     */
    public function update(Request $request, ClientProjects $project)
    {
        $validated = $request->validate([
            'eid' => 'required|exists:clients,eid',
            'project_name' => 'required|string|max:255',
            'project_scope' => 'nullable|string',
            'status' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
            'details' => 'nullable|string',
            'type' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'rates' => 'nullable|numeric',
            'obstacles' => 'nullable|string',
            'division' => 'nullable|string|max:255',
            'bid_proposal' => 'nullable|string',
        ]);

        $project->update($validated);

        return redirect()->route('projects')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project from database.
     */
    public function destroy(ClientProjects $project)
    {
        $project->delete();

        return redirect()->route('projects')
            ->with('success', 'Project deleted successfully.');
    }
}