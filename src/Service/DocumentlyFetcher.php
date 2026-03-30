<?php

declare(strict_types=1);

namespace Documently\Service;

use Doctrine\Persistence\ManagerRegistry;
use Documently\Model\ArticleInterface;
use Exception;
use RuntimeException;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\String\Slugger\AsciiSlugger;

readonly class DocumentlyFetcher
{
    private AsciiSlugger $slugger;

    public function __construct(
        private array $documentlyMapping,
    )
    {
        $this->slugger = new AsciiSlugger;
    }

    public function fetchProject(string $projectId): array
    {
        $client = HttpClient::create(['verify_peer' => false, 'verify_host' => false]);
        $response = $client->request(
            Request::METHOD_GET,
            sprintf(
                'https://app.documently.io/api/projects/%s/public',
                $projectId,
            ),
        );

        if (Response::HTTP_OK === $response->getStatusCode()) {
            return json_decode($response->getContent(), true);
        }

        throw new RuntimeException(
            sprintf('Failed to fetch project with ID %s', $projectId),
        );
    }

    public function updateLocalEntity(array $project, string $entityClass, ManagerRegistry $managerRegistry): void
    {
        $sortOrders = $project['sortOrder'] ?? [];

        foreach ($project['articles'] as $projectArticle) {
            /** @var ArticleInterface $entity */
            $entity = $managerRegistry->getRepository($entityClass)
                ->findOneBy([
                    'externalId' => $projectArticle['id'],
                ])
            ;

            if (!$entity) {
                /** @var ArticleInterface $entity */
                $entity = new $entityClass;
                $entity->setExternalId($projectArticle['id']);

                $managerRegistry->getManager()->persist($entity);
            }

            $entity->setProject($project['id'] ?? '');
            $entity->setArticleGroupId($projectArticle['articleGroupId'] ?? null);
            $entity->setStatus(ArticleInterface::STATUS_PUBLISHED);
            $entity->setTitle($projectArticle['title']);
            $entity->setContent(str_replace("\\\n", "\n", $projectArticle['content']));
            $entity->setLanguage($projectArticle['language']);
            $entity->setSlug($projectArticle['slug'] ?? '');

            if (!$entity->getSlug()) {
                $entity->setSlug($this->slugger->slug($projectArticle['title']));
            }

            $entity->setReadingTime($projectArticle['readingTime']);
            $sortOrder = $this->findSortOrder($sortOrders, $projectArticle);
            $entity->setPosition($sortOrder['position'] ?? 999);

            $managerRegistry->getManager()->flush();
        }

        /** @var ArticleInterface[] $articles */
        $articles = $managerRegistry->getRepository($entityClass)
            ->createQueryBuilder('k')
            ->andWhere('k.status = :status')
            ->setParameter('status', ArticleInterface::STATUS_PUBLISHED)
            ->andWhere('k.externalId IS NOT NULL')
            ->getQuery()
            ->getResult()
        ;

        foreach ($articles as $projectArticle) {
            $sortOrder = $this->findSortOrder($sortOrders, [
                'id' => $projectArticle->getExternalId(),
                'language' => $projectArticle->getLanguage(),
            ]);

            if (isset($sortOrder['parent'])) {
                $chunks = explode('/', $sortOrder['parent']);
                $parentArticle = $managerRegistry
                    ->getRepository($entityClass)
                    ->findOneBy(['externalId' => $chunks[sizeof($chunks) - 1]])
                ;

                $projectArticle->setParent($parentArticle);
            }
        }

        $managerRegistry->getManager()->flush();
    }

    public function matchEntityClass(string $projectId): string
    {
        try {
            $entityClass = array_search($projectId, $this->documentlyMapping, true);

            if (false === $entityClass) {
                throw new RuntimeException();
            }

            return $entityClass;
        }
        catch (Exception $e) {
            throw new RuntimeException('Unknown project type');
        }
    }

    private function findSortOrder(mixed $sortOrder, array $article): ?array
    {
        foreach ($sortOrder[$article['language']] ?? [] as $item) {
            if ($item['article'] === '/api/articles/' . $article['id']) {
                return $item;
            }
        }

        return null;
    }
}
