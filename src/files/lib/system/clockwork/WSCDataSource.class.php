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
}
