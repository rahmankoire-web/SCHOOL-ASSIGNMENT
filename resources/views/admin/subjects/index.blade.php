@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Subject Management</h1>
    <p>Manage subjects offered by the school.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
</div>
@endsection
