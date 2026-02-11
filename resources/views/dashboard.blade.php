<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/dashboard.css')
</head>
<body class="dashboard-page">
  <header class="topbar">
    <div class="brand-wrap">
      <img src="{{ asset('sklogo.png') }}" alt="SK Logo" class="brand-logo">
      <div class="brand-copy">
        <h1>SK <span>CONNECT</span></h1>
        <p>Welcome, {{ auth()->user()->fullname ?? auth()->user()->username ?? auth()->user()->email }}!</p>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-light logout-btn" type="submit">Logout</button>
    </form>
  </header>

  <nav class="dashboard-nav" aria-label="Dashboard Navigation">
    <a href="{{ route('dashboard') }}" class="active">Home</a>
    <a href="{{ route('members.index') }}">SK Members</a>
    <a href="{{ route('events.index') }}">Events</a>
    <a href="{{ route('budget.index') }}">Budget Reports</a>
    <a href="{{ route('news.index') }}">News</a>
    @if (auth()->user() && auth()->user()->role === 'admin')
      <a href="{{ route('users.index') }}">Manage Users</a>
    @endif
  </nav>

  <main class="dashboard-main">
    <section class="hero-card">
      <img src="{{ asset('sklogo.png') }}" alt="SK Connect" class="hero-image">
      <div class="hero-text">
        <h2>SK CONNECT DASHBOARD</h2>
        <p>Select a feature to manage records, announcements, events, and members.</p>
      </div>
      <div class="quick-links">
        <a class="btn btn-primary" href="{{ route('events.index') }}">Open Events</a>
        <a class="btn btn-primary" href="{{ route('members.index') }}">Open Members</a>
        <a class="btn btn-primary" href="{{ route('budget.index') }}">Open Budget</a>
        <a class="btn btn-primary" href="{{ route('news.index') }}">Open News</a>
      </div>
    </section>
  </main>
</body>
</html>
