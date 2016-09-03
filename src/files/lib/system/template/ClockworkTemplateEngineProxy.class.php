<?php

/*
 * This file is part of the "Clockwork for WoltLab Suite Core" package.
 *
 * (c) Florian Frantzen <shatteredmotion@icloud.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace wcf\system\template;

use wcf\system\clockwork\Clockwork;

/**
 * Wraps a template engine to intersect rendering calls to add a view event to
 * clockwork.
 *
 * You should never directly get the singleton instance of this template
 * engine. In fact, the clockwork template engine only is a singleton factory
 * since it is required by WSC. Ideally, we would only implement an interface
 * and save us a lot of trouble here.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
final class ClockworkTemplateEngineProxy extends TemplateEngine
{
    /**
     * @var TemplateEngine
     */
    private $templateEngine;

    /**
     * Set the template engine to wrap.
     *
     * Notice: This method changes the compiler object of the given template
     * engine to this template engine and injects a proxy compiler object into
     * the given template engine.
     *
     * @param \wcf\system\template\TemplateEngine $templateEngine
     */
    public function setWrappedTemplateEngine(TemplateEngine $templateEngine)
    {
        $this->templateEngine = $templateEngine;

        // Set the compiler to use the clockwork template engine.
        // Notice: This disables the lazy initialization of the compiler
        // object. However, we cannot set the clockwork template engine as
        // responsible engine for the compiler while preserving the lazy
        // initialization.
        $compiler = $templateEngine->getCompiler();
        $templateProperty = new \ReflectionProperty($compiler, 'template');
        $templateProperty->setAccessible(true);
        $templateProperty->setValue($compiler, $this);
        $templateProperty->setAccessible(false);

        // Proxy the compiler on the template engine to log compilation of
        // templates.
        $compilerObjProperty = new \ReflectionProperty($templateEngine, 'compilerObj');
        $compilerObjProperty->setAccessible(true);
        $compilerObjProperty->setValue($templateEngine, new ClockworkTemplateCompilerProxy($compiler));
        $compilerObjProperty->setAccessible(false);
    }

    /**
     * {@inheritdoc}
     */
    public function addApplication($abbreviation, $templatePath)
    {
        $this->templateEngine->addApplication($abbreviation, $templatePath);
    }

    /**
     * {@inheritdoc}
     */
    public function setLanguageID($languageID)
    {
        $this->templateEngine->setLanguageID($languageID);
    }

    /**
     * {@inheritdoc}
     */
    public function assign($variable, $value = '')
    {
        $this->templateEngine->assign($variable, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function append($variable, $value = '')
    {
        $this->templateEngine->append($variable, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function prepend($variable, $value = '')
    {
        $this->templateEngine->prepend($variable, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function assignByRef($variable, &$value)
    {
        $this->templateEngine->assignByRef($variable, $value);
    }

    /**
     * {@inheritdoc}
     */
    public function clearAssign(array $variables)
    {
        $this->templateEngine->clearAssign($variables);
    }

    /**
     * {@inheritdoc}
     */
    public function clearAllAssign()
    {
        $this->templateEngine->clearAllAssign();
    }

    /**
     * {@inheritdoc}
     */
    public function getSourceFilename($templateName, $application)
    {
        return $this->templateEngine->getSourceFilename($templateName, $application);
    }

    /**
     * {@inheritdoc}
     */
    public function getCompiledFilename($templateName, $application)
    {
        return $this->templateEngine->getCompiledFilename($templateName, $application);
    }

    /**
     * {@inheritdoc}
     */
    public function getMetaDataFilename($templateName)
    {
        return $this->templateEngine->getMetaDataFilename($templateName);
    }

    /**
     * {@inheritdoc}
     */
    public function getCompiler()
    {
        return $this->templateEngine->getCompiler();
    }

    /**
     * {@inheritdoc}
     */
    public function getSourceContent($sourceFilename)
    {
        return $this->templateEngine->getSourceContent($sourceFilename);
    }

    /**
     * {@inheritdoc}
     */
    public function getPluginClassName($type, $tag)
    {
        return $this->templateEngine->getPluginClassName($type, $tag);
    }

    /**
     * {@inheritdoc}
     */
    public function enableSandbox()
    {
        $this->templateEngine->enableSandbox();
    }

    /**
     * {@inheritdoc}
     */
    public function disableSandbox()
    {
        $this->templateEngine->disableSandbox();
    }

    /**
     * {@inheritdoc}
     */
    public function fetch($templateName, $application = 'wcf', array $variables = [], $sandbox = false)
    {
        $currentVariables = array_merge($this->templateEngine->v, $variables);

        $returnValue = $this->templateEngine->fetch($templateName, $application, $variables, $sandbox);

        $data = [
            'metaData' => $this->templateEngine->getMetaData($templateName, $this->templateEngine->getMetaDataFilename($templateName)),
            'variables' => $currentVariables,
        ];
        /** @noinspection ExceptionsAnnotatingAndHandlingInspection */
        Clockwork::getInstance()->getTemplateDataSource()->addViewEvent($application.'.'.$templateName, $data);

        return $returnValue;
    }

    /**
     * {@inheritdoc}
     */
    public function fetchString($compiledSource, array $variables = [], $sandbox = true)
    {
        return $this->templateEngine->fetchString($compiledSource, $variables, $sandbox);
    }

    /**
     * {@inheritdoc}
     *
     * @throws \BadMethodCallException
     */
    public static function deleteCompiledTemplates($compileDir = '')
    {
        throw new \BadMethodCallException();
    }

    /**
     * {@inheritdoc}
     */
    public function getPrefilters()
    {
        return $this->templateEngine->getPrefilters();
    }

    /**
     * {@inheritdoc}
     */
    public function getTemplateGroupID()
    {
        return $this->templateEngine->getTemplateGroupID();
    }

    /**
     * {@inheritdoc}
     */
    public function setTemplateGroupID($templateGroupID)
    {
        $this->templateEngine->setTemplateGroupID($templateGroupID);
    }

    /**
     * {@inheritdoc}
     */
    public function registerPrefilter(array $prefilters)
    {
        $this->templateEngine->registerPrefilter($prefilters);
    }

    /**
     * {@inheritdoc}
     */
    public function removePrefilter($name)
    {
        $this->templateEngine->removePrefilter($name);
    }

    /**
     * {@inheritdoc}
     */
    public function setCompileDir($compileDir)
    {
        $this->templateEngine->setCompileDir($compileDir);
    }

    /**
     * {@inheritdoc}
     */
    public function get($varname)
    {
        return $this->templateEngine->get($varname);
    }

    /**
     * {@inheritdoc}
     */
    public function getTemplateListenerCode($templateName, $eventName)
    {
        return $this->templateEngine->getTemplateListenerCode($templateName, $eventName);
    }

    /**
     * {@inheritdoc}
     */
    public function display($templateName, $application = 'wcf', $sendHeaders = true)
    {
        $currentVariables = $this->templateEngine->v;

        $this->templateEngine->display($templateName, $application, $sendHeaders);

        $data = [
            'metaData' => $this->templateEngine->getMetaData($templateName, $this->templateEngine->getMetaDataFilename($templateName)),
            'variables' => $currentVariables,
        ];
        /** @noinspection ExceptionsAnnotatingAndHandlingInspection */
        Clockwork::getInstance()->getTemplateDataSource()->addViewEvent($application.'.'.$templateName, $data);
    }

    /**
     * {@inheritdoc}
     */
    protected function init()
    {
        // Since we only wrap the actual template engine, we don't need any
        // initialization. In fact, the clockwork template engine only is a
        // singleton factory since it is required by WSC. Ideally, we only
        // would implement an interface and save us a lot of trouble here.
    }
}
