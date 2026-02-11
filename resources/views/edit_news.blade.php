<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit News - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Edit News</h2>
    <a class="btn btn-secondary" href="{{ route('news.index') }}">Back</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('news.update', $news) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required value="{{ old('title', $news->title) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea name="content" class="form-control" rows="5" required>{{ old('content', $news->content) }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="{{ route('news.index') }}">Cancel</a>
  </form>
</div>
</body>
</html>
