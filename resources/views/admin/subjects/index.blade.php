<x-app-layout>
<x-slot name="header"><h2>Subject Management</h2></x-slot>
<div class='py-6 max-w-4xl mx-auto px-4'>
@if(session('success'))<div>{{ session('success') }}</div>@endif
<form method='POST' action="{{ route('admin.subjects.store') }}">
@csrf
<input name='name' placeholder='Subject name' required>
<input name='code' placeholder='Code e.g. ENG'>
<button>Add Subject</button></form>
@forelse($subjects as $s)
<div>{{ $s->name }} {{ $s->code ?? '' }}</div>
<form method='POST' action="{{ route('admin.subjects.destroy', $s->id) }}">
@csrf @method('DELETE')<button>Delete</button></form>
@empty<p>No subjects yet.</p>@endforelse
</div></x-app-layout>
