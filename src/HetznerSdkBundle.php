<?php

declare(strict_types=1);

namespace ChuckBartowski\HetznerSdk;

use ChuckBartowski\HetznerSdk\Client\CloudClient;
use ChuckBartowski\HetznerSdk\Client\DnsClient;
use ChuckBartowski\HetznerSdk\Client\RobotClient;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

final class HetznerSdkBundle extends AbstractBundle
{
    protected string $extensionAlias = 'hetzner_sdk';

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->floatNode('timeout')->defaultValue(30.0)->end()
                ->booleanNode('retry_failed')->defaultFalse()->end()
                ->integerNode('max_retries')->defaultValue(3)->end()
                ->arrayNode('cloud')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('token')->defaultValue('')->end()
                    ->end()
                ->end()
                ->arrayNode('robot')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('username')->defaultValue('')->end()
                        ->scalarNode('password')->defaultValue('')->end()
                    ->end()
                ->end()
                ->arrayNode('dns')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('token')->defaultValue('')->end()
                    ->end()
                ->end()
            ->end();
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $services = $container->services();

        $services->set(CloudClient::class)
            ->args([
                $config['cloud']['token'],
                $config['timeout'],
                $config['retry_failed'],
                $config['max_retries'],
                service('http_client')->nullOnInvalid(),
            ]);

        $services->set(RobotClient::class)
            ->args([
                $config['robot']['username'],
                $config['robot']['password'],
                $config['timeout'],
                $config['retry_failed'],
                $config['max_retries'],
                service('http_client')->nullOnInvalid(),
            ]);

        $services->set(DnsClient::class)
            ->args([
                $config['dns']['token'],
                $config['timeout'],
                $config['retry_failed'],
                $config['max_retries'],
                service('http_client')->nullOnInvalid(),
            ]);

        $services->set(HetznerCloud::class)->args([service(CloudClient::class)])->public();
        $services->set(HetznerRobot::class)->args([service(RobotClient::class)])->public();
        $services->set(HetznerDns::class)->args([service(DnsClient::class)])->public();

        $services->alias('hetzner_sdk.cloud', HetznerCloud::class)->public();
        $services->alias('hetzner_sdk.robot', HetznerRobot::class)->public();
        $services->alias('hetzner_sdk.dns', HetznerDns::class)->public();
    }
}
