<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ], [
            'event_date.after_or_equal' => 'Event date must be today or a future date.',
        ]);

        if ($request->hasFile('image_file')) {
            $data['image_path'] = $request->file('image_file')->store('events', 'public');
        } elseif (!empty($data['image_path'])) {
            $data['image_path'] = trim($data['image_path']);
        }

        unset($data['image_file']);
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
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ], [
            'event_date.after_or_equal' => 'Event date must be today or a future date.',
        ]);

        if ($request->hasFile('image_file')) {
            if (!empty($event->image_path) && $this->isPublicUploadPath($event->image_path)) {
                Storage::disk('public')->delete($event->image_path);
            }
            $data['image_path'] = $request->file('image_file')->store('events', 'public');
        } elseif (!empty($data['image_path'])) {
            $data['image_path'] = trim($data['image_path']);
        }

        unset($data['image_file']);
        $event->update($data);
        return redirect()->route('events.index')->with('status', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        if (!empty($event->image_path) && $this->isPublicUploadPath($event->image_path)) {
            Storage::disk('public')->delete($event->image_path);
        }
        $event->delete();
        return redirect()->route('events.index')->with('status', 'Event deleted.');
    }

    private function isPublicUploadPath(string $path): bool
    {
        return !preg_match('/^(https?:)?\/\//i', $path)
            && !str_starts_with($path, '/')
            && !str_starts_with($path, 'storage/');
    }
}
