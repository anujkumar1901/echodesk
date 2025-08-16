@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h2>All Users</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Unread Notifications</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->unread_count ? 'bg-danger' : 'bg-secondary' }}">
                        {{ $user->unread_count }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('impersonate.start', $user) }}" target="blank" class="btn btn-sm btn-primary">
                        Login as {{ $user->name }}
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
