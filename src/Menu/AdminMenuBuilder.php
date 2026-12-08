<?php

declare(strict_types=1);

namespace Cyfrowe\SyliusNpsPlugin\Menu;

use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

/**
 * Adds the NPS section to the admin menu through the UI bundle's event, so no core template
 * is touched.
 */
final class AdminMenuBuilder
{
    public function buildMenu(MenuBuilderEvent $event): void
    {
        $nps = $event->getMenu()
            ->addChild('cyfrowe_nps')
            ->setLabel('cyfrowe_nps.ui.nps')
            ->setLabelAttribute('icon', 'tabler:heart-handshake')
        ;

        $nps
            ->addChild('cyfrowe_nps_responses', [
                'route' => 'cyfrowe_nps_admin_survey_index',
                'extras' => ['routes' => [
                    ['route' => 'cyfrowe_nps_admin_survey_show'],
                ]],
            ])
            ->setLabel('cyfrowe_nps.ui.responses')
            ->setLabelAttribute('icon', 'tabler:bubble-text')
        ;

        $nps
            ->addChild('cyfrowe_nps_configuration', [
                'route' => 'cyfrowe_nps_admin_channel_configuration_index',
                'extras' => ['routes' => [
                    ['route' => 'cyfrowe_nps_admin_channel_configuration_create'],
                    ['route' => 'cyfrowe_nps_admin_channel_configuration_update'],
                ]],
            ])
            ->setLabel('cyfrowe_nps.ui.settings')
            ->setLabelAttribute('icon', 'tabler:settings')
        ;
    }
}
