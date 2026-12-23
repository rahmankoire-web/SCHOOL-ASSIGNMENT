<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Teacher Management</h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">Registered Teachers</h1>
                <a href="{{ route('admin.teachers.create') }}"
                   class="bg-blue-700 text-white px-5 py-3 rounded-lg">
                    + Add Teacher
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-5 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-4">Staff Number</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Phone</th>
                            <th class="p-4">Qualification</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                            <tr class="border-b">
                                <td class="p-4">{{ $teacher->staff_number }}</td>
                                <td class="p-4">{{ $teacher->first_name }} {{ $teacher->last_name }}</td>
                                <td class="p-4">{{ $teacher->email }}</td>
                                <td class="p-4">{{ $teacher->phone ?? '—' }}</td>
                                <td class="p-4">{{ $teacher->qualification ?? '—' }}</td>
                                <td class="p-4">
                                    <a class="text-blue-600"
                                       href="{{ route('admin.teachers.edit', $teacher) }}">Edit</a>

                                    <form method="POST"
                                          action="{{ route('admin.teachers.destroy', $teacher) }}"
                                          onsubmit="return confirm('Delete this teacher?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 ml-2">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center">
                                    No teachers registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
