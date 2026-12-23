<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Teacher</h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow">
            <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}">
                @csrf
                @method('PUT')
                @include('admin.teachers.form')
                <button class="bg-blue-700 text-white px-6 py-3 rounded-lg mt-6">
                    Update Teacher
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
