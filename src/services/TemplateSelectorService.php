<?php

namespace helloswish\templateselector\services;

use Craft;
use craft\base\Component;
use craft\helpers\App;
use craft\helpers\FileHelper;
use helloswish\templateselector\fields\TemplateSelectorField;
use InvalidArgumentException;

/**
 * Template Selector service
 *
 * Provides template discovery and field setting helpers used by the field type
 * and Twig variable.
 *
 * @author Swish Digital
 * @since 1.0.0
 */
class TemplateSelectorService extends Component
{
    // Public Methods
    // =========================================================================

    /**
     * Returns the resolved subfolder path configured on a Template Selector field.
     *
     * @param string|null $fieldHandle the field handle
     * @return string|null the parsed subfolder path, or null when unavailable
     */
    public function getSubfolder(?string $fieldHandle = null): ?string
    {
        if (!$fieldHandle) {
            return null;
        }

        $field = Craft::$app->getFields()->getFieldByHandle($fieldHandle);

        if (!$field instanceof TemplateSelectorField) {
            return null;
        }

        $subfolder = App::parseEnv($field->limitToSubfolder);

        return $subfolder !== '' ? $subfolder : null;
    }

    /**
     * Returns a sorted map of template paths to option labels for a field.
     *
     * Keys are relative template paths (including extension). Values are the
     * labels shown in the field dropdown.
     *
     * @param TemplateSelectorField $field the field instance
     * @return array<string, string>
     * @throws InvalidArgumentException if the configured templates folder does not exist
     */
    public function getTemplateOptions(TemplateSelectorField $field): array
    {
        $templatesPath = $this->_templatesPath($field);

        if (!file_exists($templatesPath)) {
            throw new InvalidArgumentException(
                Craft::t(
                    'craft-template-selector',
                    'Template Selector folder doesn’t exist: {path}',
                    ['path' => $templatesPath]
                )
            );
        }

        $templates = FileHelper::findFiles($templatesPath, [
            'only' => [
                '*.twig',
                '*.html',
            ],
            'caseSensitive' => false,
        ]);

        $options = [];

        foreach ($templates as $path) {
            $path = FileHelper::normalizePath($path);
            $relativePath = ltrim(str_replace($templatesPath, '', $path), DIRECTORY_SEPARATOR);
            $options[$relativePath] = $field->friendlyOptionValues
                ? $this->_friendlyLabel($relativePath)
                : $relativePath;
        }

        asort($options, SORT_NATURAL | SORT_FLAG_CASE);

        return $options;
    }

    // Private Methods
    // =========================================================================

    /**
     * Returns the absolute templates directory for a field, including any subfolder limit.
     *
     * @param TemplateSelectorField $field the field instance
     * @return string
     */
    private function _templatesPath(TemplateSelectorField $field): string
    {
        $templatesPath = Craft::$app->getPath()->getSiteTemplatesPath();
        $subfolder = App::parseEnv($field->limitToSubfolder);

        if ($subfolder !== '') {
            $templatesPath .= DIRECTORY_SEPARATOR .
                trim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $subfolder), DIRECTORY_SEPARATOR);
        }

        return FileHelper::normalizePath($templatesPath);
    }

    /**
     * Converts a relative template path into a friendlier dropdown label.
     *
     * @param string $relativePath the relative template path
     * @return string
     */
    private function _friendlyLabel(string $relativePath): string
    {
        $label = preg_replace('/\.(twig|html)$/i', '', $relativePath) ?? $relativePath;
        $label = str_replace('_', '', $label);
        $label = preg_replace('/(?<!\ )[A-Z]/', ' $0', $label) ?? $label;

        return ucfirst(trim($label));
    }
}
