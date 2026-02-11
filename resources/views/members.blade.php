<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Members - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/members.css')
</head>
<body>
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Members</h2>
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
      <div class="card-header">Add Member</div>
      <div class="card-body">
        <form method="POST" action="{{ route('members.store') }}" class="member-form" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" name="first_name" class="form-control" placeholder="First name" value="{{ old('first_name') }}">
            </div>
            <div class="col-md-6">
              <input type="text" name="last_name" class="form-control" placeholder="Last name" value="{{ old('last_name') }}">
            </div>
            <div class="col-md-6">
              <input type="text" name="position" class="form-control" placeholder="Position" value="{{ old('position') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Upload Photo (optional)</label>
              <input type="file" name="photo_file" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
              <small class="text-muted">Or enter image URL/path.</small>
              <input type="text" name="photo" class="form-control mt-1" placeholder="Photo URL or path (e.g. /images/member.jpg)" value="{{ old('photo') }}">
            </div>
          </div>
          <button class="btn btn-primary mt-3">Save</button>
        </form>
      </div>
    </div>
  @endif

  <div class="table-responsive member-table-wrap">
    <table class="table table-striped member-table mb-0 align-middle">
      <thead>
        <tr>
          <th>Name</th>
          <th>Position</th>
          <th>Photo</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($members as $member)
          <tr>
            <td>{{ trim($member->first_name . ' ' . $member->last_name) }}</td>
            <td>{{ $member->position }}</td>
            <td>
              @if (!empty($member->photo))
                @php
                  $rawPhoto = trim($member->photo);
                  if (preg_match('/^(https?:)?\/\//i', $rawPhoto)) {
                    $photoUrl = $rawPhoto;
                  } elseif (str_starts_with($rawPhoto, '/')) {
                    $photoUrl = asset(ltrim($rawPhoto, '/'));
                  } elseif (str_starts_with($rawPhoto, 'storage/')) {
                    $photoUrl = asset($rawPhoto);
                  } else {
                    $photoUrl = asset('storage/' . ltrim($rawPhoto, '/'));
                  }
                @endphp
                <img
                  src="{{ $photoUrl }}"
                  alt="{{ trim($member->first_name . ' ' . $member->last_name) }}"
                  class="member-photo"
                  onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                >
                <span style="display:none;" class="text-muted small">Image unavailable</span>
              @else
                <span class="text-muted small">No photo</span>
              @endif
            </td>
            <td class="text-end">
              @if (auth()->user() && auth()->user()->role === 'admin')
                <div class="member-actions">
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('members.edit', $member) }}">Edit</a>
                  <form method="POST" action="{{ route('members.destroy', $member) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this member?')">Delete</button>
                  </form>
                </div>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-muted">No members yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
