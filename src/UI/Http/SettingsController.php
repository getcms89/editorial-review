<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\UI\Http;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class SettingsController extends AbstractController
{
    #[Route('/admin/plugins/editorial-review', name: 'admin_editorial_review_settings', methods: ['GET', 'POST'])]
    public function settings(): Response
    {
        return $this->redirectToRoute('admin_ai_settings', status: Response::HTTP_SEE_OTHER);
    }
}
