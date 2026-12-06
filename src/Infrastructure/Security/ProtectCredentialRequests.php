<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Infrastructure\Security;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\Profiler\Profiler;

#[AsEventListener(event: KernelEvents::REQUEST, priority: 64)]
final readonly class ProtectCredentialRequests
{
    public function __construct(private ?Profiler $profiler = null)
    {
    }

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if ($request->isMethod('POST') && '/admin/plugins/editorial-review' === rtrim($request->getPathInfo(), '/')) {
            $this->profiler?->disable();
        }
    }
}
