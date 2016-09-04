<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\system\database;

use wcf\system\clockwork\DatabaseDataSource;
use wcf\system\database\statement\ClockworkPreparedStatementProxy;

/**
 * Proxy for a database object to log queries and their bindings in clockwork.
 *
 * Even though the benchmark function of the framework does provide a list of
 * all queries made to the database, making this proxy approach unnecessary, it
 * does not expose the bindings for the queries. While clockwork does not
 * display those bindings in the database listing, it is planned to support
 * bindings in the future, making this implementation future prove in this
 * regard.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class ClockworkDatabaseProxy extends Database
{
    private $databaseObj;
    private $dataSource;

    /**
     * @param Database           $database
     * @param DatabaseDataSource $dataSource
     */
    public function __construct(Database $database, DatabaseDataSource $dataSource)
    {
        $this->databaseObj = $database;
        $this->dataSource = $dataSource;
    }

    /**
     * {@inheritdoc}
     */
    public function connect()
    {
        return $this->databaseObj->connect();
    }

    /**
     * {@inheritdoc}
     */
    public function getInsertID($table, $field)
    {
        return $this->databaseObj->getInsertID($table, $field);
    }

    /**
     * {@inheritdoc}
     */
    public function beginTransaction()
    {
        return $this->databaseObj->beginTransaction();
    }

    /**
     * {@inheritdoc}
     */
    public function commitTransaction()
    {
        return $this->databaseObj->commitTransaction();
    }

    /**
     * {@inheritdoc}
     */
    public function rollBackTransaction()
    {
        return $this->databaseObj->rollBackTransaction();
    }

    /**
     * {@inheritdoc}
     */
    public function prepareStatement($statement, $limit = 0, $offset = 0)
    {
        $preparedStatement = $this->databaseObj->prepareStatement($statement, $limit, $offset);

        return new ClockworkPreparedStatementProxy($preparedStatement, $this->dataSource);
    }

    /**
     * {@inheritdoc}
     */
    public function handleLimitParameter($query, $limit = 0, $offset = 0)
    {
        return $this->databaseObj->handleLimitParameter($query, $limit, $offset);
    }

    /**
     * {@inheritdoc}
     */
    public function getErrorNumber()
    {
        return $this->getErrorNumber();
    }

    /**
     * {@inheritdoc}
     */
    public function getErrorDesc()
    {
        return $this->databaseObj->getErrorDesc();
    }

    /**
     * {@inheritdoc}
     */
    public function getDBType()
    {
        return $this->databaseObj->getDBType();
    }

    /**
     * {@inheritdoc}
     */
    public function escapeString($string)
    {
        return $this->databaseObj->escapeString($string);
    }

    /**
     * {@inheritdoc}
     */
    public function getVersion()
    {
        return $this->databaseObj->getVersion();
    }

    /**
     * {@inheritdoc}
     */
    public function getDatabaseName()
    {
        return $this->databaseObj->getDatabaseName();
    }

    /**
     * {@inheritdoc}
     */
    public function getUser()
    {
        return $this->databaseObj->getUser();
    }

    /**
     * {@inheritdoc}
     */
    public function getQueryCount()
    {
        return $this->databaseObj->getQueryCount();
    }

    /**
     * {@inheritdoc}
     */
    public function incrementQueryCount()
    {
        $this->databaseObj->incrementQueryCount();
    }

    /**
     * {@inheritdoc}
     */
    public function getEditor()
    {
        if ($this->databaseObj->editor === null) {
            $editor = $this->databaseObj->getEditor();

            // Set this proxy as the database object used by the editor. This is
            // needed to log queries made by the database editor.
            $dbObjProperty = new \ReflectionProperty($editor, 'dbObj');
            $dbObjProperty->setAccessible(true);
            $dbObjProperty->setValue($editor, $this);
            $dbObjProperty->setAccessible(false);
        }

        return $this->databaseObj->getEditor();
    }

    /**
     * {@inheritdoc}
     *
     * @throws \RuntimeException
     */
    public static function isSupported()
    {
        throw new \RuntimeException(sprintf('You must not call %s::isSupported() as it is only a proxy around an actual database class.', __CLASS__));
    }
}
