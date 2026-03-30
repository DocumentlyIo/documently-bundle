<?php

declare(strict_types=1);

namespace Documently\Model;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\ManyToOne;
use Doctrine\ORM\Mapping\OneToMany;

abstract class DocumentlyArticle implements ArticleInterface
{
    #[Column(type: 'string', length: 36)]
    protected ?string $project = null;

    #[Column(type: 'string', length: 36, nullable: true)]
    protected ?string $articleGroupId = null;

    #[Column(type: 'string', length: 36, nullable: true)]
    protected ?string $externalId = null;

    #[ManyToOne(targetEntity: DocumentlyArticle::class, inversedBy: 'content')]
    protected ?DocumentlyArticle $parent = null;

    #[Column(type: 'string', length: 2)]
    private string $language = 'en';

    #[Column(type: 'integer')]
    private int $position = 1;

    #[Column(type: 'string', length: 16)]
    private string $status = self::STATUS_DRAFT;

    #[Column(type: 'string', length: 255)]
    private string $title = '';

    #[Column(type: 'string', length: 255)]
    private string $slug = '';

    #[Column(type: 'integer')]
    private int $readingTime = 0;// minutes

    #[Column(type: 'string', length: 255, nullable: true)]
    private ?string $iconUrl = null;

    #[Column(type: 'text')]
    private string $content = '';

    #[OneToMany(targetEntity: DocumentlyArticle::class, mappedBy: 'parent')]
    private Collection $children;

    abstract public function getId(): string;

    public function getProject(): ?string
    {
        return $this->project;
    }

    public function setProject(?string $project): void
    {
        $this->project = $project;
    }

    public function getArticleGroupId(): ?string
    {
        return $this->articleGroupId;
    }

    public function setArticleGroupId(?string $articleGroupId): void
    {
        $this->articleGroupId = $articleGroupId;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    public function setExternalId(?string $externalId): void
    {
        $this->externalId = $externalId;
    }

    public function getParent(): ?DocumentlyArticle
    {
        return $this->parent;
    }

    public function setParent(?ArticleInterface $article): void
    {
        $this->parent = $article;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): void
    {
        $this->language = $language;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): void
    {
        $this->slug = $slug;
    }

    public function getReadingTime(): int
    {
        return $this->readingTime;
    }

    public function setReadingTime(int $readingTime): void
    {
        $this->readingTime = $readingTime;
    }

    public function getIconUrl(): ?string
    {
        return $this->iconUrl;
    }

    public function setIconUrl(?string $iconUrl): void
    {
        $this->iconUrl = $iconUrl;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function hasContent(): bool
    {
        return strlen(trim($this->content)) > 0;
    }

    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function setChildren(Collection $children): void
    {
        $this->children = $children;
    }

    public function isParentOf(ArticleInterface $article): bool
    {
        if ($article->getParent()) {
            if ($article->getParent()->getId() === $this->getId()) {
                return true;
            }

            return $this->isParentOf($article->getParent());
        }

        return false;
    }
}
