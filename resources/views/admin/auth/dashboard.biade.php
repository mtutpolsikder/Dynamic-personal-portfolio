@extends('admin.layouts.app')

@section('content')
<div class="dashboard">
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>This is your advanced admin dashboard. You can now create, edit, and manage all content!</p>
</div>
@endsection