<?php

/**
 * Legacy class aliases for installs that still reference the old
 * `swishdigital\templateselector\*` namespaces in project config.
 *
 * Registered lazily so Composer/Artisan autoload dump does not load Craft
 * classes before the CMS is bootstrapped (Craft 6 / yii2-adapter).
 */

spl_autoload_register(static function(string $class): void {
    static $map = [
        'swishdigital\\templateselector\\TemplateSelector' => 'helloswish\\templateselector\\TemplateSelector',
        'swishdigital\\templateselector\\fields\\TemplateSelectorField' => 'helloswish\\templateselector\\fields\\TemplateSelectorField',
        'swishdigital\\templateselector\\services\\TemplateSelectorService' => 'helloswish\\templateselector\\services\\TemplateSelectorService',
        'swishdigital\\templateselector\\variables\\TemplateSelectorVariable' => 'helloswish\\templateselector\\variables\\TemplateSelectorVariable',
    ];

    if (!isset($map[$class]) || class_exists($class, false)) {
        return;
    }

    $target = $map[$class];

    if (!class_exists($target, true)) {
        return;
    }

    class_alias($target, $class);
}, true, true);
