@extends('layouts/crm')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 pr-4 d-flex justify-content-between">
                <h6 class="text-white text-capitalize ps-3">All Clients</h6>
                <a class="btn bg-white block text-dark"
                    href="{{ route('createclient') }}"
                    type="button">Create Client</a>
              </div>
            </div>

            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            <div class="card-body px-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">EID</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Client Info</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Company</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Scope</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Location</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Projects</th>
                      <th class="text-secondary opacity-7">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($clients as $client)
                    <tr>
                      <td>
                        <div class="px-3">
                          <p class="text-xs font-weight-bold mb-0">#{{ $client->eid }}</p>
                        </div>
                      </td>
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div class="d-flex flex-column justify-content-center">
                            <h6 class="mb-0 text-sm">{{ $client->name }}</h6>
                            <p class="text-xs text-secondary mb-0">{{ $client->email ?? 'N/A' }}</p>
                          </div>
                        </div>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0">{{ $client->company ?? 'N/A' }}</p>
                      </td>
                      <td>
                        <p class="text-xs font-weight-bold mb-0">{{ $client->scope_type ?? 'N/A' }}</p>
                      </td>
                      <td>
                        <p class="text-xs mb-0">{{ $client->city ?? 'N/A' }}, {{ $client->state ?? 'N/A' }}</p>
                        <p class="text-xs text-secondary mb-0">{{ $client->country ?? 'N/A' }}</p>
                      </td>
                      <td class="align-middle text-center">
                        <span class="badge badge-sm bg-gradient-info">{{ $client->projects->count() }}</span>
                      </td>
                      <td class="align-middle">
                        <a href="{{ route('clients.show', $client->eid) }}" class="text-info font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View client">
                          View
                        </a>
                        <a href="{{ route('clients.edit', $client->eid) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit client">
                          Edit
                        </a>
                        <form action="{{ route('clients.destroy', $client->eid) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this client?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="text-danger font-weight-bold text-xs border-0 bg-transparent" data-toggle="tooltip" data-original-title="Delete client">
                            Delete
                          </button>
                        </form>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="7" class="text-center py-4">
                        <p class="text-secondary mb-0">No clients found.</p>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              @if($clients->hasPages())
              <div class="d-flex justify-content-center mt-4 mb-3">
                {{ $clients->links() }}
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection