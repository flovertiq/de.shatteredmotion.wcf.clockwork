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

/**
 * Data source for database queries made with the framework's database system.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class DatabaseDataSource extends DataSource
{
    private $databaseQueries = [];

    /**
     * {@inheritdoc}
     */
    public function resolve(Request $request)
    {
        $request->databaseQueries = array_merge($request->databaseQueries, $this->databaseQueries);

        return $request;
    }

    /**
     * Log a new query.
     *
     * @param string  $query
     * @param mixed[] $bindings
     * @param float   $duration
     */
    public function logQuery($query, $bindings, $duration)
    {
        $this->databaseQueries[] = [
            'query' => $query,
            'bindings' => $bindings,
            'duration' => $duration,
        ];
    }
}
