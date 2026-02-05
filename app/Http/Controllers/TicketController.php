<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {

            // Admin бәрін көреді
            $tickets = Ticket::latest()->paginate(5);

        } else {

            // User тек өз ticket-ін көреді
            $tickets = Ticket::where('user_id', auth()->id())
                ->latest()
                ->paginate(5);
        }

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
        ]);

        Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'new',
            'user_id' => auth()->id(),
        ]);

        return redirect('/tickets');
    }

    public function show(Ticket $ticket)
    {
        if (
            auth()->user()->role === 'user'
            && $ticket->user_id !== auth()->id()
        ) {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate([
            'body' => 'required|min:3',
        ]);

        if (!auth()->user()->role === 'admin') {
            abort(403);
        }

        $ticket->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->body,
        ]);

        return back();
    }
}
