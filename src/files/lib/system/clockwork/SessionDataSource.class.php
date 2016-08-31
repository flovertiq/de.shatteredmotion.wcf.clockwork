<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\system\clockwork;

use Clockwork\DataSource\DataSource;
use Clockwork\Request\Request;
use wcf\system\WCF;

/**
 * Data source for the framework's own session system.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class SessionDataSource extends DataSource
{
    /**
     * {@inheritdoc}
     */
    public function resolve(Request $request)
    {
        $request->sessionData = $this->getSessionData();

        return $request;
    }

    private function getSessionData()
    {
        // bypass protected visibility of \wcf\system\SessionHandler::$variables
        $variablesProperty = new \ReflectionProperty(WCF::getSession(), 'variables');
        $variablesProperty->setAccessible(true);
        $variables = $variablesProperty->getValue(WCF::getSession());
        $variablesProperty->setAccessible(false);

        return $this->removePasswords($this->replaceUnserializable($variables));
    }
}
