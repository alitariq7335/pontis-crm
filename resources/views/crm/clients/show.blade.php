@extends('layouts/crm')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center">
                <h6 class="text-white text-capitalize ps-3 mb-0">Client Details</h6>
                <div class="me-3">
                  <a href="{{ route('clients') }}" class="btn btn-sm bg-white text-dark me-2">
                    Back to Clients
                  </a>
                  <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-info">
                    Edit Client
                  </a>
                </div>
              </div>
            </div>

            <div class="card-body px-4 pb-4">
              
              <!-- Personal Information Section -->
              <div class="row mt-3">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Personal Information</h6>
                </div>
                
                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Name</label>
                  <p class="text-dark font-weight-bold">{{ $client->name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Phone</label>
                  <p class="text-dark font-weight-bold">{{ $client->phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Email</label>
                  <p class="text-dark font-weight-bold">{{ $client->email ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Trade</label>
                  <p class="text-dark font-weight-bold">{{ $client->trade ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Company Information Section -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Company Information</h6>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Company Name</label>
                  <p class="text-dark font-weight-bold">{{ $client->company ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Company Phone</label>
                  <p class="text-dark font-weight-bold">{{ $client->company_phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Company Address</label>
                  <p class="text-dark font-weight-bold">{{ $client->company_address ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Location Section -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Location</h6>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">City</label>
                  <p class="text-dark font-weight-bold">{{ $client->city ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">State</label>
                  <p class="text-dark font-weight-bold">{{ $client->state ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Country</label>
                  <p class="text-dark font-weight-bold">{{ $client->country ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Status & Scope Section -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Status & Scope</h6>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Status</label>
                  <p class="text-dark font-weight-bold">
                    @if($client->status == 'active')
                      <span class="badge bg-success">Active</span>
                    @elseif($client->status == 'inactive')
                      <span class="badge bg-secondary">Inactive</span>
                    @elseif($client->status == 'pending')
                      <span class="badge bg-warning">Pending</span>
                    @else
                      N/A
                    @endif
                  </p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Scope Type</label>
                  <p class="text-dark font-weight-bold">{{ $client->scope_type ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Lead Status</label>
                  <p class="text-dark font-weight-bold">
                    @if($client->lead_status == 'new')
                      <span class="badge bg-info">New</span>
                    @elseif($client->lead_status == 'contacted')
                      <span class="badge bg-primary">Contacted</span>
                    @elseif($client->lead_status == 'qualified')
                      <span class="badge bg-warning">Qualified</span>
                    @elseif($client->lead_status == 'converted')
                      <span class="badge bg-success">Converted</span>
                    @elseif($client->lead_status == 'lost')
                      <span class="badge bg-danger">Lost</span>
                    @else
                      N/A
                    @endif
                  </p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Sales Person Information Section -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Sales Person Information</h6>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">SP Name</label>
                  <p class="text-dark font-weight-bold">{{ $client->sp_name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">SP Email</label>
                  <p class="text-dark font-weight-bold">{{ $client->sp_email ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">SP Phone</label>
                  <p class="text-dark font-weight-bold">{{ $client->sp_phone ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Notes & Remarks Section -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-dark font-weight-bold mb-3 border-bottom pb-2">Additional Information</h6>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Notes</label>
                  <p class="text-dark font-weight-bold">{{ $client->notes ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Remarks</label>
                  <p class="text-dark font-weight-bold">{{ $client->remarks ?? 'N/A' }}</p>
                </div>
              </div>

              <hr class="my-4">

              <!-- Projects Section -->
              <div class="row">
                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h6 class="text-dark font-weight-bold mb-0">Associated Projects</h6>
                    <a href="{{ route('createproject') }}" class="btn btn-sm bg-gradient-dark">
                      Add Project
                    </a>
                  </div>
                </div>

                <div class="col-12">
                  @if($client->projects && $client->projects->count() > 0)
                    <div class="table-responsive">
                      <table class="table table-striped table-hover align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Project Name</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Start Date</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($client->projects as $project)
                            <tr>
                              <td>
                                <p class="text-sm font-weight-bold mb-0">{{ $project->name ?? 'N/A' }}</p>
                              </td>
                              <td>
                                <span class="badge badge-sm bg-gradient-success">{{ $project->status ?? 'N/A' }}</span>
                              </td>
                              <td>
                                <p class="text-sm font-weight-bold mb-0">{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M d, Y') : 'N/A' }}</p>
                              </td>
                              <td>
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info" title="View">
                                  View
                                </a>
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  @else
                    <div class="alert alert-info" role="alert">
                      No projects associated with this client yet.
                    </div>
                  @endif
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
                  <p class="text-dark font-weight-bold">{{ $client->created_at ? $client->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-sm text-secondary mb-1">Last Updated</label>
                  <p class="text-dark font-weight-bold">{{ $client->updated_at ? $client->updated_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="row mt-4">
                <div class="col-12 d-flex justify-content-between">
                  <a href="{{ route('clients') }}" class="btn btn-secondary">Back to Clients</a>
                  <div>
                    <a href="{{ route('clients.edit', $client) }}" class="btn bg-gradient-info me-2">Edit Client</a>
                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this client?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn bg-gradient-danger">Delete Client</button>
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