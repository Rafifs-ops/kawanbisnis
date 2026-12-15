<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Use your Google account to log in quickly and securely')" />

        <x-auth-error />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        {{-- <x-passkey-verify /> --}}

        <x-google-button />

        <x-auth-email-disclosure :label="__('Log in with email')" :open="$errors->any() || session()->has('status')">
            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
                @csrf

                <!-- Email Address -->
                <flux:input
                    name="email"
                    :label="__('Email address')"
                    :value="old('email')"
                    type="email"
                    required
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="rounded-xl"
                />

                <!-- Password -->
                <div class="relative">
                    <flux:input
                        name="password"
                        :label="__('Password')"
                        type="password"
                        required
                        autocomplete="current-password"
                        :placeholder="__('Password')"
                        viewable
                        class="rounded-xl"
                    />

                    @if (Route::has('password.request'))
                        <flux:link class="absolute top-0 text-sm end-0 text-kb-blue-electric hover:underline" :href="route('password.request')" wire:navigate>
                            {{ __('Forgot your password?') }}
                        </flux:link>
                    @endif
                </div>

                <!-- Remember Me -->
                <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

                <div class="flex items-center justify-end">
                    <flux:button type="submit" class="w-full rounded-xl font-semibold" data-test="login-button">
                        {{ __('Log in') }}
                    </flux:button>
                </div>
            </form>
        </x-auth-email-disclosure>

        <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-kb-text-muted">
            <span>{{ __('Don\'t have an account?') }}</span>
            <flux:link :href="route('register')" wire:navigate class="text-kb-blue-electric hover:underline">{{ __('Sign up') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
