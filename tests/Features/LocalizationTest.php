<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;

class LocalizationTest extends TestCase
{
    public function test_config_contains_supported_locales(): void
    {
        $config = require __DIR__ . '/../../config/localization.php';

        $this->assertArrayHasKey('en', $config['locales']);
        $this->assertArrayHasKey('es', $config['locales']);
        $this->assertArrayHasKey('default', $config);
    }

    public function test_config_locales_have_required_display_data(): void
    {
        $config = require __DIR__ . '/../../config/localization.php';

        foreach ($config['locales'] as $code => $locale) {
            $this->assertNotSame('', $code);
            $this->assertArrayHasKey('name', $locale);
            $this->assertArrayHasKey('native', $locale);
            $this->assertContains($locale['dir'] ?? 'ltr', ['ltr', 'rtl']);
        }
    }
}
