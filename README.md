# Template Selector plugin for Craft CMS

A fieldtype that allows you to select a template from a dropdown.

## Requirements

- Craft CMS 4.0.0, 5.0.0, or 6.0.0 or later
- PHP 8.0.2 or later

Craft 6 projects require [`craftcms/yii2-adapter`](https://craftcms.com/docs/6.x/extend/adapter.html) (already included on upgraded Craft 5 → 6 sites; on a fresh Craft 6 install, add it first with Composer):

```bash
composer require craftcms/yii2-adapter
```

## Installation

To install the plugin, select and install the plugin from the Craft Plugin Store, or follow these instructions:

1. Open your terminal and go to your Craft project:

        cd /path/to/project

2. Then tell Composer to load the plugin:

        composer require helloswish/craft-template-selector

3. In the Control Panel, go to Settings → Plugins and click the “Install” button for Template Selector.

If you’re upgrading from `swishdigital/template-selector`, update from the Craft Control Panel (or `php craft update template-selector`), or swap the package with Composer. Composer `replace` and class aliases keep existing project config field types working.

```bash
composer remove swishdigital/template-selector --no-update
composer require helloswish/craft-template-selector
```

## Configuring Template Selector

Create a Template Selector field. Optionally limit the dropdown to a templates subfolder (relative path or ENV variable), and optionally show friendlier labels with extensions removed and names spaced for readability.

![Field settings](resources/img/field-settings-1.png)

![Friendly labels](resources/img/field-settings-2.png)

![Field input](resources/img/field-1.png)

![Friendly field input](resources/img/field-2.png)

## Using Template Selector

Output the chosen template name:

```twig
{{ entry.fieldHandle }}
```

Include/Embed the chosen template:

```twig
{% include entry.fieldHandle %}
```

Or with a fixed folder prefix:

```twig
{% include 'myFolder/anotherFolder/' ~ entry.fieldHandle %}
```

Output the subfolder name:

```twig
{{ craft.templateSelector.subfolder('fieldHandle') }}
```

Include/Embed more dynamically:

```twig
{% include craft.templateSelector.subfolder('fieldHandle') ~ '/' ~ entry.fieldHandle %}
```

## More Info

Brought to you by [Swish Digital](https://helloswish.com)

This is an updated and enhanced version of the [Template Select](https://github.com/sjelfull/craft3-templateselect) plugin by [Superbig](https://superbig.co)
