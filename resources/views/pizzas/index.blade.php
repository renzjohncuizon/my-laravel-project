@extends('layouts.app')

@section('content')

<div class="wrapper pizza-index">
  <h1>Pizza Orders</h1>

  <!-- Flash success message -->
  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @foreach($pizzas as $pizza)
    <div class="pizza-item d-flex align-items-center justify-content-between mb-3 p-2 border rounded
        {{ $pizza->status === 'completed' ? 'bg-light text-muted' : '' }}">
      
      <!-- Pizza name and image -->
      <div class="d-flex align-items-center">
        <img src="/img/pizza.png" alt="pizza icon" class="me-2" style="width:40px; height:40px;">
        <h4 class="mb-0">
          <a href="{{ route('pizzas.show', $pizza->id) }}">{{ $pizza->name }}</a>
        </h4>
        <span class="ms-3 badge {{ $pizza->status === 'completed' ? 'bg-success' : 'bg-warning' }}">
          {{ ucfirst($pizza->status) }}
        </span>
      </div>

      <!-- Delete button (disabled if completed) -->
      <form action="{{ route('pizzas.destroy', $pizza->id) }}" method="POST"
            onsubmit="return confirm('Are you sure you want to delete this pizza?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" 
                  {{ $pizza->status === 'completed' ? 'disabled' : '' }}>
              Delete
          </button>
      </form>
    </div>
  @endforeach
</div>

@endsection
