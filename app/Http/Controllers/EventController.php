<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderByDesc('event_date')->get();
        return view('events', compact('events'));
    }

    public function create()
    {
        return view('add_event');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'description' => 'required|string',
            'image_path' => 'nullable|string|max:255',
        ], [
            'event_date.after_or_equal' => 'Event date must be today or a future date.',
        ]);

        Event::create($data);
        return redirect()->route('events.index')->with('status', 'Event created.');
    }

    public function edit(Event $event)
    {
        return view('update_event', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'description' => 'required|string',
            'image_path' => 'nullable|string|max:255',
        ], [
            'event_date.after_or_equal' => 'Event date must be today or a future date.',
        ]);

        $event->update($data);
        return redirect()->route('events.index')->with('status', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('status', 'Event deleted.');
    }
}
