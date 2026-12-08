<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return function (ContainerConfigurator $container): void {
    if (str_starts_with($container->env(), 'test') && class_exists('FriendsOfBehat\SymfonyExtension\Bundle\FriendsOfBehatSymfonyExtensionBundle')) {
        $container->import('@CyfroweSyliusNpsPlugin/tests/Behat/Resources/services.php');
    }
};
