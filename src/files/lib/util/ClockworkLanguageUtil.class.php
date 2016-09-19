<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\util;

/**
 * Util to add warnings about missing language variables.
 *
 * To use this feature, one has to perform manual changes to source files of
 * the framework, as described in the cockbook entry about this feature.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
final class ClockworkLanguageUtil
{
    /**
     * Add a warning to clockwork if the given language does not know about a
     * language variable with the given name.
     *
     * @param string $item
     * @param bool   $optional
     * @param bool   $ignoreOptional
     */
    public static function handle($item, $optional, $ignoreOptional = false)
    {
        if (substr_count($item, '.') < 2 || !preg_match('~^([a-zA-Z0-9-_]+\.)+[a-zA-Z0-9-_]+$~', $item)) {
            // Requested item is not a valid language variable. The framework
            // sometimes just sends the user input through the language system,
            // e.g. for optional multilingual box titles.
            return;
        }

        if ($optional) {
            if ($ignoreOptional) {
                return;
            }

            ClockworkUtil::notice(sprintf('Optional language variable "%s" does not exist. This might be an error or intentional.', $item));
        } else {
            ClockworkUtil::warning(sprintf('Missing language variable "%s".', $item));
        }
    }

    private function __construct()
    {
    }
}
