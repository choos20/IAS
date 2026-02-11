<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - SK CONNECT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/events.css')
</head>
<body>
    @php
        $today = now()->toDateString();
    @endphp
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Events</h2>
            <a class="btn btn-secondary" href="{{ route('dashboard') }}">Back</a>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if (auth()->user() && auth()->user()->role === 'admin')
            <div class="card mb-4">
                <div class="card-header">Add Event</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="title" class="form-control" placeholder="Title" required value="{{ old('title') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="date" name="event_date" class="form-control" min="{{ $today }}" required value="{{ old('event_date') }}">
                            </div>
                            <div class="col-12">
                                <textarea name="description" class="form-control" rows="3" placeholder="Description" required>{{ old('description') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Upload Event Image (optional)</label>
                                <input type="file" name="image_file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Or enter image URL/path if needed.</small>
                                <input type="text" name="image_path" class="form-control mt-1" placeholder="Image URL or path (optional)" value="{{ old('image_path') }}">
                            </div>
                        </div>
                        <button class="btn btn-primary mt-3">Save</button>
                    </form>
                </div>
            </div>
        @endif

        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->event_date }}</td>
                        <td>{{ $event->description }}</td>
                        <td>
                            @if (!empty($event->image_path))
                                @php
                                    $rawImage = trim($event->image_path);
                                    if (preg_match('/^(https?:)?\/\//i', $rawImage)) {
                                        $imageUrl = $rawImage;
                                    } elseif (str_starts_with($rawImage, '/')) {
                                        $imageUrl = asset(ltrim($rawImage, '/'));
                                    } elseif (str_starts_with($rawImage, 'storage/')) {
                                        $imageUrl = asset($rawImage);
                                    } else {
                                        $imageUrl = asset('storage/' . ltrim($rawImage, '/'));
                                    }
                                @endphp
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $event->title }}"
                                     style="width: 90px; height: 90px; object-fit: cover; border-radius: 8px;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                <span style="display:none;" class="text-muted small">Image unavailable</span>
                            @else
                                <span class="text-muted small">No image</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @if (auth()->user() && auth()->user()->role === 'admin')
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('events.edit', $event) }}">Edit</a>
                                <form method="POST" action="{{ route('events.destroy', $event) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this event?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No events yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
