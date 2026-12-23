@foreach($errors->all() as $error)
    <p class="text-red-600 mb-2">{{ $error }}</p>
@endforeach

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block mb-2">Admission Number</label>
        <input name="admission_number" required
            value="{{ old('admission_number', $student->admission_number ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="block mb-2">First Name</label>
        <input name="first_name" required
            value="{{ old('first_name', $student->first_name ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="block mb-2">Last Name</label>
        <input name="last_name" required
            value="{{ old('last_name', $student->last_name ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="block mb-2">Gender</label>
        <select name="gender" class="w-full rounded-lg border-gray-300">
            <option value="">Select Gender</option>
            <option value="Male" @selected(old('gender', $student->gender ?? '') == 'Male')>Male</option>
            <option value="Female" @selected(old('gender', $student->gender ?? '') == 'Female')>Female</option>
        </select>
    </div>

    <div>
        <label class="block mb-2">Date of Birth</label>
        <input type="date" name="date_of_birth"
            value="{{ old('date_of_birth', $student->date_of_birth ?? '') }}"
            class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="block mb-2">Class</label>
        <select name="class_id" required class="w-full rounded-lg border-gray-300">
            <option value="">Select Class</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    @selected(old('class_id', $student->class_id ?? '') == $class->id)>
                    {{ $class->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
