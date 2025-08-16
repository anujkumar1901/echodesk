@extends('layouts.admin')

@section('content')
<div class="container py-4">
  <div class="d-flex">
     <h3 class="mb-3">Notifications</h3>
    <a class="btn btn-primary mb-3 ms-auto" target="blank" href="{{route('admin.notification.new')}}" >Post New</a>
  </div>
  
  <div id="admin-notifications-app"></div>
</div>
@endsection