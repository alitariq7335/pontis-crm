@extends('layouts/crm')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center">
                <h6 class="text-white text-capitalize ps-3 mb-0">Edit Project</h6>
                <a href="{{ route('projects') }}" class="btn btn-sm bg-white text-dark me-3">
                  Back to Projects
                </a>
              </div>
            </div>

            <div class="card-body px-4 pb-4">
              @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Whoops!</strong> There were some problems with your input.
                  <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <form action="{{ route('projects.update', $project) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Client Selection Section -->
                <div class="row mt-3">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Client Information</h6>
                  </div>
                  
                  <div class="col-md-12 mb-3">
                    <label for="eid" class="form-label">Select Client <span class="text-danger">*</span></label>
                    <select class="form-control @error('eid') is-invalid @enderror" id="eid" name="eid" required>
                      <option value="">-- Select Client --</option>
                      @foreach($clients as $client)
                        <option value="{{ $client->eid }}" {{ old('eid', $project->eid) == $client->eid ? 'selected' : '' }}>
                          {{ $client->name }} - {{ $client->company ?? 'No Company' }} (ID: {{ $client->eid }})
                        </option>
                      @endforeach
                    </select>
                    @error('eid')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Project Basic Information -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Project Details</h6>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('project_name') is-invalid @enderror" 
                           id="project_name" name="project_name" value="{{ old('project_name', $project->project_name) }}" required>
                    @error('project_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="type" class="form-label">Project Type</label>
                    <select class="form-control @error('type') is-invalid @enderror" id="type" name="type">
                      <option value="">Select Type</option>
                      <option value="construction" {{ old('type', $project->type) == 'construction' ? 'selected' : '' }}>Construction</option>
                      <option value="renovation" {{ old('type', $project->type) == 'renovation' ? 'selected' : '' }}>Renovation</option>
                      <option value="design" {{ old('type', $project->type) == 'design' ? 'selected' : '' }}>Design</option>
                      <option value="consultation" {{ old('type', $project->type) == 'consultation' ? 'selected' : '' }}>Consultation</option>
                      <option value="maintenance" {{ old('type', $project->type) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                      <option value="other" {{ old('type', $project->type) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('type')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-12 mb-3">
                    <label for="project_scope" class="form-label">Project Scope</label>
                    <textarea class="form-control @error('project_scope') is-invalid @enderror" 
                              id="project_scope" name="project_scope" rows="3">{{ old('project_scope', $project->project_scope) }}</textarea>
                    @error('project_scope')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-12 mb-3">
                    <label for="details" class="form-label">Project Details</label>
                    <textarea class="form-control @error('details') is-invalid @enderror" 
                              id="details" name="details" rows="3">{{ old('details', $project->details) }}</textarea>
                    @error('details')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Project Status & Timeline -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Status & Timeline</h6>
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                      <option value="">Select Status</option>
                      <option value="pending" {{ old('status', $project->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                      <option value="in_progress" {{ old('status', $project->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                      <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                      <option value="on_hold" {{ old('status', $project->status) == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                      <option value="cancelled" {{ old('status', $project->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input type="date" class="form-control @error('deadline') is-invalid @enderror" 
                           id="deadline" name="deadline" value="{{ old('deadline', $project->deadline) }}">
                    @error('deadline')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="division" class="form-label">Division</label>
                    <input type="text" class="form-control @error('division') is-invalid @enderror" 
                           id="division" name="division" value="{{ old('division', $project->division) }}">
                    @error('division')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Project Location & Size -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Location & Size</h6>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control @error('location') is-invalid @enderror" 
                           id="location" name="location" value="{{ old('location', $project->location) }}">
                    @error('location')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="size" class="form-label">Project Size</label>
                    <input type="text" class="form-control @error('size') is-invalid @enderror" 
                           id="size" name="size" value="{{ old('size', $project->size) }}" 
                           placeholder="e.g., 1000 sqft, Small, Medium, Large">
                    @error('size')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Financial Information -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Financial Information</h6>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="rates" class="form-label">Rates / Budget</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input type="number" step="0.01" class="form-control @error('rates') is-invalid @enderror" 
                             id="rates" name="rates" value="{{ old('rates', $project->rates) }}">
                    </div>
                    @error('rates')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="bid_proposal" class="form-label">Bid Proposal</label>
                    <textarea class="form-control @error('bid_proposal') is-invalid @enderror" 
                              id="bid_proposal" name="bid_proposal" rows="2">{{ old('bid_proposal', $project->bid_proposal) }}</textarea>
                    @error('bid_proposal')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Obstacles -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Additional Information</h6>
                  </div>

                  <div class="col-md-12 mb-3">
                    <label for="obstacles" class="form-label">Obstacles / Challenges</label>
                    <textarea class="form-control @error('obstacles') is-invalid @enderror" 
                              id="obstacles" name="obstacles" rows="3" 
                              placeholder="Describe any challenges or obstacles for this project">{{ old('obstacles', $project->obstacles) }}</textarea>
                    @error('obstacles')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <!-- Submit Buttons -->
                <div class="row mt-4">
                  <div class="col-12 d-flex justify-content-end">
                    <a href="{{ route('projects') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn bg-gradient-dark">Update Project</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection