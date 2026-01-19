@extends('layouts/crm')
@section('content')

  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center">
                <h6 class="text-white text-capitalize ps-3 mb-0">Edit Client</h6>
                <a href="{{ route('clients') }}" class="btn btn-sm bg-white text-dark me-3">
                  Back to Clients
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

              <form action="{{ route('clients.update', $client) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div class="row mt-3">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Personal Information</h6>
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $client->name) }}" required>
                    @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" name="phone" value="{{ old('phone', $client->phone) }}">
                    @error('phone')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email', $client->email) }}">
                    @error('email')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="trade" class="form-label">Trade</label>
                    <input type="text" class="form-control @error('trade') is-invalid @enderror" 
                           id="trade" name="trade" value="{{ old('trade', $client->trade) }}">
                    @error('trade')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Company Information Section -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Company Information</h6>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="company" class="form-label">Company Name</label>
                    <input type="text" class="form-control @error('company') is-invalid @enderror" 
                           id="company" name="company" value="{{ old('company', $client->company) }}">
                    @error('company')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="company_phone" class="form-label">Company Phone</label>
                    <input type="text" class="form-control @error('company_phone') is-invalid @enderror" 
                           id="company_phone" name="company_phone" value="{{ old('company_phone', $client->company_phone) }}">
                    @error('company_phone')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-12 mb-3">
                    <label for="company_address" class="form-label">Company Address</label>
                    <textarea class="form-control @error('company_address') is-invalid @enderror" 
                              id="company_address" name="company_address" rows="2">{{ old('company_address', $client->company_address) }}</textarea>
                    @error('company_address')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Location Section -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Location</h6>
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control @error('city') is-invalid @enderror" 
                           id="city" name="city" value="{{ old('city', $client->city) }}">
                    @error('city')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="state" class="form-label">State</label>
                    <input type="text" class="form-control @error('state') is-invalid @enderror" 
                           id="state" name="state" value="{{ old('state', $client->state) }}">
                    @error('state')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="country" class="form-label">Country</label>
                    <input type="text" class="form-control @error('country') is-invalid @enderror" 
                           id="country" name="country" value="{{ old('country', $client->country) }}">
                    @error('country')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Status & Scope Section -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Status & Scope</h6>
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                      <option value="">Select Status</option>
                      <option value="active" {{ old('status', $client->status) == 'active' ? 'selected' : '' }}>Active</option>
                      <option value="inactive" {{ old('status', $client->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                      <option value="pending" {{ old('status', $client->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                    @error('status')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="scope_type" class="form-label">Scope Type</label>
                    <input type="text" class="form-control @error('scope_type') is-invalid @enderror" 
                           id="scope_type" name="scope_type" value="{{ old('scope_type', $client->scope_type) }}">
                    @error('scope_type')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="lead_status" class="form-label">Lead Status</label>
                    <select class="form-control @error('lead_status') is-invalid @enderror" id="lead_status" name="lead_status">
                      <option value="">Select Lead Status</option>
                      <option value="new" {{ old('lead_status', $client->lead_status) == 'new' ? 'selected' : '' }}>New</option>
                      <option value="contacted" {{ old('lead_status', $client->lead_status) == 'contacted' ? 'selected' : '' }}>Contacted</option>
                      <option value="qualified" {{ old('lead_status', $client->lead_status) == 'qualified' ? 'selected' : '' }}>Qualified</option>
                      <option value="converted" {{ old('lead_status', $client->lead_status) == 'converted' ? 'selected' : '' }}>Converted</option>
                      <option value="lost" {{ old('lead_status', $client->lead_status) == 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('lead_status')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Sales Person Information Section -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Sales Person Information</h6>
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="sp_name" class="form-label">SP Name</label>
                    <input type="text" class="form-control @error('sp_name') is-invalid @enderror" 
                           id="sp_name" name="sp_name" value="{{ old('sp_name', $client->sp_name) }}">
                    @error('sp_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="sp_email" class="form-label">SP Email</label>
                    <input type="email" class="form-control @error('sp_email') is-invalid @enderror" 
                           id="sp_email" name="sp_email" value="{{ old('sp_email', $client->sp_email) }}">
                    @error('sp_email')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-4 mb-3">
                    <label for="sp_phone" class="form-label">SP Phone</label>
                    <input type="text" class="form-control @error('sp_phone') is-invalid @enderror" 
                           id="sp_phone" name="sp_phone" value="{{ old('sp_phone', $client->sp_phone) }}">
                    @error('sp_phone')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <hr class="my-4">

                <!-- Notes & Remarks Section -->
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-dark font-weight-bold mb-3">Additional Information</h6>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" name="notes" rows="3">{{ old('notes', $client->notes) }}</textarea>
                    @error('notes')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea class="form-control @error('remarks') is-invalid @enderror" 
                              id="remarks" name="remarks" rows="3">{{ old('remarks', $client->remarks) }}</textarea>
                    @error('remarks')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <!-- Submit Buttons -->
                <div class="row mt-4">
                  <div class="col-12 d-flex justify-content-end">
                    <a href="{{ route('clients') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn bg-gradient-dark">Update Client</button>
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