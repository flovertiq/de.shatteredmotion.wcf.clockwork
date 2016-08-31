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
use wcf\system\template\ClockworkTemplateEngineProxy;
use wcf\system\WCF;

/**
 * Notifies clockwork about the complete initialization of wsc.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class FrameworkInitializedClockworkListener implements IParameterizedEventListener
{
    /**
     * {@inheritdoc}
     *
     * @throws \wcf\system\exception\SystemException
     */
    public function execute($eventObj, $className, $eventName, array &$parameters)
    {
        $this->registerTemplateEngineProxy();

        Clockwork::getInstance()->getWSCDataSource()->getTimeline()->endEvent('initialisation');
    }

    private function registerTemplateEngineProxy()
    {
        $engineWrapper = ClockworkTemplateEngineProxy::getInstance();
        $engineWrapper->setWrappedTemplateEngine(WCF::getTPL());

        // bypass protected visibility of \wcf\system\WCF::$tplObj
        $tplObjProperty = new \ReflectionProperty(WCF::class, 'tplObj');
        $tplObjProperty->setAccessible(true);
        $tplObjProperty->setValue($engineWrapper);
        $tplObjProperty->setAccessible(false);
    }
}
