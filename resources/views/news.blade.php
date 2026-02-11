<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>News - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/admin.css')
</head>
<body class="admin-body">
<div class="container admin-page">
  <div class="toolbar">
    <h2>News Management</h2>
    <a class="btn btn-secondary" href="{{ route('dashboard') }}">Back to Dashboard</a>
  </div>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  @if (auth()->user() && auth()->user()->role === 'admin')
    <div class="card mb-4">
      <div class="card-header">Post News</div>
      <div class="card-body">
        <form method="POST" action="{{ route('news.store') }}">
          @csrf
          <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Title" required value="{{ old('title') }}">
          </div>
          <div class="mb-3">
            <textarea name="content" class="form-control" rows="4" placeholder="Write announcement details..." required>{{ old('content') }}</textarea>
          </div>
          <button class="btn btn-primary">Publish</button>
        </form>
      </div>
    </div>
  @endif

  <div class="table-wrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Title</th>
          <th>Date Posted</th>
          <th>Content</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($news as $item)
          <tr>
            <td><strong>{{ $item->title }}</strong></td>
            <td><span class="badge-soft">{{ $item->date_posted }}</span></td>
            <td class="content-cell">{{ $item->content }}</td>
            <td class="text-nowrap">
              @if (auth()->user() && auth()->user()->role === 'admin')
                <a class="btn btn-sm btn-outline-primary" href="{{ route('news.edit', $item) }}">Edit</a>
                <form method="POST" action="{{ route('news.destroy', $item) }}" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this news item?')">Delete</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-muted">No news yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
