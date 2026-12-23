<x-guest-layout>
    
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">I am a:</label>
            <div class="flex gap-2">
                <label class="flex-1 cursor-pointer"><input type="radio" name="role" value="parent" class="peer sr-only" checked><span class="block text-center py-2 px-2 rounded-lg border peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-sm">Parent</span></label>
                <label class="flex-1 cursor-pointer"><input type="radio" name="role" value="teacher" class="peer sr-only"><span class="block text-center py-2 px-2 rounded-lg border peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-sm">Teacher</span></label>
                <label class="flex-1 cursor-pointer"><input type="radio" name="role" value="admin" class="peer sr-only"><span class="block text-center py-2 px-2 rounded-lg border peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-sm">Admin</span></label>
            </div>
        </div>
        
        <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
