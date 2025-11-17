<?php

declare(strict_types=1);

namespace BlackCat\Governance\Portal;

/**
 * Auto-generated descriptor stub to anchor blackcat-governance-portal source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-governance-portal';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Governance UI.',
            'integrations' => 'Visual policy management interface built atop governance APIs.',
            'status' => 'bootstrap',
        ];
    }
}
