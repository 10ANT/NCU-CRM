<?php

declare(strict_types = 1);

use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Illuminate\Mail\MailManager;
use Illuminate\Mail\Transport\ArrayTransport;
use Symfony\Component\Mime\Email;

it('captures evaluation email in memory', function () {
    $originalContainer = Container::getInstance();
    $basePath = dirname(__DIR__, 2);
    $app = new Application($basePath);

    try {
        $mailers = require $basePath . '/config/mail.php';
    } finally {
        Container::setInstance($originalContainer);
    }

    $mailManager = new MailManager($app);
    $transport = $mailManager->createSymfonyTransport($mailers['mailers']['array']);
    assert($transport instanceof ArrayTransport);

    expect($transport->messages())->toBeEmpty();

    $transport->send((new Email())
        ->from('crm@example.test')
        ->to('recipient@example.test')
        ->subject('Evaluation email')
        ->text('A sample message.'));

    expect($transport->messages())->toHaveCount(1);
});
