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
use Clockwork\Request\Timeline;
use wcf\system\request\RequestHandler;

/**
 * Data source for woltlab suite core.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 *
 * @todo   routes
 * @todo   response time
 * @todo   response status?
 * @todo   emails
 * @todo   notice about job pushed on the background queue?
 * @todo   don't collect data in cli?
 * @todo   clockwork timeline entry?
 * @todo   http requests
 */
class WSCDataSource extends DataSource
{
    private $timeline;

    /**
     * Initialize the wsc data source.
     */
    public function __construct()
    {
        $this->timeline = new Timeline();
    }

    /**
     * {@inheritdoc}
     */
    public function resolve(Request $request)
    {
        /** @noinspection ExceptionsAnnotatingAndHandlingInspection */
        $request->controller = RequestHandler::getInstance()->getActiveRequest()->getClassName();
        $request->timelineData = array_merge($request->timelineData, $this->timeline->finalize($request->time));

        return $request;
    }

    /**
     * Start various events.
     */
    public function listen()
    {
        $this->timeline->startEvent('total', 'Total execution time.', 'start');
        $this->timeline->startEvent('initialisation', 'Application initialisation.', 'start');
    }

    /**
     * @return \Clockwork\Request\Timeline
     */
    public function getTimeline()
    {
        return $this->timeline;
    }

    /**
     * End the framework initialization timeline event.
     *
     * @throws \RuntimeException
     */
    public function frameworkInitialized()
    {
        static $finalized = false;
        if ($finalized) {
            throw new \RuntimeException('The framework initialisation event ended already.');
        }

        $this->timeline->endEvent('initialisation');
        $finalized = true;
    }
}
