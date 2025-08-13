@extends('layouts.app')

@section('content')

<div class="container py-4" id="app">
  <h4>Hello, {{ auth()->user()->name }}</h4>
  <p class="text-muted">This is your home.</p>
</div>
@endsection
