@extends('layouts.app')
@section('content')
<div class="container py-4"><h1>Subject Management</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('admin.subjects.store') }}" class="d-flex gap-2 mb-3">@csrf
<input name="name" class="form-control" placeholder="Subject name" required>
<input name="code" class="form-control" placeholder="Code (optional)">
<button class="btn btn-primary">Add Subject</button></form>
<table class="table"><tr><th>Name</th><th>Code</th><th></th></tr>
@foreach($subjects as $s)<tr><td>{{ $s->name }}</td><td>{{ $s->code }}</td>
<td><form method="POST" action="{{ route('admin.subjects.destroy',$s) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach</table>
<a href="{{ url('/dashboard') }}" class="btn btn-secondary">Back to Dashboard</a></div>
@endsection
