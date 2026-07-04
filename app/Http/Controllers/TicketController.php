<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
{
    $lastTicket = Ticket::latest()->first();

    if ($lastTicket) {
        $number = intval(substr($lastTicket->ticket_number, 3)) + 1;
    } else {
        $number = 1;
    }

    dd(session()->all());

    Ticket::create([
        'ticket_number' => 'TK-' . str_pad($number, 6, '0', STR_PAD_LEFT),
        'subject' => $request->subject,
        'description' => $request->description,
        'priority' => $request->priority,
        'status' => 'Open',
        'created_by' => session('user_id'),
    ]);

    return redirect('/tickets');
}
}