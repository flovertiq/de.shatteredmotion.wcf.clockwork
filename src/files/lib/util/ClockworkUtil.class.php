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

use Psr\Log\LogLevel;
use wcf\system\clockwork\Clockwork;

/**
 * Clockwork utility class to provide useful methods for third party
 * developers.
 *
 * All methods available in this class are available elsewhere in clockwork.
 * This class only provides shorter helper methods to archive the same.
 *
 * @method static void emergency(string $message, array $context = [])
 * @method static void alert(string $message, array $context = [])
 * @method static void critical(string $message, array $context = [])
 * @method static void error(string $message, array $context = [])
 * @method static void warning(string $message, array $context = [])
 * @method static void notice(string $message, array $context = [])
 * @method static void info(string $message, array $context = [])
 * @method static void debug(string $message, array $context = [])
 */
final class ClockworkUtil
{
    /**
     * Start a timeline event with the given name.
     *
     * @param string $name
     * @param string $description
     * @param float  $time
     * @param array  $data
     */
    public static function startTimelineEvent($name, $description, $time = null, array $data = [])
    {
        if (!ENABLE_DEBUG_MODE) {
            // Clockwork requires the debug mode to be enabled. So that third
            // party developers using the timeline feature do not have to check
            // for the debug mode every time, we silently ignore those calls
            // here.
            return;
        }

        /* @noinspection ExceptionsAnnotatingAndHandlingInspection */
        Clockwork::getInstance()->getWSCDataSource()->getTimeline()->startEvent($name, $description, $time, $data);
    }

    /**
     * End the timeline event with the given name.
     *
     * @param string $name
     */
    public static function endTimelineEvent($name)
    {
        if (!ENABLE_DEBUG_MODE) {
            // Clockwork requires the debug mode to be enabled. So that third
            // party developers using the timeline feature do not have to check
            // for the debug mode every time, we silently ignore those calls
            // here.
            return;
        }

        /* @noinspection ExceptionsAnnotatingAndHandlingInspection */
        Clockwork::getInstance()->getWSCDataSource()->getTimeline()->endEvent($name);
    }

    public static function __callStatic($name, $arguments)
    {
        static $logLevels = [
            LogLevel::EMERGENCY,
            LogLevel::ALERT,
            LogLevel::CRITICAL,
            LogLevel::ERROR,
            LogLevel::WARNING,
            LogLevel::NOTICE,
            LogLevel::INFO,
            LogLevel::DEBUG,
        ];

        if (in_array($name, $logLevels, true)) {
            if (!ENABLE_DEBUG_MODE) {
                // Clockwork requires the debug mode to be enabled. So that
                // third party developers using the log feature do not have to
                // check for the debug mode every time, we silently ignore
                // those calls here.
                return;
            }

            return call_user_func_array([Clockwork::getInstance()->getClockwork(), $name], $arguments);
        }

        trigger_error(sprintf('Call to undefined method %s::%s()', __CLASS__, $name), E_USER_ERROR);
    }

    private function __construct()
    {
    }
}
