<?php declare(strict_types=1);

namespace SpecialBlocks\Service;

use Shopware\Core\System\SystemConfig\SystemConfigService;

class ConfigService
{
    private SystemConfigService $systemConfigService;

    private const DEFAULTS = [
        'statusOpenBackgroundColor' => '#B8C5DD',
        'statusOpenTextColor' => '#2B3136',
        'statusOpenDotColor' => '#005B99',
        'statusClosedBackgroundColor' => '#f8d7da',
        'statusClosedTextColor' => '#721c24',
        'statusClosedDotColor' => '#dc3545',
    ];

    public function __construct(SystemConfigService $systemConfigService)
    {
        $this->systemConfigService = $systemConfigService;
    }

    public function getStatusColors(?string $salesChannelId = null): array
    {
        $colors = [];

        foreach (self::DEFAULTS as $key => $default) {
            $value = $this->systemConfigService->get('SpecialBlocks.config.' . $key, $salesChannelId);
            $colors[$key] = $this->sanitizeColor($value, $default);
        }

        return $colors;
    }

    /**
     * Lässt nur gültige Hex-Farbwerte durch (Schutz gegen CSS/HTML-Injection ins <style>-Tag
     * bei API-seitiger Config-Manipulation, die den nativen Farbwähler umgeht).
     */
    private function sanitizeColor(mixed $value, string $default): string
    {
        if (is_string($value) && preg_match('/^#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/', $value) === 1) {
            return $value;
        }

        return $default;
    }
}
