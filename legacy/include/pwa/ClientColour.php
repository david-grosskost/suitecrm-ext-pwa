<?php

declare(strict_types=1);

namespace SuiteCrmExt\Pwa;

/**
 * The colour of the client's header, when the custom-theme extension is
 * installed and its colours have been saved: the manifest and the offline page
 * take it. In every other case, the colour of SuiteCRM (Manifest::THEME_COLOR).
 *
 * Nothing of the other extension is loaded: only its line of the config table
 * is read, and only a six-digit colour code is believed.
 */
final class ClientColour
{
    public function __construct(private readonly \DBManager $db) {}

    public static function forSuiteCrm(): self
    {
        return new self(\DBManagerFactory::getInstance());
    }

    /**
     * The colours stay in the database once the theme is uninstalled: the
     * history of the Module Loader tells whether it is still there.
     */
    public function header(): string
    {
        $result = $this->db->query(
            "SELECT value FROM config WHERE category = 'custom_theme' AND name = 'header_from'"
            . " AND EXISTS (SELECT 1 FROM upgrade_history WHERE id_name = 'custom-theme' AND status = 'installed')",
        );
        $row = $this->db->fetchByAssoc($result, false);

        return self::checked(is_array($row) ? $row['value'] ?? null : null);
    }

    /** The colour, or SuiteCRM's when it is not a six-digit code. */
    public static function checked(mixed $colour): string
    {
        return is_string($colour) && preg_match('/\A#[0-9a-f]{6}\z/i', $colour) === 1
            ? strtolower($colour)
            : Manifest::THEME_COLOR;
    }

    /** White or black, whichever reads best on the colour (WCAG 2 contrast). */
    public static function textOn(string $colour): string
    {
        $luminance = 0.0;
        foreach ([[1, 0.2126], [3, 0.7152], [5, 0.0722]] as [$start, $weight]) {
            $channel = hexdec(substr(self::checked($colour), $start, 2)) / 255;
            $luminance += $weight * ($channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4);
        }

        return 1.05 / ($luminance + 0.05) >= 4.5 ? '#fff' : '#000';
    }
}
