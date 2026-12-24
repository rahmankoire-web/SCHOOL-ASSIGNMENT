<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Examination Management</h2></x-slot>
<div class="py-6 max-w-4xl mx-auto">
  @if(session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>@endif
  <form method="POST" action="{{ route('admin.examinations.store') }}" class="bg-white p-4 rounded shadow mb-6">
    @csrf
    <div class="grid grid-cols-2 gap-3">
      <input name="name" placeholder="Examination name e.g. Mid-Term Exams" required class="border rounded p-2">
      <input name="term" placeholder="Term e.g. Term 1" class="border rounded p-2">
      <input name="year" placeholder="Year e.g. 2026" class="border rounded p-2">
      <input type="date" name="exam_date" class="border rounded p-2">
      <input name="description" placeholder="Description (optional)" class="border rounded p-2 col-span-2">
    </div>
    <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded">Add Examination</button>
  </form>
  <div class="bg-white rounded shadow">
    @forelse($examinations as $e)
      <div class="flex justify-between p-3 border-b">
        <div><b>{{ $e->name }}</b> <span class="text-gray-500">{{ $e->term }} {{ $e->year }} {{ $e->exam_date }}</span><br><small>{{ $e->description }}</small></div>
        <form method="POST" action="{{ route('admin.examinations.destroy', $e) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
      </div>
    @empty <p class="p-4 text-gray-500">No examinations yet.</p> @endforelse
  </div>
</div>
</x-app-layout>
