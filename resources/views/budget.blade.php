<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Budget - SK CONNECT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite('resources/css/budget.css')
</head>
<body>
@php
    $today = now()->toDateString();
@endphp
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Budget</h2>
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
      <div class="card-header">Add Budget Entry</div>
      <div class="card-body">
        <form method="POST" action="{{ route('budget.store') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-3">
              <select name="type" class="form-select" required>
                <option value="">Type</option>
                <option value="Income" @selected(old('type') === 'Income')>Income</option>
                <option value="Expense" @selected(old('type') === 'Expense')>Expense</option>
              </select>
            </div>
            <div class="col-md-3">
              <input type="text" name="category" class="form-control" placeholder="Category" value="{{ old('category') }}">
            </div>
            <div class="col-md-2">
              <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required value="{{ old('amount') }}">
            </div>
            <div class="col-md-4">
              <input type="date" name="date" class="form-control" min="{{ $today }}" required value="{{ old('date') }}">
            </div>
            <div class="col-12">
              <textarea name="description" class="form-control" rows="2" placeholder="Description">{{ old('description') }}</textarea>
            </div>
            <div class="col-12">
              <input type="text" name="receipt_path" class="form-control" placeholder="Receipt path (optional)" value="{{ old('receipt_path') }}">
            </div>
          </div>
          <button class="btn btn-primary mt-3">Save</button>
        </form>
      </div>
    </div>
  @endif

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Type</th>
        <th>Category</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Description</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse ($budgets ?? [] as $item)
        <tr>
          <td>{{ $item->type }}</td>
          <td>{{ $item->category }}</td>
          <td>{{ $item->amount }}</td>
          <td>{{ $item->date }}</td>
          <td>{{ $item->description }}</td>
          <td class="text-nowrap">
            @if (auth()->user() && auth()->user()->role === 'admin')
              <form method="POST" action="{{ route('budget.destroy', $item) }}" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this entry?')">Delete</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted">No budget entries yet.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
</body>
</html>
