<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Ticket;

class AdminController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $totalToday = Ticket::whereDate('created_at', $today)->count();
        $completedToday = Ticket::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        $services = Service::with(['tickets' => function ($query) use ($today) {
            $query->whereDate('created_at', $today);
        }])->get();

        $servicesData = $services->map(function ($service) {
            $pendingCount = $service->tickets->where('status', 'pending')->count();
            $servingTicket = $service->tickets->where('status', 'serving')->first();

            return (object) [
                'id' => $service->id,
                'name' => $service->name,
                'prefix' => $service->prefix,
                'pending_count' => $pendingCount,
                'serving_ticket' => $servingTicket
            ];
        });

        return view('admin.dashboard', compact('servicesData', 'totalToday', 'completedToday'));
    }

    public function callNext(Service $service)
    {
        // Mark currently serving as completed
        Ticket::where('service_id', $service->id)
            ->where('status', 'serving')
            ->update(['status' => 'completed']);

        // Get oldest pending
        $nextTicket = Ticket::where('service_id', $service->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->first();

        if ($nextTicket) {
            $nextTicket->status = 'serving';
            $nextTicket->save();
        }

        return redirect()->route('admin.dashboard')->with('success', 'Next ticket called.');
    }

    public function markComplete(Ticket $ticket)
    {
        $ticket->status = 'completed';
        $ticket->save();

        return redirect()->route('admin.dashboard')->with('success', 'Ticket marked as completed.');
    }
}
