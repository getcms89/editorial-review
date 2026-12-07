<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()->defaults()->autowire()->autoconfigure();
    $services->load('Cms89\\EditorialReview\\', '../src/')
        ->exclude([
            '../src/Cms89EditorialReviewBundle.php', '../src/Domain/',
            '../src/Application/Finding.php', '../src/Application/ReviewResult.php',
            '../src/UI/Http/ReviewPayload.php',
        ]);
    $services->set('cms89.editorial_review.http_client', HttpClientInterface::class)
        ->factory([HttpClient::class, 'create'])
        ->args([['timeout' => 15, 'max_duration' => 25, 'max_redirects' => 0]]);
};
