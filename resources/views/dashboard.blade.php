<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
<body>
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-outline-danger">Logout</button>
    </form>
  </div>

  <div class="alert alert-info">
    Welcome, {{ auth()->user()->fullname ?? auth()->user()->username ?? auth()->user()->email }}!
  </div>

  <div class="list-group">
    <a class="list-group-item list-group-item-action" href="{{ route('events.index') }}">Events</a>
    <a class="list-group-item list-group-item-action" href="{{ route('news.index') }}">News</a>
    <a class="list-group-item list-group-item-action" href="{{ route('members.index') }}">Members</a>
    <a class="list-group-item list-group-item-action" href="{{ route('budget.index') }}">Budget</a>
    @if (auth()->user() && auth()->user()->role === 'admin')
      <a class="list-group-item list-group-item-action" href="{{ route('users.index') }}">Manage Users</a>
    @endif
  </div>
</div>
</body>
</html>
