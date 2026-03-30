<?php

declare(strict_types=1);

namespace Documently\DependencyInjection\CompilerPass;

use Documently\Service\DocumentlyFetcher;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class CompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $def = $container->getDefinition(DocumentlyFetcher::class);
        $def->setArgument(0, $container->getParameter('documentlyConfig')['mapping'] ?? []);
    }
}
