<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\system\event\listener;

use wcf\util\ClockworkUtil;

/**
 * Event listener to add info logs to clockwork about executed cronjobs.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class CronjobExecutedClockworkListener implements IParameterizedEventListener
{
    /**
     * {@inheritdoc}
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        ClockworkUtil::info(sprintf('Executing cronjob %s', get_class($eventObj)));
    }
}
