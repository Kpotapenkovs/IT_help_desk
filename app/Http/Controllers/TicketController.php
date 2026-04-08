<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // Lietotāja biļetes
    public function index()
    {
        $tickets = Auth::user()->tickets()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
        ]);

        $ticket = Ticket::create([
            'user_id'=>Auth::id(),
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>'open',
        ]);

        // Failu pievienošana
        if ($request->hasFile('attachments')) {
            foreach($request->file('attachments') as $file) {
                $path = $file->store('attachments','public');
                $ticket->attachments()->create(['file_path'=>$path]);
            }
        }

        return redirect()->route('tickets.index');
    }

    // Parāda vienu biļeti
    public function show(Ticket $ticket)
    {
        if (Auth::user()->role !== 'it_staff' && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        return view('tickets.show', compact('ticket'));
    }

    // IT personālam - visas biļetes
    public function allTickets()
    {
        $tickets = Ticket::with('user')->get();
        return view('tickets.all', compact('tickets'));
    }
}