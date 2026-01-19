@extends('layouts/crm')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 pr-4 d-flex justify-content-between">
                <h6 class="text-white text-capitalize ps-3">All Projects</h6>
                <a class="btn bg-white block text-dark"
                    href="{{route('createproject')}}"
                    type="button">Create Project</a>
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
                <table class="table align-items-center justify-content-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Project ID</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Project Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Client</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Location</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Rates</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Deadline</th>
                      <th class="text-secondary opacity-7">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($projects as $project)
                    <tr>
                      <td>
                        <div class="px-3">
                          <p class="text-xs font-weight-bold mb-0">#{{ $project->project_id }}</p>
                        </div>
                      </td>
                      <td>
                        <div class="d-flex px-2">
                          <div class="my-auto">
                            <h6 class="mb-0 text-sm">{{ $project->project_name }}</h6>
                            <p class="text-xs text-secondary mb-0">{{ Str::limit($project->project_scope, 30) }}</p>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="px-2">
                          <p class="text-xs font-weight-bold mb-0">{{ $project->client->name ?? 'N/A' }}</p>
                          <p class="text-xs text-secondary mb-0">{{ $project->client->company ?? '' }}</p>
                        </div>
                      </td>
                      <td>
                        <span class="text-xs font-weight-bold">{{ $project->type ?? 'N/A' }}</span>
                      </td>
                      <td>
                        <span class="text-xs">{{ $project->location ?? 'N/A' }}</span>
                      </td>
                      <td>
                        <p class="text-sm font-weight-bold mb-0">
                          @if($project->rates)
                            ${{ number_format($project->rates, 2) }}
                          @else
                            N/A
                          @endif
                        </p>
                      </td>
                      <td>
                        @php
                          $statusClass = match($project->status) {
                            'completed', 'done' => 'bg-gradient-success',
                            'in_progress', 'working', 'ongoing' => 'bg-gradient-info',
                            'pending' => 'bg-gradient-warning',
                            'cancelled', 'canceled' => 'bg-gradient-danger',
                            default => 'bg-gradient-secondary'
                          };
                        @endphp
                        <span class="badge badge-sm {{ $statusClass }}">{{ ucfirst($project->status) }}</span>
                      </td>
                      <td>
                        <span class="text-secondary text-xs font-weight-bold">
                          {{ $project->deadline ? $project->deadline->format('d/m/Y') : 'N/A' }}
                        </span>
                      </td>
                      <td class="align-middle">
                        <a href="{{ route('projects.show', $project->project_id) }}" class="text-info font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View project">
                          View
                        </a>
                        <a href="{{ route('projects.edit', $project->project_id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit project">
                          Edit
                        </a>
                        <form action="{{ route('projects.destroy', $project->project_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this project?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="text-danger font-weight-bold text-xs border-0 bg-transparent" data-toggle="tooltip" data-original-title="Delete project">
                            Delete
                          </button>
                        </form>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="9" class="text-center py-4">
                        <p class="text-secondary mb-0">No projects found.</p>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              @if($projects->hasPages())
              <div class="d-flex justify-content-center mt-4 mb-3">
                {{ $projects->links() }}
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection