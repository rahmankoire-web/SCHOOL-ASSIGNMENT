@extends('layouts.app')
@section('content')
<div class="container py-4"><h1>School Management</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('admin.school.update') }}">@csrf @method('PUT')
<label>School Name</label><input name="name" class="form-control mb-2" value="{{ $school->name }}" required>
<label>Address</label><input name="address" class="form-control mb-2" value="{{ $school->address }}">
<label>Phone</label><input name="phone" class="form-control mb-2" value="{{ $school->phone }}">
<label>Email</label><input name="email" class="form-control mb-2" value="{{ $school->email }}">
<label>Motto</label><input name="motto" class="form-control mb-3" value="{{ $school->motto }}">
<button class="btn btn-primary">Save School Profile</button>
<a href="{{ url('/dashboard') }}" class="btn btn-secondary">Back to Dashboard</a></form></div>
@endsection
