@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Welcome, {{ auth()->user()->name }}</h4>
        <div id="notification-app"></div>
    </div>

    <p>This is your dashboard.</p>
</div>
@endsection
