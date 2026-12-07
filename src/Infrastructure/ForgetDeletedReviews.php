<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Infrastructure;

use Cms89\Cms\Blog\Contracts\Event\PostDeleted;
use Cms89\Cms\Content\Contracts\Event\PageDeleted;
use Cms89\EditorialReview\Domain\DraftReview;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/** A new draft can reuse a deleted ID and start again at version one. */
final readonly class ForgetDeletedReviews
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[AsEventListener]
    public function pageDeleted(PageDeleted $event): void
    {
        $this->forget('page', $event->pageId);
    }

    #[AsEventListener]
    public function postDeleted(PostDeleted $event): void
    {
        $this->forget('post', $event->postId);
    }

    private function forget(string $type, string $id): void
    {
        $review = $this->em->find(DraftReview::class, ['contentType' => $type, 'contentId' => $id]);
        if (null !== $review) {
            $this->em->remove($review);
            $this->em->flush();
        }
    }
}
