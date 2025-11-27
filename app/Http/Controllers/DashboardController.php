<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $notifications = $user->ticketNotifications()
            ->latest()
            ->limit(10)
            ->get();

        $ticketsQuery = Ticket::with(['user', 'agent'])
            ->orderByRaw("CASE status 
                WHEN 'new' THEN 1 
                WHEN 'in_progress' THEN 2 
                WHEN 'completed' THEN 3 
                ELSE 4 
            END")
            ->latest();

        if ($user->isCustomer()) {
            $tickets = $ticketsQuery->where('user_id', $user->id)->get();
        } else {
            $tickets = $ticketsQuery->get();
        }

        return view('dashboard', [
            'user' => $user,
            'tickets' => $tickets,
            'notifications' => $notifications,
        ]);
    }

    public function markNotifications(Request $request)
    {
        $request->user()
            ->ticketNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('status', 'Notificaciones marcadas como leídas.');
    }
}
