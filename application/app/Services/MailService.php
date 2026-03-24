<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class MailService
{
    public static function load()
    {
        $mailConfig = DB::table('xin_email_configuration')->first();

        if (!$mailConfig) {
            return;
        }

        Config::set('mail.default', $mailConfig->email_type ?? 'smtp');

        Config::set('mail.mailers.smtp.transport', $mailConfig->email_type ?? 'smtp');
        Config::set('mail.mailers.smtp.host', $mailConfig->smtp_host);
        Config::set('mail.mailers.smtp.port', $mailConfig->smtp_port);
        Config::set('mail.mailers.smtp.encryption', $mailConfig->smtp_secure);
        Config::set('mail.mailers.smtp.username', $mailConfig->smtp_username);
        Config::set('mail.mailers.smtp.password', $mailConfig->smtp_password);

        Config::set('mail.from.name', config('app.name'));

        // IMPORTANT: set from address (must be valid email)
        // Config::set('mail.from.address', $mailConfig->smtp_username);

        app()->forgetInstance('mail.manager');
        app()->forgetInstance('mailer');
    }
}