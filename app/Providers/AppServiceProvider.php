<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Contracts\SmsProviderInterface::class, function ($app) {
            // In the future, this can resolve TwilioSmsProvider or others based on config
            return new \App\Services\Sms\LogSmsProvider();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Database\Eloquent\Model::preventLazyLoading(! $this->app->isProduction());

        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $mailHost = \App\Models\Setting::get('smtp_host');
            $mailPort = \App\Models\Setting::get('smtp_port');
            $mailUsername = \App\Models\Setting::get('smtp_username');
            $mailPassword = \App\Models\Setting::get('smtp_password');
            $mailEncryption = \App\Models\Setting::get('smtp_encryption');
            $mailFromAddress = \App\Models\Setting::get('mail_from_address');
            $mailFromName = \App\Models\Setting::get('mail_from_name');

            if ($mailHost) {
                config([
                    'mail.mailers.smtp.host' => $mailHost,
                    'mail.mailers.smtp.port' => $mailPort,
                    'mail.mailers.smtp.encryption' => $mailEncryption,
                    'mail.mailers.smtp.username' => $mailUsername,
                    'mail.mailers.smtp.password' => $mailPassword,
                    'mail.from.address' => $mailFromAddress,
                    'mail.from.name' => $mailFromName,
                ]);
            }
        }
    }
}
