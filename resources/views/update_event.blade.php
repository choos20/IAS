<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Event - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@php
  $today = now()->toDateString();
@endphp
<div class="container mt-5">
  <h2 class="mb-3">Edit Event</h2>

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required value="{{ old('title', $event->title) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Event Date</label>
      <input type="date" name="event_date" class="form-control" min="{{ $today }}" required value="{{ old('event_date', $event->event_date) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" required>{{ old('description', $event->description) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Upload New Event Image (optional)</label>
      <input type="file" name="image_file" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
      <label class="form-label">Or Image URL/Path (optional)</label>
      <input type="text" name="image_path" class="form-control" value="{{ old('image_path', $event->image_path) }}">
    </div>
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
      <div class="mb-3">
        <label class="form-label d-block">Current Image</label>
        <img src="{{ $imageUrl }}" alt="{{ $event->title }}" style="max-width: 200px; border-radius: 8px;">
      </div>
    @endif
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="{{ route('events.index') }}">Cancel</a>
  </form>
</div>
</body>
</html>
