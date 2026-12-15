<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        try {
            if (Schema::hasTable('notifysettings')) {
                $mail = DB::table('notifysettings')->first();
                if ($mail) {
                    Config::set('mail.default', $mail->mail_driver ?: 'smtp');
                    Config::set('mail.mailers.smtp.host', $mail->mail_host);
                    Config::set('mail.mailers.smtp.port', $mail->mail_port);
                    Config::set('mail.mailers.smtp.encryption', $mail->mail_encryption);
                    Config::set('mail.mailers.smtp.username', $mail->mail_username);
                    Config::set('mail.mailers.smtp.password', $mail->mail_password);
                    Config::set('mail.from', [
                        'address' => $mail->mail_from_address,
                        'name' => $mail->mail_from_name,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Skip if DB is unavailable during CLI/bootstrap (e.g., package:discover).
        }
    }
}
