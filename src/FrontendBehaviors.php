<?php

/**
 * @brief piwik, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Olivier Meunier, Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */
declare(strict_types=1);

namespace Dotclear\Plugin\piwik;

use Dotclear\Helper\Network\Http;

class FrontendBehaviors
{
    public static function publicFooterContent(): string
    {
        $settings = My::settings();

        $piwik_service_uri = $settings->getStr('piwik_service_uri', false);
        $piwik_site        = $settings->getInt('piwik_site') ?? -1;
        $piwik_ips         = $settings->getStr('piwik_ips', false);
        $piwik_fancy       = $settings->getBool('piwik_fancy', false);

        if ($piwik_service_uri === '' || $piwik_site === 0) {
            return '';
        }

        $ips = preg_split('/(\s*[;,]\s*|\s+)/', trim($piwik_ips), -1, PREG_SPLIT_NO_EMPTY);
        if ($ips    !== false
            && $ips !== []
            && in_array(Http::realIP(), $ips, true)
        ) {
            return '';
        }

        $action = is_string($action = $_SERVER['URL_REQUEST_PART']) ? $action : '';
        if ($piwik_fancy) {
            $action = $action === '' ? 'home' : str_replace('/', ' : ', $action);
        }

        # Check for 404 response
        $h = headers_list();
        foreach ($h as $v) {
            if ((bool) preg_match('/^status: 404/i', $v)) {
                $action = '404 Not Found/' . $action;
            }
        }

        echo Piwik::getScriptCode($piwik_service_uri, $piwik_site, $action);

        return '';
    }
}
