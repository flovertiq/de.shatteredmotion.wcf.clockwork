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
use Clockwork\Helpers\StackFrame;
use Clockwork\Helpers\StackTrace;
use Clockwork\Request\Request;
use wcf\data\DatabaseObject;
use wcf\data\DatabaseObjectEditor;
use wcf\data\DatabaseObjectList;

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
     * @param mixed[] $parameters
     * @param float   $duration
     */
    public function logQuery($query, array $parameters, $duration)
    {
        $this->databaseQueries[] = [
            'query' => $this->createRunnableQuery($query, $parameters),
            'duration' => $duration,
            'model' => $this->guessModelName()
        ];
    }

    private function createRunnableQuery($query, array $parameters)
    {
        /** @see https://github.com/doctrine/DoctrineBundle/blob/c9e8f7a47f32bb6a48fa235ab55327fec633e234/Twig/DoctrineExtension.php#L286 */
        $i = 0;
        if (!array_key_exists(0, $parameters) && array_key_exists(1, $parameters)) {
            $i = 1;
        }

        $result = preg_replace_callback('/\?|((?<!:):[a-z0-9_]+)/i', function ($matches) use ($parameters, &$i) {
            $key = substr($matches[0], 1);
            if (!array_key_exists($i, $parameters) && (false === $key || !array_key_exists($key, $parameters))) {
                return $matches[0];
            }

            $value = array_key_exists($i, $parameters) ? $parameters[$i] : $parameters[$key];
            $i++;

            return self::escapeParameter($value);
        }, $query);

        return $result;
    }

    private static function escapeParameter($parameter)
    {
        /** @see https://github.com/doctrine/DoctrineBundle/blob/c9e8f7a47f32bb6a48fa235ab55327fec633e234/Twig/DoctrineExtension.php#L245 */
        switch (true) {
            case is_string($parameter):
                return "'".addslashes($parameter)."'";

            case null === $parameter:
                return 'NULL';

            case is_bool($parameter):
                return ($parameter ? '1' : '0');

            default:
                return $parameter;
        }
    }

    private function guessModelName()
    {
        // We try to guess the model name by searching the stacktrace for the
        // first database object. This is not reliable to find the correct
        // name, but rather the last model involved in retrieving the data from
        // the database.
        $stackTrace = new StackTrace();
        $first = $stackTrace->first(function(StackFrame $frame) {
            return ($frame->object instanceof DatabaseObject || $frame->object instanceof DatabaseObjectList);
        });

        if ($first) {
            if ($first->object instanceof DatabaseObjectList) {
                return $first->object->objectClassName;
            }

            if ($first->object instanceof DatabaseObjectEditor) {
                return call_user_func([get_class($first->object), 'getBaseClass']);
            }

            return get_class($first->object);
        }

        return '';
    }
}
