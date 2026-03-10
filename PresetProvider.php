<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\PredefinedSegments;

use Piwik\Piwik;

class PresetProvider
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getDefaultPresets(): array
    {
        $presets = $this->getPresetDefinitions();
        Piwik::postEvent('PredefinedSegments.getSegments', [&$presets]);
        return array_values(array_filter(
            array_map(function (array $preset): array {
                // Sanitize name: plain text only, max 255 chars
                $preset['name']       = substr(strip_tags((string) ($preset['name'] ?? '')), 0, 255);
                // Sanitize definition: strip tags, max 8192 chars
                $preset['definition'] = substr(strip_tags((string) ($preset['definition'] ?? '')), 0, 8192);
                return $preset;
            }, $presets),
            function (array $preset): bool {
                return $preset['name'] !== '' && $preset['definition'] !== '';
            }
        ));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getPresetDefinitions(): array
    {
        return [
            [
                'name' => Piwik::translate('PredefinedSegments_PurchasedSomething'),
                'definition' => 'visitEcommerceStatus==ordered,visitEcommerceStatus==orderedThenAbandonedCart',
            ],
            [
                'name' => Piwik::translate('PredefinedSegments_ConvertedAGoal'),
                'definition' => 'visitConverted==1',
            ],
            [
                'name' => Piwik::translate('PredefinedSegments_DirectReferrer'),
                'definition' => 'referrerType==direct',
            ],
            [
                'name' => Piwik::translate('PredefinedSegments_UsedSearch'),
                'definition' => 'searches>0',
            ],
            [
                'name' => Piwik::translate('PredefinedSegments_MobileVisitors'),
                'definition' => 'deviceType==smartphone,deviceType==tablet,deviceType==feature phone,deviceType==phablet',
            ],
            [
                'name' => Piwik::translate('PredefinedSegments_NewVisitors'),
                'definition' => 'visitorType==new',
            ],
            [
                'name' => Piwik::translate('PredefinedSegments_ReturningVisitors'),
                'definition' => 'visitorType==returning,visitorType==returningCustomer',
            ],
        ];
    }

}
