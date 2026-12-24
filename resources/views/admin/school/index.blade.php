<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">School Management</h2></x-slot>
<div class="py-6 max-w-4xl mx-auto px-4">
  @if(session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>@endif
  <form method="POST" action="{{ route('admin.school.update') }}" class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div><label class="block text-sm font-medium">School Name *</label><input name="name" value="{{ old('name', $school->name ?? '') }}" required class="w-full border rounded p-2"></div>
      <div><label class="block text-sm font-medium">Motto</label><input name="motto" value="{{ old('motto', $school->motto ?? '') }}" class="w-full border rounded p-2"></div>
      <div><label class="block text-sm font-medium">Phone</label><input name="phone" value="{{ old('phone', $school->phone ?? '') }}" class="w-full border rounded p-2"></div>
      <div><label class="block text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email', $school->email ?? '') }}" class="w-full border rounded p-2"></div>
      <div><label class="block text-sm font-medium">Principal / Headteacher</label><input name="principal_name" value="{{ old('principal_name', $school->principal_name ?? '') }}" class="w-full border rounded p-2"></div>
      <div><label class="block text-sm font-medium">Website</label><input name="website" value="{{ old('website', $school->website ?? '') }}" class="w-full border rounded p-2"></div>
      <div class="md:col-span-2"><label class="block text-sm font-medium">Address</label><textarea name="address" rows="3" class="w-full border rounded p-2">{{ old('address', $school->address ?? '') }}</textarea></div>
    </div>
    <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Save School Profile</button>
  </form>
</div>
</x-app-layout>
