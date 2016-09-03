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

use wcf\util\ClockworkUtil;

/**
 * Proxy around a template compiler to add timeline entries for compilation of
 * a template.
 *
 * @author Florian Frantzen <shatteredmotion@icloud.com>
 */
final class ClockworkTemplateCompilerProxy extends TemplateCompiler
{
    private $templateCompiler;

    /**
     * @param TemplateCompiler $templateCompiler
     */
    public function __construct(TemplateCompiler $templateCompiler)
    {
        $this->templateCompiler = $templateCompiler;
    }

    /**
     * {@inheritdoc}
     */
    public function compile($templateName, $sourceContent, $compiledFilename, $metaData)
    {
        $identifier = 'compile-template-'.$templateName;
        ClockworkUtil::startTimelineEvent($identifier, 'Compile '.$templateName);

        $this->templateCompiler->compile($templateName, $sourceContent, $compiledFilename, $metaData);

        ClockworkUtil::endTimelineEvent($identifier);
    }

    /**
     * {@inheritdoc}
     */
    public function saveMetaData($templateName, $filename, $content)
    {
        return $this->templateCompiler->saveMetaData($templateName, $filename, $content);
    }

    /**
     * {@inheritdoc}
     */
    public function getCurrentTemplate()
    {
        return $this->templateCompiler->getCurrentTemplate();
    }

    /**
     * {@inheritdoc}
     */
    public function compileString($identifier, $sourceContent, array $metaData = [], $isolated = false)
    {
        return $this->templateCompiler->compileString($identifier, $sourceContent, $metaData, $isolated);
    }

    /**
     * {@inheritdoc}
     */
    public function parseTagArgs($tagArgs, $tag)
    {
        return $this->templateCompiler->parseTagArgs($tagArgs, $tag);
    }

    /**
     * {@inheritdoc}
     *
     * @throws \RuntimeException
     */
    public static function makeArgString($args)
    {
        throw new \RuntimeException(sprintf('You must not call %s::makeArgString() as it is only a proxy around an actual template compiler.', __CLASS__));
    }

    /**
     * {@inheritdoc}
     *
     * @throws \RuntimeException
     */
    public static function formatSyntaxError($errorMsg, $file = null, $line = null)
    {
        throw new \RuntimeException(sprintf('You must not call %s::formatSyntaxError() as it is only a proxy around an actual template compiler.', __CLASS__));
    }

    /**
     * {@inheritdoc}
     */
    public function pushTag($tag)
    {
        return $this->templateCompiler->pushTag($tag);
    }

    /**
     * {@inheritdoc}
     */
    public function popTag($tag)
    {
        return $this->templateCompiler->popTag($tag);
    }

    /**
     * {@inheritdoc}
     */
    public function compileVariableTag($tag, $replaceQuotes = true)
    {
        return $this->templateCompiler->compileVariableTag($tag, $replaceQuotes);
    }

    /**
     * {@inheritdoc}
     */
    public function getTemplate()
    {
        return $this->templateCompiler->getTemplate();
    }

    /**
     * {@inheritdoc}
     */
    public function getLeftDelimiter()
    {
        return $this->templateCompiler->getLeftDelimiter();
    }

    /**
     * {@inheritdoc}
     */
    public function getRightDelimiter()
    {
        return $this->templateCompiler->getRightDelimiter();
    }

    /**
     * {@inheritdoc}
     */
    public function getCurrentIdentifier()
    {
        return $this->templateCompiler->getCurrentIdentifier();
    }

    /**
     * {@inheritdoc}
     */
    public function getCurrentLineNo()
    {
        return $this->templateCompiler->getCurrentLineNo();
    }

    /**
     * {@inheritdoc}
     */
    public function applyPrefilters($templateName, $string)
    {
        return $this->templateCompiler->applyPrefilters($templateName, $string);
    }

    /**
     * {@inheritdoc}
     */
    public function replaceLiterals($string)
    {
        return $this->templateCompiler->replaceLiterals($string);
    }

    /**
     * {@inheritdoc}
     */
    public function reinsertLiterals($string)
    {
        return $this->templateCompiler->reinsertLiterals($string);
    }

    /**
     * {@inheritdoc}
     */
    public function removeComments($string)
    {
        return $this->templateCompiler->removeComments($string);
    }

    /**
     * {@inheritdoc}
     */
    public function replaceQuotes($string)
    {
        return $this->templateCompiler->replaceQuotes($string);
    }

    /**
     * {@inheritdoc}
     */
    public function reinsertQuotes($string)
    {
        return $this->templateCompiler->reinsertQuotes($string);
    }

    /**
     * {@inheritdoc}
     */
    public function replaceConstants($string)
    {
        return $this->templateCompiler->replaceConstants($string);
    }

    /**
     * {@inheritdoc}
     */
    public function reinsertConstants($string)
    {
        return $this->templateCompiler->reinsertConstants($string);
    }

    /**
     * {@inheritdoc}
     */
    public function replacePHPTags($string)
    {
        return $this->templateCompiler->replacePHPTags($string);
    }
}
