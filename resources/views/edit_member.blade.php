<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Member - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/members.css')
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-3">Edit Member</h2>

  @if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('members.update', $member) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">First Name</label>
      <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $member->first_name) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $member->last_name) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Position</label>
      <input type="text" name="position" class="form-control" value="{{ old('position', $member->position) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Upload New Photo (optional)</label>
      <input type="file" name="photo_file" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
      <label class="form-label">Or Photo URL/Path</label>
      <input type="text" name="photo" class="form-control" value="{{ old('photo', $member->photo) }}">
      <small class="text-muted">Use a full URL or a public path like <code>/images/member.jpg</code>.</small>
    </div>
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
      <div class="mb-3">
        <label class="form-label d-block">Current Photo</label>
        <img src="{{ $photoUrl }}" alt="{{ trim($member->first_name . ' ' . $member->last_name) }}" style="max-width: 180px; border-radius: 10px;">
      </div>
    @endif
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="{{ route('members.index') }}">Cancel</a>
  </form>
</div>
</body>
</html>
