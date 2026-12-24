@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Class Management</h1>
    <p>Manage school classes from Senior 1 to Senior 6.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
</div>
@endsection
