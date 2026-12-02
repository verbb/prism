# Configuration

You can customise Prism’s settings using a PHP configuration file. This is optional: each setting has a default, so you only need to include the values you want to change.

To override a setting, create `prism.php` in your Craft project’s `/config` directory and return an array of setting names and values. For example, the following will show line numbers in the editor:

```php
<?php

return [
    'editorLineNumbers' => true,
];
```

All other settings keep their defaults. Add any further settings you want to change to the same array. The options below explain the available settings and their defaults. You can also manage many of these settings in the control panel under **Settings → Prism**.

## Configuration Options

::: reference
### `editorTheme`

**Type:** `string` · **Default:** `''`

Choose an editor theme.
:::


::: reference
### `editorLanguage`

**Type:** `string` · **Default:** `''`

Choose a default syntax to highlight text with.
:::


::: reference
### `editorHeight`

**Type:** `string` · **Default:** `'4'`

Set the default number of rows the editor will be displayed at.
:::


::: reference
### `editorTabWidth`

**Type:** `string` · **Default:** `'4'`

Set the tab width. This uses the experimental CSS property `tab-size`.
:::


::: reference
### `editorLineNumbers`

**Type:** `bool` · **Default:** `false`

Choose whether line numbers are displayed or not.
:::


::: reference
### `customThemesDir`

**Type:** `string` · **Default:** `''`

The path to a directory of custom theme CSS files. The **Theme** setting only lists the bundled themes, so a custom theme in this directory can't currently be selected for a field.
:::

## Available Themes and Languages

Every Prism field offers the same choices, which are the eight themes and 176 languages bundled with PrismJS. Each field uses one theme and highlights one language, set in its field settings.
