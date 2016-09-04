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

use wcf\system\clockwork\Clockwork;
use wcf\system\database\ClockworkDatabaseProxy;
use wcf\system\WCF;

/**
 * Initializes the clockwork system.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class StartClockworkListener implements IParameterizedEventListener
{
    /**
     * @var Clockwork
     */
    private $clockwork;

    /**
     * {@inheritdoc}
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        $this->initializeClockwork();
        $this->registerDatabaseProxy();
    }

    private function initializeClockwork()
    {
        // Create the clockwork instance so everything is initialized at this
        // point.
        $this->clockwork = Clockwork::getInstance();

        // Notice: This will set clockwork headers even when the collection of
        // data is disabled afterwards. There is no reliable and universal way
        // to send the headers later since it is somewhat common to just exit
        // in e.g. controllers without giving back control to the framework in
        // any way. Therefore, there is no reliable way to execute code just
        // before sending a response to the client.
        // This leads to a few obsolete requests to the clockwork endpoint to
        // fetch the collected data about a request, which the clockwork client
        // systems silently ignore.
        $this->clockwork->sendHeaders();
    }

    private function registerDatabaseProxy()
    {
        $databaseProxy = new ClockworkDatabaseProxy(WCF::getDB(), $this->clockwork->getDatabaseDataSource());

        // bypass protected visibility of \wcf\system\WCF::$dbObj
        $dbObjProperty = new \ReflectionProperty(WCF::class, 'dbObj');
        $dbObjProperty->setAccessible(true);
        $dbObjProperty->setValue($databaseProxy);
        $dbObjProperty->setAccessible(false);
    }
}
