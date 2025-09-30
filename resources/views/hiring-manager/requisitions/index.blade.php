@extends('layouts.hiring-manager')

@section('content')
<div class="container-fluid">
  <div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <h2 class="h4 mb-0"><i class="fe fe-file-text mr-2"></i>Review Job Requisitions</h2>
    </div>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>Title</th>
              <th>Department</th>
              <th>Urgency</th>
              <th>Requested By</th>
              <th>Submitted</th>
              <th class="text-right">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($requisitions as $req)
              <tr>
                <td>{{ $req->title }}</td>
                <td>{{ $req->department }}</td>
                <td><span class="badge badge-{{ $req->urgency === 'critical' ? 'danger' : ($req->urgency === 'high' ? 'warning' : 'secondary') }}">{{ ucfirst($req->urgency) }}</span></td>
                <td>{{ $req->hrStaff->name ?? 'HR Staff' }}</td>
                <td>{{ \Carbon\Carbon::parse($req->submitted_at)->format('M d, Y') }}</td>
                <td class="text-right">
                  <a href="{{ route('hiring-manager.requisitions.show', $req) }}" class="btn btn-sm btn-primary">
                    <i class="fe fe-eye mr-1"></i>Review
                  </a>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted py-4">No pending requisitions to review.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    @if(method_exists($requisitions, 'links'))
      <div class="card-footer">{{ $requisitions->links() }}</div>
    @endif
  </div>
</div>
@endsection

