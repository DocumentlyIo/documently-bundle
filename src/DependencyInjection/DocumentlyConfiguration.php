<?php

declare(strict_types=1);

namespace Documently\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class DocumentlyConfiguration implements ConfigurationInterface
{
    /**
     * {@inheritdoc}
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('documently');

        $treeBuilder->getRootNode()
            ->children()
//                ->scalarNode('token')
//                    ->isRequired()
//                ->end()
//                ->scalarNode('cname')->end()

                ->arrayNode('mapping')
                    ->isRequired()
//                    ->requiresAtLeastOneElement()
                    ->defaultValue([])
                    ->useAttributeAsKey('name')
                    ->prototype('scalar')->end()
                ->end()

            ->end()
        ;

        return $treeBuilder;
    }
}
