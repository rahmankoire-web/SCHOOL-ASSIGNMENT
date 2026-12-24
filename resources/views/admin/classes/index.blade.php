<x-app-layout>
<x-slot name="header"><h2>Class Management</h2></x-slot>
<div class='py-6 max-w-4xl mx-auto px-4'>
@if(session('success'))<div>{{ session('success') }}</div>@endif
<form method='POST' action="{{ route('admin.classes.store') }}">
@csrf
<input name='name' placeholder='Class name' required>
<input name='level' placeholder='Level'>
<button>Add Class</button></form>
@forelse($classes as $c)
<div>{{ $c->name }} {{ $c->level ?? '' }}</div>
<form method='POST' action="{{ route('admin.classes.destroy', $c->id) }}">
@csrf @method('DELETE')<button>Delete</button></form>
@empty<p>No classes yet.</p>@endforelse
</div></x-app-layout>
