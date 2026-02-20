<?php

namespace App\Mail;

use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mime\Email;
use SendGrid;
use SendGrid\Mail\Mail;

class SendGridTransport implements TransportInterface
{
    protected $apiKey;

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function send(\Symfony\Component\Mime\RawMessage $message, ?Envelope $envelope = null): ?SentMessage
    {
        // Ensure message is an Email instance (not just RawMessage)
        if (!$message instanceof Email) {
            throw new \InvalidArgumentException('Message must be an instance of Email');
        }

        $sendgrid = new SendGrid($this->apiKey);

        $email = new Mail();

        // From
        $from = $message->getFrom()[0];
        $email->setFrom($from->getAddress(), $from->getName());

        // To
        foreach ($message->getTo() as $recipient) {
            $email->addTo($recipient->getAddress(), $recipient->getName());
        }

        // Subject
        $email->setSubject($message->getSubject());

        // Content
        $htmlBody = $message->getHtmlBody();
        $textBody = $message->getTextBody();

        if ($htmlBody) {
            $email->addContent("text/html", $htmlBody);
        }
        if ($textBody) {
            $email->addContent("text/plain", $textBody);
        }

        try {
            $response = $sendgrid->send($email);

            if ($response->statusCode() >= 400) {
                throw new \Exception("SendGrid API Error: " . $response->body());
            }

            return new SentMessage($message, $envelope ?? Envelope::create($message));
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function __toString(): string
    {
        return 'sendgrid';
    }
}
