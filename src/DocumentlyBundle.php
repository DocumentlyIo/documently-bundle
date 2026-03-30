<?php

declare(strict_types=1);

namespace Documently;

use Documently\DependencyInjection\CompilerPass\CompilerPass;
use Documently\DependencyInjection\DocumentlyExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class DocumentlyBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new CompilerPass);
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        return new DocumentlyExtension();
    }
}
