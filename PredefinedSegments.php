<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\PredefinedSegments;

use Piwik\Access;
use Piwik\Cache;
use Piwik\Date;
use Piwik\Plugin;
use Piwik\Plugins\SegmentEditor\Model as SegmentModel;
use Piwik\Plugins\UsersManager\API as UsersManagerApi;

class PredefinedSegments extends Plugin
{
    public function install(): void
    {
        $this->syncSegments();
    }

    public function activate(): void
    {
        $this->syncSegments();
    }

    private function syncSegments(): void
    {
        Access::doAsSuperUser(function (): void {
            $model = new SegmentModel();
            $superUserLogin = $this->getSuperUserLogin();
            $now = Date::factory('now')->toString('Y-m-d H:i:s');

            $segmentsByDefinition = [];
            foreach ($model->getAllSegmentsAndIgnoreVisibility() as $segment) {
                $segmentsByDefinition[(string) $segment['definition']] = $segment;
            }

            foreach ((new PresetProvider())->getDefaultPresets() as $preset) {
                $definition = $preset['definition'];
                $bind = [
                    'name' => $preset['name'],
                    'definition' => $definition,
                    'login' => $superUserLogin,
                    'enable_all_users' => 1,
                    'enable_only_idsite' => 0,
                    'auto_archive' => 0,
                    'deleted' => 0,
                    'ts_last_edit' => $now,
                ];

                if (isset($segmentsByDefinition[$definition])) {
                    $model->updateSegment((int) $segmentsByDefinition[$definition]['idsegment'], $bind);
                    continue;
                }

                $bind['ts_created'] = $now;
                $bind['starred'] = 0;
                $bind['starred_by'] = null;

                $model->createSegment($bind);
            }

            Cache::getEagerCache()->flushAll();
        });
    }

    private function getSuperUserLogin(): string
    {
        $superUsers = UsersManagerApi::getInstance()->getUsersHavingSuperUserAccess();

        if (empty($superUsers) || empty($superUsers[0]['login'])) {
            throw new \RuntimeException('Could not determine a super user login for predefined segments.');
        }

        return (string) $superUsers[0]['login'];
    }
}
