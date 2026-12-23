@foreach($errors->all() as $error)
    <p class="text-red-600 mb-2">{{ $error }}</p>
@endforeach

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label>Staff Number</label>
        <input name="staff_number" required
            value="{{ old('staff_number', $teacher->staff_number ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>
    <div>
        <label>First Name</label>
        <input name="first_name" required
            value="{{ old('first_name', $teacher->first_name ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>
    <div>
        <label>Last Name</label>
        <input name="last_name" required
            value="{{ old('last_name', $teacher->last_name ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="email" required
            value="{{ old('email', $teacher->email ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>
    <div>
        <label>Phone</label>
        <input name="phone"
            value="{{ old('phone', $teacher->phone ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>
    <div>
        <label>Qualification</label>
        <input name="qualification"
            value="{{ old('qualification', $teacher->qualification ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>

    @if(!isset($teacher))
    <div>
        <label>Temporary Password</label>
        <input type="password" name="password" required minlength="8"
            class="w-full rounded-lg border-gray-300">
    </div>
    @endif
</div>
