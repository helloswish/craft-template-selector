# Template Selector plugin for Craft CMS

A fieldtype that allows you to select a template from a dropdown.

## Requirements

- Craft CMS 4.0.0, 5.0.0, or 6.0.0 or later
- PHP 8.0.2 or later

Craft 6 installs need [`craftcms/yii2-adapter`](https://craftcms.com/docs/6.x/extend/adapter.html). The Craft Plugin Store installs it automatically when needed; Composer installs can add it with:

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

## Migrating from `swishdigital/template-selector`

```bash
composer require helloswish/craft-template-selector
composer remove swishdigital/template-selector
```

The package replaces `swishdigital/template-selector`, and class aliases keep existing project config field types working. New installs use the `helloswish\templateselector\*` namespaces.

## Migrating from Template Select plugin by Superbig

1. Remove the Template Select plugin without changing any attributes of your fields.

2. Uninstall the Template Select plugin.

3. Install Template Selector. All of your fields will continue to work and data from the previous fieldtype will remain intact.

## Configuring Template Selector

Create a new field and choose field type Template Selector.

In the field settings, you can limit the list of available templates to a subfolder of the Craft templates folder. The path is relative, i.e. _subfolder/anotherfolder_. This may also be set to an ENV variable.

![Screenshot](resources/img/field-settings-1.png)

![Screenshot](resources/img/field-1.png)

In the field settings, you can choose to make the template names more user friendly. In the field, file extensions will be removed, and the file names properly capitalized and spaced for readability.

![Screenshot](resources/img/field-settings-2.png)

![Screenshot](resources/img/field-2.png)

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
