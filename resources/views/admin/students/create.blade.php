<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Register New Student</h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-8">
            <form method="POST" action="{{ route('admin.students.store') }}">
                @csrf
                @include('admin.students.form')
                <label>Parent ID</label>
<select name='parent_id'>
<option value=''>-- Select Parent --</option>
@foreach(App\Models\User::where('role','parent')->get() as $u)
<option value='{{ $u->id }}'>{{ $u->name }} ({{ $u->parent_code ?? '' }} - {{ $u->email }})</option>
@endforeach
</select><button class="bg-blue-700 text-white px-6 py-3 rounded-lg mt-5">
                    
<button>Save Student
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
