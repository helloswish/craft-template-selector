<?php

namespace helloswish\templateselector\fields;

use Craft;
use craft\base\ElementInterface;
use craft\base\Field;
use craft\base\PreviewableFieldInterface;
use craft\base\SortableFieldInterface;
use helloswish\templateselector\TemplateSelector;
use yii\db\Schema;

/**
 * Template Selector field type
 *
 * Lets authors pick a site template from a dropdown. Optionally limits the list
 * to a templates subfolder and can display friendlier option labels.
 *
 * @author Swish Digital
 * @since 1.0.0
 */
class TemplateSelectorField extends Field implements PreviewableFieldInterface, SortableFieldInterface
{
    // Public Properties
    // =========================================================================

    /**
     * @var string Optional path of the subfolder, relative to the Craft templates folder.
     * Environment variables and aliases are supported.
     */
    public string $limitToSubfolder = '';

    /**
     * @var bool Whether option labels should be shown in a friendlier format.
     */
    public bool $friendlyOptionValues = false;

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    public static function displayName(): string
    {
        return Craft::t('craft-template-selector', 'Template Selector');
    }

    /**
     * Returns the field type’s icon (Craft 5+).
     *
     * @return string
     */
    public static function icon(): string
    {
        return 'file-code';
    }

    /**
     * Returns the PHP type for generated element type hints (Craft 5+).
     *
     * @return string
     */
    public static function phpType(): string
    {
        return 'string|null';
    }

    /**
     * Returns the PHPDoc type for generated element behaviors (Craft 4).
     *
     * @return string
     */
    public static function valueType(): string
    {
        return 'string|null';
    }

    /**
     * Returns the database column type (Craft 5+).
     *
     * @return string
     */
    public static function dbType(): string
    {
        return Schema::TYPE_STRING;
    }

    /**
     * Returns the content column type (Craft 4).
     *
     * @return string
     */
    public function getContentColumnType(): string
    {
        return Schema::TYPE_STRING;
    }

    /**
     * @inheritdoc
     */
    public function __construct($config = [])
    {
        if (array_key_exists('friendlyOptionValues', $config)) {
            $config['friendlyOptionValues'] = (bool)$config['friendlyOptionValues'];
        }

        if (($config['limitToSubfolder'] ?? null) === null) {
            unset($config['limitToSubfolder']);
        }

        parent::__construct($config);
    }

    /**
     * @inheritdoc
     */
    public function getSettingsHtml(): ?string
    {
        return Craft::$app->getView()->renderTemplate(
            'craft-template-selector/_components/fields/TemplateSelectorField_settings',
            [
                'field' => $this,
            ]
        );
    }

    /**
     * @inheritdoc
     */
    public function getInputHtml(mixed $value, ?ElementInterface $element = null): string
    {
        $templates = TemplateSelector::getInstance()->templateSelector->getTemplateOptions($this);

        $options = [
            '' => Craft::t('craft-template-selector', 'No template selected'),
        ] + $templates;

        $id = Craft::$app->getView()->formatInputId($this->handle);

        return Craft::$app->getView()->renderTemplate(
            'craft-template-selector/_components/fields/TemplateSelectorField_input',
            [
                'name' => $this->handle,
                'value' => $value,
                'field' => $this,
                'id' => $id,
                'namespacedId' => Craft::$app->getView()->namespaceInputId($id),
                'templates' => $options,
            ]
        );
    }

    /**
     * @inheritdoc
     */
    public function normalizeValue(mixed $value, ?ElementInterface $element = null): mixed
    {
        if ($value === '' || $value === null) {
            return null;
        }

        return (string)$value;
    }

    /**
     * Returns the HTML for element indexes (Craft 5+).
     *
     * @param mixed $value the field value
     * @param ElementInterface $element the element
     * @return string
     */
    public function getPreviewHtml(mixed $value, ElementInterface $element): string
    {
        return $this->_previewHtml($value);
    }

    /**
     * Returns the HTML for Table View (Craft 4).
     *
     * @param mixed $value the field value
     * @param ElementInterface $element the element
     * @return string
     */
    public function getTableAttributeHtml(mixed $value, ElementInterface $element): string
    {
        return $this->_previewHtml($value);
    }

    // Protected Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    protected function defineRules(): array
    {
        $rules = parent::defineRules();
        $rules[] = [['limitToSubfolder'], 'string'];
        $rules[] = [['friendlyOptionValues'], 'boolean'];

        return $rules;
    }

    // Private Methods
    // =========================================================================

    /**
     * Returns plain-text preview HTML for index/table views.
     *
     * @param mixed $value the field value
     * @return string
     */
    private function _previewHtml(mixed $value): string
    {
        return $value ? Craft::$app->getFormatter()->asText($value) : '';
    }
}
