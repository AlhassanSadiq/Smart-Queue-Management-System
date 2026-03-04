@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center mb-4">Select a Service</h2>

            <div class="row">
                @foreach($services as $service)
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                            <h4 class="card-title">{{ $service->name }}</h4>
                            <p class="text-muted">{{ $service->prefix }}</p>
                            <form action="{{ route('ticket.store') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <button type="submit" class="btn btn-primary btn-lg w-100">Get Ticket</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection