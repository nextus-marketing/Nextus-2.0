<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class BrevoApiTransport extends AbstractTransport
{
    protected string $apiKey;
    protected string $endpoint = 'https://api.brevo.com/v3/smtp/email';

    public function __construct(string $apiKey)
    {
        parent::__construct();
        $this->apiKey = $apiKey;
    }

    protected function doSend(SentMessage $message): void
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException('Brevo API key (BREVO_API_KEY) is not configured.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $fromAddresses = $email->getFrom();
        $senderAddress = !empty($fromAddresses) ? $fromAddresses[0] : null;

        $payload = [
            'sender' => [
                'email' => $senderAddress ? $senderAddress->getAddress() : config('mail.from.address', 'hr@nextusglobalservices.com'),
                'name'  => ($senderAddress && $senderAddress->getName()) ? $senderAddress->getName() : config('mail.from.name', 'Nextus Global Services'),
            ],
            'to' => $this->formatAddresses($email->getTo()),
            'subject' => (string) $email->getSubject(),
        ];

        if ($cc = $email->getCc()) {
            $payload['cc'] = $this->formatAddresses($cc);
        }

        if ($bcc = $email->getBcc()) {
            $payload['bcc'] = $this->formatAddresses($bcc);
        }

        if ($replyTo = $email->getReplyTo()) {
            $firstReply = $replyTo[0];
            $payload['replyTo'] = array_filter([
                'email' => $firstReply->getAddress(),
                'name'  => $firstReply->getName() ?: null,
            ]);
        }

        if ($html = $email->getHtmlBody()) {
            $payload['htmlContent'] = (string) $html;
        }

        if ($text = $email->getTextBody()) {
            $payload['textContent'] = (string) $text;
        }

        $attachments = [];
        foreach ($email->getAttachments() as $attachment) {
            $attachments[] = [
                'content' => base64_encode($attachment->getBody()),
                'name'    => $attachment->getFilename() ?: 'attachment',
            ];
        }
        if (!empty($attachments)) {
            $payload['attachment'] = $attachments;
        }

        $response = Http::withHeaders([
            'api-key'      => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ])->timeout(15)->post($this->endpoint, $payload);

        if (!$response->successful()) {
            throw new \RuntimeException('Brevo API error (' . $response->status() . '): ' . $response->body());
        }
    }

    /**
     * @param  Address[]  $addresses
     */
    protected function formatAddresses(array $addresses): array
    {
        return array_map(function (Address $address) {
            return array_filter([
                'email' => $address->getAddress(),
                'name'  => $address->getName() ?: null,
            ]);
        }, $addresses);
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
