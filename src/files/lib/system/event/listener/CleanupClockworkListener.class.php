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

use wcf\util\DirectoryUtil;

/**
 * Hourly cleanup of outdated clockwork files.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class CleanupClockworkListener implements IParameterizedEventListener
{
    const MAX_AGE = 3600;

    /**
     * {@inheritdoc}
     *
     * @throws \wcf\system\exception\SystemException
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        $directory = DirectoryUtil::getInstance(WCF_DIR.'/cache/clockwork', false);
        $threshold = TIME_NOW - static::MAX_AGE;

        $directory->executeCallback(function ($filename, \SplFileInfo $file) use ($threshold) {
            if ($file->getMTime() < $threshold) {
                unlink($filename);
            }
        });
    }
}
