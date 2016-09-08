<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\system\database\statement;

use wcf\system\clockwork\DatabaseDataSource;

/**
 * Proxy for a prepared database statement to log queries.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class ClockworkPreparedStatementProxy extends PreparedStatement
{
    private $dataSource;
    private $preparedStatement;

    /**
     * Initializes the prepared statement proxy.
     *
     * @param PreparedStatement  $preparedStatement
     * @param DatabaseDataSource $dataSource
     */
    public function __construct(PreparedStatement $preparedStatement, DatabaseDataSource $dataSource)
    {
        $this->preparedStatement = $preparedStatement;
        $this->dataSource = $dataSource;
    }

    /**
     * {@inheritdoc}
     */
    public function __call($name, $arguments)
    {
        return call_user_func_array([$this->preparedStatement, $name], $arguments);
    }

    /**
     * {@inheritdoc}
     */
    public function execute(array $parameters = [])
    {
        $startTime = microtime(true);
        $result = $this->preparedStatement->execute($parameters);
        $endTime = microtime(true);
        $duration = $endTime - $startTime;

        $this->dataSource->logQuery($this->preparedStatement->getSQLQuery(), $parameters, $duration);

        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public function fetchArray($type = null)
    {
        return $this->preparedStatement->fetchArray($type);
    }

    /**
     * {@inheritdoc}
     */
    public function fetchSingleRow($type = null)
    {
        return $this->preparedStatement->fetchSingleRow($type);
    }

    /**
     * {@inheritdoc}
     */
    public function fetchSingleColumn($columnNumber = 0)
    {
        return $this->preparedStatement->fetchSingleColumn($columnNumber);
    }

    /**
     * {@inheritdoc}
     */
    public function fetchObject($className)
    {
        return $this->preparedStatement->fetchObject($className);
    }

    /**
     * {@inheritdoc}
     */
    public function fetchObjects($className, $keyProperty = null)
    {
        return $this->preparedStatement->fetchObjects($className, $keyProperty);
    }

    /**
     * {@inheritdoc}
     */
    public function fetchMap($keyColumn, $valueColumn, $uniqueKey = true)
    {
        return $this->preparedStatement->fetchMap($keyColumn, $valueColumn, $uniqueKey);
    }

    /**
     * {@inheritdoc}
     */
    public function getAffectedRows()
    {
        return $this->preparedStatement->getAffectedRows();
    }

    /**
     * {@inheritdoc}
     */
    public function getErrorNumber()
    {
        return $this->preparedStatement->getErrorNumber();
    }

    /**
     * {@inheritdoc}
     */
    public function getErrorDesc()
    {
        return $this->preparedStatement->getErrorDesc();
    }

    /**
     * {@inheritdoc}
     */
    public function getSQLQuery()
    {
        return $this->preparedStatement->getSQLQuery();
    }

    /**
     * {@inheritdoc}
     */
    public function getSQLParameters()
    {
        return $this->preparedStatement->getSQLParameters();
    }
}
