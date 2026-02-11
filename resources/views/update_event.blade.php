<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Event - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@php($today = now()->toDateString())
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Edit Event</h2>
    <a class="btn btn-secondary" href="{{ route('events.index') }}">Back</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('events.update', $event) }}">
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
      <label class="form-label">Image URL or Path (optional)</label>
      <input type="text" name="image_path" class="form-control" value="{{ old('image_path', $event->image_path) }}">
    </div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="{{ route('events.index') }}">Cancel</a>
  </form>
</div>
</body>
</html>
