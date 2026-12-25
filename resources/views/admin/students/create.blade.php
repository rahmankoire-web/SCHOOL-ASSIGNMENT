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
</select>
  <div style="margin-bottom:12px;">
    <label><b>Assign to Teacher *</b></label>
    <select name="teacher_id" required style="width:100%;padding:10px;border-radius:10px;border:1px solid #ddd;">
      <option value="">-- Select Teacher --</option>
      @foreach(\App\Models\User::where('role','teacher')->get() as $teacher)
        <option value="{{ $teacher->id }}" @if(($student->teacher_id ?? '')==$teacher->id) selected @endif>{{ $teacher->name }}</option>
      @endforeach
    </select>
  </div>
  <button class="bg-blue-700 text-white px-6 py-3 rounded-lg mt-5">Save Student</button>
            </form>
        </div>
    </div>
</x-app-layout>
