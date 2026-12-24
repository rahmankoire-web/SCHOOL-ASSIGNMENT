<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Student Management</h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Registered Students</h1>
                <a href="{{ route('admin.students.create') }}"
                   class="bg-blue-700 text-white px-5 py-3 rounded-lg">
                    + Register Student
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-4">Admission No.</th>
                            <th class="p-4">Student Name</th>
                            <th class="p-4">Gender</th>
                            <th class="p-4">Class</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr class="border-b">
                                <td class="p-4">{{ $student->admission_number }}</td>
                                <td class="p-4">{{ $student->first_name }} {{ $student->last_name }}</td>
                                <td class="p-4">{{ $student->gender ?? '—' }}</td>
                                <td class="p-4">{{ $student->schoolClass->name }}</td>
                                <td class="p-4 flex gap-3">
                                    <a class="text-blue-600"
                                       href="{{ route('admin.students.edit', $student) }}">Edit</a>

                                    <form method="POST"
                                          action="{{ route('admin.students.destroy', $student) }}"
                                          onsubmit="return confirm('Delete this student?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Delete</button>
                                    <label>Parent</label><select name='parent_id'><option value=''>-- No Parent --</option>@foreach(App\Models\User::where('role','parent')->get() as $u)<option value='{{ $u->id }}'>{{ $u->name }} ({{ $u->parent_code ?? '' }} - {{ $u->email }})</option>@endforeach</select><label>Parent</label><select name='parent_id'><option value=''>-- No Parent --</option>@foreach(App\Models\User::where('role','parent')->get() as $u)<option value='{{ $u->id }}'>{{ $u->name }} ({{ $u->parent_code ?? '' }} - {{ $u->email }})</option>@endforeach</select></form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">
                                    No students registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
