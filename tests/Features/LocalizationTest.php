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
        $this->assertArrayHasKey('show_flags', $config);
        $this->assertFalse($config['show_flags']);
        $this->assertArrayHasKey('flags_path', $config);
        $this->assertNull($config['flags_path']);
        $this->assertArrayHasKey('selected_icon', $config);
        $this->assertNull($config['selected_icon']);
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

    public function test_config_locales_can_define_optional_country_and_flag(): void
    {
        $config = require __DIR__ . '/../../config/localization.php';

        $this->assertArrayHasKey('country', $config['locales']['en']);
        $this->assertArrayHasKey('flag', $config['locales']['en']);
    }
}
