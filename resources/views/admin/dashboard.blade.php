@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12 mb-4">
            <h2 class="d-flex justify-content-between align-items-center">
                Admin Dashboard
                <span class="badge bg-secondary">Total Today: {{ $totalToday }}</span>
                <span class="badge bg-success">Completed: {{ $completedToday }}</span>
            </h2>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Queue Management Dashboard</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Service Area</th>
                                    <th class="text-center">Currently Serving</th>
                                    <th class="text-center">Pending Tickets</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($servicesData as $sd)
                                <tr>
                                    <td class="align-middle">
                                        <h5 class="mb-0">{{ $sd->name }}</h5>
                                        <small class="text-muted">{{ $sd->prefix }}</small>
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($sd->serving_ticket)
                                        <span class="badge bg-primary fs-5">{{ $sd->serving_ticket->ticket_number }}</span>
                                        @else
                                        <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="badge bg-danger fs-6 rounded-pill">{{ $sd->pending_count }} Pending</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="{{ route('admin.callNext', $sd->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" {{ $sd->pending_count == 0 ? 'disabled' : '' }}>
                                                    Call Next
                                                </button>
                                            </form>

                                            @if($sd->serving_ticket)
                                            <form action="{{ route('admin.complete', $sd->serving_ticket->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // simple auto-refresh every 10 seconds for admin page to keep stats updated
    setTimeout(function() {
        window.location.reload();
    }, 10000);
</script>
@endsection