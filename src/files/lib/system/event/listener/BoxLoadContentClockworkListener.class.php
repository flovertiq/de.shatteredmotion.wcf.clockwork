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

use wcf\system\box\AbstractBoxController;
use wcf\util\ClockworkUtil;

/**
 * Adds timeline entries to clockwork about loading of box contents.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class BoxLoadContentClockworkListener implements IParameterizedEventListener
{
    /**
     * {@inheritdoc}
     *
     * @param AbstractBoxController $eventObj
     *
     * @throws \RuntimeException
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        switch ($eventName) {
            case 'beforeLoadContent':
                $this->beforeLoadContent($eventObj);
                break;

            case 'afterLoadContent':
                $this->afterLoadContent($eventObj);
                break;

            default:
                throw new \RuntimeException(sprintf('Unknown event name %s.', $eventName));
        }
    }

    private function beforeLoadContent(AbstractBoxController $eventObj)
    {
        $reflection = new \ReflectionClass($eventObj);

        ClockworkUtil::startTimelineEvent($reflection->getName(), $reflection->getShortName(), null, [$eventObj->getBox()]);
    }

    private function afterLoadContent(AbstractBoxController $eventObj)
    {
        ClockworkUtil::endTimelineEvent(get_class($eventObj));
    }
}
