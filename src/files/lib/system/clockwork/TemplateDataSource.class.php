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

/**
 * Data source for the framework's template engine.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class TemplateDataSource extends DataSource
{
    private $views;

    /**
     * Initialize the template data source.
     */
    public function __construct()
    {
        $this->views = new Timeline();
    }

    /**
     * {@inheritdoc}
     */
    public function resolve(Request $request)
    {
        $request->viewsData = array_merge($request->viewsData, $this->views->finalize($request->time));

        return $request;
    }

    /**
     * Add a new view event to clockwork.
     *
     * @param string $name
     * @param array  $data
     */
    public function addViewEvent($name, array $data = [])
    {
        $time = microtime(true);

        $this->views->addEvent('view '.$name, 'Rendering a view.', $time, $time, [
            'name' => $name,
            'data' => $this->replaceUnserializable($data),
        ]);
    }
}
