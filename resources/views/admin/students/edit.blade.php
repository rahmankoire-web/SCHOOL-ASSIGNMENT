<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Student</h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-8">
            <form method="POST" action="{{ route('admin.students.update', $student) }}">
                @csrf
                @method('PUT')
                @include('admin.students.form')
                <button class="bg-blue-700 text-white px-6 py-3 rounded-lg mt-5">
                    Update Student
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
