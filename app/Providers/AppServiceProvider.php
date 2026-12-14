<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Livewire\Blaze\Blaze;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configurePerformance();

        Mail::extend('brevo', function (array $config) {
            return (new BrevoTransportFactory)->create(
                Dsn::fromString('brevo+api://'.config('services.brevo.key').'@default')
            );
        });
    }

    /**
     * Speed up rendering and page transitions.
     *
     * Blaze compiles the app's anonymous Blade components into plain PHP
     * functions (Flux components already opt in via @blaze), and the
     * wire:navigate progress bar uses the brand color.
     */
    protected function configurePerformance(): void
    {
        Blaze::optimize()->in(resource_path('views/components'));

        config(['livewire.navigate.progress_bar_color' => '#6fc6fa']);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn (): ?Password => app()->isProduction()
                ? Password::min(12)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
                : null,
        );
    }
}
