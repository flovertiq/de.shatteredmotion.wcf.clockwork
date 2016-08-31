<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\action;

use Clockwork\Request\Request;
use wcf\system\clockwork\Clockwork;
use wcf\system\exception\IllegalLinkException;

/**
 * Handles requests to clockwork data.
 *
 * This route returns json-formatted data according to clockwork's
 * specification: https://github.com/itsgoingd/clockwork/wiki/Development-notes
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class ClockworkAction extends AbstractAjaxAction
{
    /**
     * {@inheritdoc}
     */
    public $neededModules = ['ENABLE_DEBUG_MODE'];

    /**
     * Identifier of the clockwork entry.
     *
     * @var string
     */
    public $id;

    /**
     * {@inheritdoc}
     *
     * @throws \wcf\system\exception\SystemException
     */
    public function readParameters()
    {
        parent::readParameters();

        // Do not collect data about someone requesting collected data, that
        // would be silly ;)
        Clockwork::getInstance()->collectData(false);

        if (array_key_exists('clockworkId', $_GET)) {
            $this->id = $_GET['clockworkId'];
        }
    }

    /**
     * {@inheritdoc}
     *
     * @throws \wcf\system\exception\IllegalLinkException
     * @throws \wcf\system\exception\SystemException
     */
    public function execute()
    {
        parent::execute();

        /** @var \Clockwork\Storage\StorageInterface $storage */
        $storage = Clockwork::getInstance()->getClockwork()->getStorage();
        $data = $storage->retrieve($this->id);
        if (!$data instanceof Request) {
            throw new IllegalLinkException();
        }

        $this->sendJsonResponse($data->toArray());
    }
}
