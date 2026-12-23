<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">I am a:</label>
            <div class="flex gap-2">
                <label class="flex-1 cursor-pointer"><input type="radio" name="role" value="parent" class="peer sr-only" checked><span class="block text-center py-2 px-2 rounded-lg border peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-sm">Parent</span></label>
                <label class="flex-1 cursor-pointer"><input type="radio" name="role" value="teacher" class="peer sr-only"><span class="block text-center py-2 px-2 rounded-lg border peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-sm">Teacher</span></label>
                <label class="flex-1 cursor-pointer"><input type="radio" name="role" value="admin" class="peer sr-only"><span class="block text-center py-2 px-2 rounded-lg border peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-sm">Admin</span></label>
            </div>
        </div>
        
        <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const role = new URLSearchParams(window.location.search).get('role');
  if (role) {
    const input = document.querySelector('input[name="role"][value="'+role+'"]');
    if (input) input.checked = true;
  }
});
</script>
