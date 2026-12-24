@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Examination Management</h1>
    <p>Manage examinations and assessment periods.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
</div>
@endsection
