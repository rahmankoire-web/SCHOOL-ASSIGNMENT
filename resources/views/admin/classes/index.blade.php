@extends('layouts.app')
@section('content')
<div class="container py-4"><h1>Class Management</h1>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('admin.classes.store') }}" class="d-flex gap-2 mb-3">@csrf
<input name="name" class="form-control" placeholder="Class name e.g. Senior 1" required>
<input name="level" class="form-control" placeholder="Level">
<button class="btn btn-primary">Add Class</button></form>
<table class="table"><tr><th>Class</th><th>Level</th><th>Students</th><th></th></tr>
@foreach($classes as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->level }}</td><td>{{ $c->students_count }}</td>
<td><form method="POST" action="{{ route('admin.classes.destroy',$c) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach</table>
<a href="{{ url('/dashboard') }}" class="btn btn-secondary">Back to Dashboard</a></div>
@endsection
