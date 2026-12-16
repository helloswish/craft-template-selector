<?php

namespace helloswish\templateselector\variables;

use helloswish\templateselector\TemplateSelector;

/**
 * Template Selector Twig variable
 *
 * Accessible as `craft.templateSelector` in Twig templates.
 *
 * @author Swish Digital
 * @since 1.0.0
 */
class TemplateSelectorVariable
{
    // Public Methods
    // =========================================================================

    /**
     * Returns the configured subfolder path for a Template Selector field.
     *
     * ```twig
     * {{ craft.templateSelector.subfolder('fieldHandle') }}
     * ```
     *
     * @param string|null $fieldHandle the field handle
     * @return string the parsed subfolder path, or an empty string when unavailable
     */
    public function subfolder(?string $fieldHandle = null): string
    {
        if (!$fieldHandle) {
            return '';
        }

        return TemplateSelector::getInstance()->templateSelector->getSubfolder($fieldHandle) ?? '';
    }
}
