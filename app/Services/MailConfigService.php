<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailConfigService
{
    public static function apply(array $settings): void
    {
        $mailer = $settings['mail_mailer'] ?? config('mail.default', 'smtp');
        if (! in_array($mailer, ['smtp', 'sendmail', 'log'], true)) {
            $mailer = 'smtp';
        }

        $encryption = $settings['mail_encryption'] ?? 'tls';
        if ($encryption === 'none' || $encryption === '') {
            $encryption = null;
        }

        $password = '';
        if (! empty($settings['mail_password'])) {
            try {
                $password = Crypt::decryptString($settings['mail_password']);
            } catch (\Throwable $e) {
                Log::warning('Could not decrypt mail_password setting.');
                $password = '';
            }
        }

        $username = $settings['mail_username'] ?? '';
        $fromAddress = ! empty($settings['mail_from_address'])
            ? $settings['mail_from_address']
            : ($username ?: config('mail.from.address'));
        $fromName = ! empty($settings['mail_from_name'])
            ? $settings['mail_from_name']
            : ($settings['site_name'] ?? config('mail.from.name', 'Greige Studio'));

        config([
            'mail.default' => $mailer,
            'mail.mailers.smtp.host' => $settings['mail_host'] ?? config('mail.mailers.smtp.host'),
            'mail.mailers.smtp.port' => (int) ($settings['mail_port'] ?? config('mail.mailers.smtp.port', 587)),
            'mail.mailers.smtp.encryption' => $encryption,
            'mail.mailers.smtp.username' => $username ?: null,
            'mail.mailers.smtp.password' => $password ?: null,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);

        $root = Mail::getFacadeRoot();
        if ($root && method_exists($root, 'purge')) {
            $root->purge('smtp');
        }
    }

    /**
     * @return array<int, string>
     */
    public static function parseRecipients(?string $raw): array
    {
        if (empty($raw)) {
            return [];
        }

        $parts = preg_split('/[,;]+/', $raw) ?: [];
        $emails = [];

        foreach ($parts as $part) {
            $email = trim($part);
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emails[] = $email;
            }
        }

        return array_values(array_unique($emails));
    }
}
