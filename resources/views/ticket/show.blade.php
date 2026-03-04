@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3>Your Ticket for {{ $ticket->service->name }}</h3>
                </div>
                <div class="card-body py-5">
                    <h1 class="display-3 fw-bold">{{ $ticket->ticket_number }}</h1>

                    @if($ticket->status === 'pending')
                    <div class="mt-4">
                        <h4 class="text-secondary">Position in Queue: <strong>{{ $position }}</strong></h4>

                        @if($servingTicket)
                        <h5 class="text-success mt-3">Currently Serving: <strong>{{ $servingTicket->ticket_number }}</strong></h5>
                        @else
                        <h5 class="text-success mt-3">Currently Serving: <strong>None</strong></h5>
                        @endif
                    </div>

                    <div class="alert alert-info mt-4">
                        This page updates automatically. Do not refresh manually.
                    </div>

                    <!-- Auto-refresh every 5 seconds for MVP functionality without websockets -->
                    <script>
                        setTimeout(function() {
                            window.location.reload();
                        }, 5000);
                    </script>
                    @elseif($ticket->status === 'serving')
                    <div class="alert alert-success mt-4">
                        <h2>It's your turn!</h2>
                        <p class="mb-0 text-dark">Please proceed to the counter.</p>
                    </div>
                    @else
                    <div class="alert alert-secondary mt-4">
                        <h4>This ticket has been completed.</h4>
                    </div>
                    @endif

                    <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-4">Get Another Ticket</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection