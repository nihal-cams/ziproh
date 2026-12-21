<?php

namespace App\Mail;

use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

/** Refuse an anonymous relay even if it accepts mail without advertising AUTH. */
final class AuthenticatedSmtpTransport extends EsmtpTransport
{
    private bool $authenticated = false;

    public function executeCommand(string $command, array $codes): string
    {
        if (str_starts_with($command, 'HELO ') || str_starts_with($command, 'EHLO ')) {
            $this->authenticated = false;
        }
        if (str_starts_with($command, 'MAIL FROM:') && ! $this->authenticated) {
            throw new TransportException('SMTP authentication was not confirmed.');
        }

        $response = parent::executeCommand($command, $codes);
        if (in_array(235, $codes, true) && str_starts_with($response, '235')) {
            $this->authenticated = true;
        }

        return $response;
    }
}
