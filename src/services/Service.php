<?php
namespace verbb\prism\services;

use Craft;
use craft\base\Component;
use craft\helpers\Json;

use Exception;

class Service extends Component
{
    // Constants
    // =========================================================================

    public const CONFIG_FILENAME = 'prism';
    public const CRAFTCMS_CP_LANGUAGES = ['clike', 'markup', 'javascript', 'json'];


    // Properties
    // =========================================================================

    public static string $componentsDefinitionFile = '@verbb/prism/web/assets/field/dist/js/prism/components.json';

    protected mixed $prismDefinitions = null;


    // Public Methods
    // =========================================================================

    public function getDefinitions(string $type): array
    {
        $definitions = [];

        foreach ($this->getPrismDefinitions($type) as $key => $value) {
            if ($key !== 'meta') {
                $definitions[$key] = $value['title'] ?? $value;
            }
        }

        return $definitions;
    }

    public function getPrismDefinitions(string $key = '')
    {
        if (empty($this->prismDefinitions)) {
            try {
                $this->prismDefinitions = $this->loadPrismDefinitions();
            } catch (Exception $e) {
                return [];
            }
        }

        if (empty($key)) {
            return $this->prismDefinitions;
        }

        return $this->prismDefinitions[$key] ?? [];
    }

    public function parseCustomThemeDefinitions(array $definitions = []): array
    {
        // Auto set the title if only a handle is defined
        foreach ($definitions as $name => $title) {
            if ($title === '*') {
                unset($definitions[$name]);
            }

            if (is_numeric($name) && $title !== '*') {
                unset($definitions[$name]);
                $definitions[$title] = ucwords(implode(' ', explode('-', $title)));
            }
        }

        return $definitions;
    }

    public function getLanguageDefinitionRequirements(string $definition = ''): array
    {
        $languagesDefinitions = $this->getPrismDefinitions('languages');
        $requirements = $languagesDefinitions[$definition]['require'] ?? [];

        if (is_string($requirements)) {
            $requirements = explode(',', $requirements);
        }

        $files = [];

        // Language files extend the ones they require as soon as they load, so each requirement comes after its own
        foreach ($requirements as $requirement) {
            $files = array_merge($files, $this->getLanguageDefinitionRequirements($requirement), [$requirement]);
        }

        return array_values(array_unique($files));
    }


    // Protected Methods
    // =========================================================================

    protected function loadPrismDefinitions()
    {
        return Json::decode(file_get_contents(Craft::getAlias(self::$componentsDefinitionFile)));
    }
}
