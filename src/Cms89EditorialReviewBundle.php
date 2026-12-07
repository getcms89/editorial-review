<?php

declare(strict_types=1);

namespace Cms89\EditorialReview;

use Cms89\Cms\Plugins\Contracts\PluginBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class Cms89EditorialReviewBundle extends AbstractBundle implements PluginBundle
{
    public function pluginId(): string
    {
        return 'editorial-review';
    }

    public function prependExtension(ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $container->prependExtensionConfig('doctrine', ['orm' => ['mappings' => ['Cms89EditorialReview' => [
            'type' => 'xml', 'is_bundle' => false,
            'dir' => $this->getPath().'/config/doctrine', 'prefix' => 'Cms89\\EditorialReview\\Domain',
        ]]]]);
        $container->prependExtensionConfig('doctrine_migrations', ['migrations_paths' => [
            'Cms89\\EditorialReview\\Migrations' => $this->getPath().'/migrations',
        ]]);
    }

    public function loadExtension(array $config, ContainerConfigurator $configurator, ContainerBuilder $container): void
    {
        $configurator->import('../config/services.php');
    }
}
