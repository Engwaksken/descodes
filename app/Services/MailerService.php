<?php

namespace App\Services;

use App\Models\EmailSetting;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Thin wrapper around PHPMailer so the rest of the app never touches the
 * library directly. SMTP configuration is read from the `email_settings`
 * table when an active row exists (managed from Admin → Email Settings);
 * otherwise it falls back to config/phpmailer.php (.env MAIL_* values).
 */
class MailerService
{
    protected function setting(string $key, $default = null)
    {
        $db = EmailSetting::current();

        $map = [
            'host' => 'smtp_host',
            'port' => 'smtp_port',
            'username' => 'smtp_user',
            'password' => 'smtp_password',
            'encryption' => 'smtp_secure',
            'from_address' => 'from_email',
            'from_name' => 'from_name',
        ];

        if ($db && isset($map[$key]) && $db->{$map[$key]} !== null && $db->{$map[$key]} !== '') {
            return $db->{$map[$key]};
        }

        return config('phpmailer.'.$key, $default);
    }

    protected function makeMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);

        if (config('phpmailer.use_php_mail') && ! EmailSetting::current()) {
            $mail->isMail();
        } else {
            $mail->isSMTP();
            $mail->Host = $this->setting('host');
            $mail->Port = (int) $this->setting('port');
            $mail->SMTPAuth = (bool) config('phpmailer.smtp_auth', true);

            if ($mail->SMTPAuth) {
                $mail->Username = $this->setting('username');
                $mail->Password = $this->setting('password');
            }

            $encryption = $this->setting('encryption');
            if ($encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPAutoTLS = false;
            }
        }

        $mail->setFrom($this->setting('from_address'), $this->setting('from_name'));
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        return $mail;
    }

    /**
     * Send a simple test email to verify the current SMTP configuration works.
     * Used by the "Send Test Email" button on Admin → Email Settings.
     *
     * @return array{success: bool, message: string}
     */
    public function sendTestEmail(string $toAddress): array
    {
        try {
            $mail = $this->makeMailer();
            $mail->addAddress($toAddress);
            $mail->Subject = 'Descodes Uganda CMS — Test Email';
            $mail->Body = '<p>This is a test email confirming your SMTP settings are working correctly.</p>'
                .'<p style="color:#8fa3b3;font-size:12px;">Sent from the Descodes Uganda CMS admin dashboard.</p>';
            $mail->AltBody = 'This is a test email confirming your SMTP settings are working correctly.';
            $mail->send();

            return ['success' => true, 'message' => 'Test email sent successfully to '.$toAddress.'.'];
        } catch (PHPMailerException $e) {
            report($e);

            return ['success' => false, 'message' => 'Failed to send: '.$e->getMessage()];
        }
    }

    /**
     * Notify the site admin that a new contact-form message came in.
     */
    public function sendContactNotification(string $name, string $email, ?string $subject, string $message): bool
    {
        try {
            $mail = $this->makeMailer();
            $mail->addAddress(config('phpmailer.admin_notify_address'));
            $mail->addReplyTo($email, $name);
            $mail->Subject = 'New Website Enquiry: '.($subject ?: 'General Enquiry');
            $mail->Body = view('emails.contact-notification', compact('name', 'email', 'subject', 'message'))->render();
            $mail->AltBody = "New enquiry from {$name} <{$email}>\n\nSubject: {$subject}\n\n{$message}";

            return $mail->send();
        } catch (PHPMailerException $e) {
            report($e);

            return false;
        }
    }

    /**
     * Send a short auto-reply / acknowledgement back to the person who submitted the form.
     */
    public function sendContactAutoReply(string $name, string $email): bool
    {
        try {
            $mail = $this->makeMailer();
            $mail->addAddress($email, $name);
            $mail->Subject = 'Thanks for reaching out to Descodes Uganda Holdings';
            $mail->Body = view('emails.contact-autoreply', compact('name'))->render();
            $mail->AltBody = "Hi {$name}, thank you for contacting Descodes Uganda Holdings. We have received your message and will respond shortly.";

            return $mail->send();
        } catch (PHPMailerException $e) {
            report($e);

            return false;
        }
    }
}
