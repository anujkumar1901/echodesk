@extends('layouts.app')

@section('content')
<nav class="navbar navbar-light bg-white border-bottom">
  <div class="container">
    <span class="navbar-brand">Dashboard</span>
    <div id="notification-app"></div>
  </div>
</nav>

<div class="container py-4">
  <h4>Hello, {{ auth()->user()->name }}</h4>
  <p class="text-muted">This is your home.</p>
</div>
@endsection
