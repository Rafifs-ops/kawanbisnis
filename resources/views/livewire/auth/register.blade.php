<x-layouts::auth :title="__('Register')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Create an account')" :description="__('Sign up in seconds with your Google account, no password needed')" />

        <x-auth-error />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-google-button />

        <x-auth-email-disclosure :label="__('Sign up with email')" :open="$errors->any()">
            <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
                @csrf
                <!-- Name -->
                <flux:input
                    name="name"
                    :label="__('Name')"
                    :value="old('name')"
                    type="text"
                    required
                    autocomplete="name"
                    :placeholder="__('Full name')"
                    class="rounded-xl"
                />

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
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Password')"
                    passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                    viewable
                    class="rounded-xl"
                />

                <!-- Confirm Password -->
                <flux:input
                    name="password_confirmation"
                    :label="__('Confirm password')"
                    type="password"
                    required
                    autocomplete="new-password"
                    :placeholder="__('Confirm password')"
                    passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                    viewable
                    class="rounded-xl"
                />

                <div class="flex items-center justify-end">
                    <flux:button type="submit" class="w-full rounded-xl font-semibold" data-test="register-user-button">
                        {{ __('Create account') }}
                    </flux:button>
                </div>
            </form>
        </x-auth-email-disclosure>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-kb-text-muted">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate class="text-kb-blue-electric hover:underline">{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
