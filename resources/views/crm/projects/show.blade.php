@extends('layouts/crm')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center">
                <h6 class="text-white text-capitalize ps-3 mb-0">Project Details</h6>
                <div class="me-3">
                  <a href="{{ route('projects') }}" class="btn btn-sm bg-white text-dark me-2">
                    Back to Projects
                  </a>
                  <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-info">
                    Edit Project
                  </a>
                </div>
              </div>
            </div>

            <div class="card-body px-4 pb-4">
              
              <!-- Client Information Section -->
              <div class="row mt-3">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Client Information</h6>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Client Name</label>
                  <p class="text-dark font-weight-bold">
                    @if($project->client)
                      <a href="{{ route('clients.show', $project->client) }}" class="text-primary">
                        {{ $project->client->name }}
                      </a>
                    @else
                      N/A
                    @endif
                  </p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Client Company</label>
                  <p class="text-dark font-weight-bold">{{ $project->client->company ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Client Email</label>
                  <p class="text-dark font-weight-bold">{{ $project->client->email ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Client Phone</label>
                  <p class="text-dark font-weight-bold">{{ $project->client->phone ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Project Basic Information -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Project Details</h6>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Project Name</label>
                  <p class="text-dark font-weight-bold">{{ $project->project_name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Project Type</label>
                  <p class="text-dark font-weight-bold">
                    @if($project->type)
                      <span class="badge bg-gradient-info">{{ ucfirst(str_replace('_', ' ', $project->type)) }}</span>
                    @else
                      N/A
                    @endif
                  </p>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Project Scope</label>
                  <p class="text-dark font-weight-bold">{{ $project->project_scope ?? 'N/A' }}</p>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Project Details</label>
                  <p class="text-dark font-weight-bold">{{ $project->details ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Project Status & Timeline -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Status & Timeline</h6>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Status</label>
                  <p class="text-dark font-weight-bold">
                    @if($project->status == 'pending')
                      <span class="badge bg-warning">Pending</span>
                    @elseif($project->status == 'in_progress')
                      <span class="badge bg-primary">In Progress</span>
                    @elseif($project->status == 'completed')
                      <span class="badge bg-success">Completed</span>
                    @elseif($project->status == 'on_hold')
                      <span class="badge bg-secondary">On Hold</span>
                    @elseif($project->status == 'cancelled')
                      <span class="badge bg-danger">Cancelled</span>
                    @else
                      N/A
                    @endif
                  </p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Deadline</label>
                  <p class="text-dark font-weight-bold">
                    {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('M d, Y') : 'N/A' }}
                  </p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Division</label>
                  <p class="text-dark font-weight-bold">{{ $project->division ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Project Location & Size -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Location & Size</h6>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Location</label>
                  <p class="text-dark font-weight-bold">{{ $project->location ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Project Size</label>
                  <p class="text-dark font-weight-bold">{{ $project->size ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Financial Information -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Financial Information</h6>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Rates / Budget</label>
                  <p class="text-dark font-weight-bold">
                    @if($project->rates)
                      ${{ number_format($project->rates, 2) }}
                    @else
                      N/A
                    @endif
                  </p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Bid Proposal</label>
                  <p class="text-dark font-weight-bold">{{ $project->bid_proposal ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Obstacles -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Additional Information</h6>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Obstacles / Challenges</label>
                  <p class="text-dark font-weight-bold">{{ $project->obstacles ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Timestamps Section -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Record Information</h6>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Created At</label>
                  <p class="text-dark font-weight-bold">{{ $project->created_at ? $project->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Last Updated</label>
                  <p class="text-dark font-weight-bold">{{ $project->updated_at ? $project->updated_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="row mt-4">
                <div class="col-12 d-flex justify-content-between">
                  <a href="{{ route('projects') }}" class="btn btn-secondary">Back to Projects</a>
                  <div>
                    <a href="{{ route('projects.edit', $project) }}" class="btn bg-gradient-info me-2">Edit Project</a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this project?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn bg-gradient-danger">Delete Project</button>
                    </form>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection