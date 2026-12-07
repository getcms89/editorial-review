<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\UI\Http;

use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\EditorialReview\Application\ReviewDraft;
use Cms89\EditorialReview\Domain\DraftChanged;
use Cms89\EditorialReview\Domain\ReviewUnavailable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_EDITOR')]
final class ReviewController extends AbstractController
{
    #[Route('/admin/editorial-review/{type}/{id}', name: 'admin_editorial_review', methods: ['GET', 'POST'], requirements: ['type' => 'page|post', 'id' => '[a-f0-9]{32}'], format: 'json')]
    public function review(
        string $type,
        string $id,
        Request $request,
        ReviewDraft $reviews,
        #[MapRequestPayload] ?ReviewPayload $payload = null,
    ): JsonResponse {
        $headers = ['Cache-Control' => 'private, no-store'];
        try {
            if ($request->isMethod('GET')) {
                return $this->json(['review' => $reviews->latest($type, $id)], headers: $headers);
            }
            if (!$this->isCsrfTokenValid('page_editor', $request->headers->get('X-CSRF-Token'))) {
                return $this->json(['message' => 'Reload the editor before requesting a review.'], Response::HTTP_FORBIDDEN, $headers);
            }
            if (null === $payload) {
                return $this->json(['message' => 'Choose a saved draft version.'], Response::HTTP_BAD_REQUEST, $headers);
            }
            // Other editor requests, including publication, can use this session during the provider call.
            $request->getSession()->save();

            return $this->json(['review' => $reviews->run($type, $id, $payload->version)], headers: $headers);
        } catch (\OutOfBoundsException $error) {
            return $this->json(['message' => $error->getMessage()], Response::HTTP_NOT_FOUND, $headers);
        } catch (DraftChanged $error) {
            return $this->json(['message' => $error->getMessage(), 'draftChanged' => true], Response::HTTP_CONFLICT, $headers);
        } catch (UserFacingError $error) {
            return $this->json(['message' => $error->getMessage()], Response::HTTP_CONFLICT, $headers);
        } catch (ReviewUnavailable $error) {
            return $this->json(['message' => $error->getMessage()], Response::HTTP_SERVICE_UNAVAILABLE, $headers);
        }
    }
}
