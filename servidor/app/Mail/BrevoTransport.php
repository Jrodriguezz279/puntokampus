<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class BrevoTransport extends AbstractTransport
{
    public function __construct(
        protected string $apiKey,
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (trim($this->apiKey) === '') {
            throw new TransportException('Falta configurar BREVO_API_KEY para enviar correos.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $envelope = $message->getEnvelope();

        $fromAddress = $email->getFrom()[0] ?? $envelope->getSender();
        $sender = ['email' => $fromAddress->getAddress()];
        if ($fromAddress->getName() !== '') {
            $sender['name'] = $fromAddress->getName();
        }

        $to = array_values(array_map(
            fn (Address $addr) => array_filter([
                'email' => $addr->getAddress(),
                'name' => $addr->getName() !== '' ? $addr->getName() : null,
            ]),
            $email->getTo() ?: $envelope->getRecipients()
        ));

        $payload = array_filter([
            'sender' => $sender,
            'to' => $to,
            'subject' => (string) $email->getSubject(),
            'htmlContent' => $email->getHtmlBody(),
            'textContent' => $email->getTextBody(),
        ], fn ($val) => $val !== null && $val !== '');

        $replyTo = $email->getReplyTo();
        if (!empty($replyTo)) {
            $firstReply = $replyTo[0];
            $payload['replyTo'] = array_filter([
                'email' => $firstReply->getAddress(),
                'name' => $firstReply->getName() !== '' ? $firstReply->getName() : null,
            ]);
        }

        $response = Http::timeout(15)
            ->withHeaders([
                'api-key' => $this->apiKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])
            ->post('https://api.brevo.com/v3/smtp/email', $payload);

        if ($response->failed()) {
            throw new TransportException(
                'Error al enviar correo via Brevo (' . $response->status() . '): ' . $response->body()
            );
        }
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
