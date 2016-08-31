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

use Clockwork\DataSource\PhpDataSource;
use Clockwork\Storage\FileStorage;
use wcf\system\event\EventHandler;
use wcf\system\request\LinkHandler;
use wcf\system\SingletonFactory;
use Zend\Loader\StandardAutoloader;

/**
 * Wrapper around the clockwork instance since woltlab suite core does not
 * provide a service provider of any kind.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
class Clockwork extends SingletonFactory
{
    /**
     * @var bool
     */
    private $collectData = true;

    /**
     * @var \Clockwork\Clockwork
     */
    private $clockwork;

    /**
     * @var WSCDataSource
     */
    private $wscDataSource;

    /**
     * @var DatabaseDataSource
     */
    private $databaseDataSource;

    /**
     * @var TemplateDataSource
     */
    private $templateDataSource;

    /**
     * @var SessionDataSource
     */
    private $sessionDataSource;

    /**
     * Get the clockwork instance.
     *
     * @return \Clockwork\Clockwork
     */
    public function getClockwork()
    {
        return $this->clockwork;
    }

    /**
     * Get the wsc data source instance.
     *
     * @return \wcf\system\clockwork\WSCDataSource
     */
    public function getWSCDataSource()
    {
        return $this->wscDataSource;
    }

    /**
     * Get the database data source instance.
     *
     * @return \wcf\system\clockwork\DatabaseDataSource
     */
    public function getDatabaseDataSource()
    {
        return $this->databaseDataSource;
    }

    /**
     * Get the template data source instance.
     *
     * @return \wcf\system\clockwork\TemplateDataSource
     */
    public function getTemplateDataSource()
    {
        return $this->templateDataSource;
    }

    /**
     * @param bool $collectData
     */
    public function collectData($collectData = true)
    {
        $this->collectData = $collectData;
    }

    /**
     * Send headers related to clockwork.
     *
     * @internal
     */
    public function sendHeaders()
    {
        // Clockwork cannot handle a full url including protocol and host. We
        // have to skip those from the url returned by the link handler. This
        // requires the clockwork endpoint to be available under the current
        // domain, however. We sadly can't do anything about it.
        /** @noinspection ExceptionsAnnotatingAndHandlingInspection */
        $url = LinkHandler::getInstance()->getLink('Clockwork', ['clockworkId' => '', 'forceFrontend' => true]);
        $parsedUrl = parse_url($url);

        @header('X-Clockwork-Id: '.$this->clockwork->getRequest()->id);
        @header('X-Clockwork-Path: '.$parsedUrl['path'].'?'.$parsedUrl['query']);
        @header('X-Clockwork-Version: '.\Clockwork\Clockwork::VERSION);
    }

    protected function init()
    {
        if (!ENABLE_DEBUG_MODE) {
            // We do not silently ignore disabled debug mode as the package
            // should not be installed in a non-development environment.
            throw new \RuntimeException('Clockwork is only available in debug mode. You MUST NOT access clockwork otherwise.');
        }

        // The clockwork library uses the composer autoloader to load its
        // files. Since WSC provides its own, incompatible autoloader, we
        // use zend's autoloader shipped with wsc for its cli here.
        require_once WCF_DIR.'lib/system/api/zend/Loader/StandardAutoloader.php';
        $zendLoader = new StandardAutoloader();
        $zendLoader->registerNamespace('Clockwork', WCF_DIR.'lib/system/clockwork/library/itsgoingd/clockwork/Clockwork');
        $zendLoader->registerNamespace('Psr\\Log', WCF_DIR.'lib/system/clockwork/library/psr/log/Psr/Log');
        $zendLoader->register();

        // The file storage is a more practical solution then the database
        // storage, as the one shipped with clockwork requires a pdo instance
        // which is encapsulated in wsc's database layer and not easily
        // extractable.
        $fileStorage = new FileStorage(WCF_DIR.'cache/clockwork');

        $this->clockwork = new \Clockwork\Clockwork();
        $this->clockwork->addDataSource(new PhpDataSource());
        $this->clockwork->setStorage($fileStorage);

        $this->wscDataSource = new WSCDataSource();
        $this->clockwork->addDataSource($this->wscDataSource);
        $this->wscDataSource->listen();

        $this->databaseDataSource = new DatabaseDataSource();
        $this->clockwork->addDataSource($this->databaseDataSource);

        $this->templateDataSource = new TemplateDataSource();
        $this->clockwork->addDataSource($this->templateDataSource);

        $this->sessionDataSource = new SessionDataSource();
        $this->clockwork->addDataSource($this->sessionDataSource);

        // Event to allow third parties to register custom data sources. It is
        // strongly recommended to only register own data collectors in this
        // event.
        EventHandler::getInstance()->fireAction($this, 'customDataSources');

        // We need to save the collected data when the request is finished.
        // Since it is common in WSC to end the execution rather then always
        // giving back control to the framework, and a suitable event does not
        // exist anyway, we have to do that in a separate shutdown function.
        register_shutdown_function(function () {
            try {
                if ($this->collectData) {
                    $this->clockwork->resolveRequest();
                    $this->clockwork->storeRequest();
                }
            } catch (\Throwable $e) {
                // just ignore
            } catch (\Exception $e) {
                // just ignore
            }
        });
    }
}
