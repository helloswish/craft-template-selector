<?php

namespace helloswish\templateselector;

use Craft;
use craft\base\Plugin;
use craft\events\RegisterComponentTypesEvent;
use craft\services\Fields;
use craft\web\twig\variables\CraftVariable;
use helloswish\templateselector\fields\TemplateSelectorField;
use helloswish\templateselector\services\TemplateSelectorService;
use helloswish\templateselector\variables\TemplateSelectorVariable;
use yii\base\Event;

/**
 * Template Selector plugin
 *
 * @method static TemplateSelector getInstance()
 * @property-read TemplateSelectorService $templateSelector
 *
 * @author Swish Digital
 * @since 1.0.0
 */
class TemplateSelector extends Plugin
{
    // Public Properties
    // =========================================================================

    /**
     * @inheritdoc
     */
    public string $schemaVersion = '6.0.0';

    /**
     * @inheritdoc
     */
    public bool $hasCpSettings = false;

    /**
     * @inheritdoc
     */
    public bool $hasCpSection = false;

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    public static function config(): array
    {
        return [
            'components' => [
                'templateSelector' => TemplateSelectorService::class,
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();

        Craft::$app->onInit(function() {
            $this->_registerFieldTypes();
            $this->_registerVariables();
        });
    }

    // Private Methods
    // =========================================================================

    /**
     * Registers the Template Selector field type.
     */
    private function _registerFieldTypes(): void
    {
        Event::on(
            Fields::class,
            Fields::EVENT_REGISTER_FIELD_TYPES,
            function(RegisterComponentTypesEvent $event) {
                $event->types[] = TemplateSelectorField::class;
            }
        );
    }

    /**
     * Registers the `craft.templateSelector` Twig variable.
     */
    private function _registerVariables(): void
    {
        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            function(Event $event) {
                /** @var CraftVariable $variable */
                $variable = $event->sender;
                $variable->set('templateSelector', TemplateSelectorVariable::class);
            }
        );
    }
}
