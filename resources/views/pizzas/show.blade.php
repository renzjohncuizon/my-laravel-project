@extends('layouts.app')

@section('content')
<div class="wrapper pizza-details">
    <h1>Order for {{ $pizza->name }}</h1>
    <p class="type">Type - {{ $pizza->type}}</p>
    <p class="base">Base - {{ $pizza->base}}</p>
    <p class="toppings">Extra toppings:</p>
    <ul>
        @foreach($pizza->toppings as $topping)
            <li>{{ $topping }}</li>
        @endforeach
    </ul>
    <!-- Complete Order Button -->
    @if($pizza->status !== 'completed')
        <form action="{{ route('pizzas.complete', $pizza->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button class="btn btn-success">Complete Order</button>
        </form>
    @else
        <p class="text-success">✅ This order is completed!</p>
    @endif
    
    <!-- Delete Button -->
    <form action="{{ route('pizzas.destroy', $pizza->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this pizza?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
    </form>
</div>

<a href="{{route('pizzas.index')}}" class="back"> <- Back to all pizzas</a>
@endsection