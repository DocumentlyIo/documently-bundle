<?php

declare(strict_types=1);

namespace Documently\Model;

interface ArticleInterface
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public function getArticleGroupId():? string;
    public function setArticleGroupId(?string $articleGroupId);

    public function getContent(): string;
    public function hasContent(): bool;
    public function setContent(string $content);

    public function getExternalId();
    public function setExternalId(?string $externalId);

    public function getProject(): ?string;
    public function setProject(string $project);

    public function setStatus(string $status);
    public function setTitle(string $title);

    public function getLanguage();
    public function setLanguage(?string $language);

    public function getSlug();
    public function setSlug(?string $slug);

    public function getReadingTime(): int;
    public function setReadingTime(int $readingTime);

    public function getPosition(): int;
    public function setPosition(int $position);

    public function getParent(): mixed;
    public function setParent(?ArticleInterface $article);
}
