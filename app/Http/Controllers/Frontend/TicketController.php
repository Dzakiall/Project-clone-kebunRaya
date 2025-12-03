<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {


        $tickets = Ticket::where('is_active', true)
        ->orderBy('location')
        ->orderBy('type')
        ->get();

  

    $groupedTickets = $tickets->groupBy('location');
    return view('frontend.tickets.index', compact('groupedTickets'));
    }

    public function show($id)
    {


        $ticket = Ticket::where('is_active', true)->findOrFail($id);
        return view('frontend.tickets.show', compact('ticket'));
    }
}
