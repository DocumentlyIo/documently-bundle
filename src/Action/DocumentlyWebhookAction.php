<?php

declare(strict_types=1);

namespace Documently\Action;

use Doctrine\Persistence\ManagerRegistry;
use Documently\Service\DocumentlyFetcher;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    '/api/webhooks/documently',
    methods: [Request::METHOD_POST],
)]
class DocumentlyWebhookAction extends AbstractController
{
    public function __invoke(
        Request $request,
        ManagerRegistry $managerRegistry,
        DocumentlyFetcher $documentlyFetcher,
    ): Response
    {
        $content = json_decode($request->getContent(), true);

        $projectId = $content['projectId'] ?? '';

        try {
            $entityClass = $documentlyFetcher->matchEntityClass($projectId);

            $project = $documentlyFetcher->fetchProject($projectId);
            $documentlyFetcher->updateLocalEntity($project, $entityClass, $managerRegistry);
        }
        catch (RuntimeException $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
