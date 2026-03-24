<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrap();

        try {

            // get SMTP config from DB
            $mailConfig = DB::table('xin_email_configuration')->first();

            if (!$mailConfig) {
                return;
            }

            // override mail config
            Config::set('mail.default', $mailConfig->email_type ?? 'smtp');

            Config::set('mail.mailers.smtp.transport', $mailConfig->email_type ?? 'smtp');
            Config::set('mail.mailers.smtp.host', $mailConfig->smtp_host);
            Config::set('mail.mailers.smtp.port', $mailConfig->smtp_port);
            Config::set('mail.mailers.smtp.encryption', $mailConfig->smtp_secure);
            Config::set('mail.mailers.smtp.username', $mailConfig->smtp_username);
            Config::set('mail.mailers.smtp.password', $mailConfig->smtp_password);

            // Config::set('mail.from.address', $mailConfig->smtp_username);
            Config::set('mail.from.name', config('app.name'));
            // Config::set('mail.from.name', $mailConfig->smtp_username);

            // VERY IMPORTANT (reset mail)
            app()->forgetInstance('mail.manager');
            app()->forgetInstance('mailer');
        } catch (\Exception $e) {
            Log::error('Mail config error: ' . $e->getMessage());
        }
    }
}
