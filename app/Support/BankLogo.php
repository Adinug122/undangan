<?php

namespace App\Support;

class BankLogo
{
    /**
     * Map of normalized bank names (and common aliases) to bundled logo files.
     *
     * @var array<string, string>
     */
    private const LOGOS = [
        'bca' => 'bca',
        'bank bca' => 'bca',
        'bank central asia' => 'bca',
        'bni' => 'bni',
        'bank bni' => 'bni',
        'bank negara indonesia' => 'bni',
        'bni syariah' => 'bni',
        'bri' => 'bri',
        'bank bri' => 'bri',
        'bank rakyat indonesia' => 'bri',
        'bri syariah' => 'bri',
        'mandiri' => 'mandiri',
        'bank mandiri' => 'mandiri',
        'mandiri syariah' => 'mandiri',
        'bsi' => 'bsi',
        'bank bsi' => 'bsi',
        'bank syariah indonesia' => 'bsi',
        'btn' => 'btn',
        'bank btn' => 'btn',
        'bank tabungan negara' => 'btn',
        'btn syariah' => 'btn',
        'cimb' => 'cimb',
        'cimb niaga' => 'cimb',
        'bank cimb' => 'cimb',
        'bank cimb niaga' => 'cimb',
        'permata' => 'permata',
        'bank permata' => 'permata',
        'permata bank' => 'permata',
        'danamon' => 'danamon',
        'bank danamon' => 'danamon',
        'bjb' => 'bjb',
        'bank bjb' => 'bjb',
        'bank jabar banten' => 'bjb',
        'mega' => 'mega',
        'bank mega' => 'mega',
        'ocbc' => 'ocbc',
        'ocbc nisp' => 'ocbc',
        'bank ocbc' => 'ocbc',
        'bank ocbc nisp' => 'ocbc',
        'panin' => 'panin',
        'panin bank' => 'panin',
        'bank panin' => 'panin',
        'maybank' => 'maybank',
        'bank maybank' => 'maybank',
        'jago' => 'jago',
        'bank jago' => 'jago',
        'sinarmas' => 'sinarmas',
        'bank sinarmas' => 'sinarmas',
        'muamalat' => 'muamalat',
        'bank muamalat' => 'muamalat',
        'seabank' => 'seabank',
        'sea bank' => 'seabank',
        'blu' => 'blu',
        'blu bca' => 'blu',
        'bank blu' => 'blu',
    ];

    /**
     * Resolve the public URL of the logo for the given bank name.
     */
    public static function url(?string $bank): string
    {
        return asset('img/banks/'.self::slug($bank).'.svg');
    }

    /**
     * Resolve the bundled logo file slug for the given bank name.
     */
    public static function slug(?string $bank): string
    {
        $normalized = self::normalize($bank);

        if ($normalized === null) {
            return 'generic';
        }

        return self::LOGOS[$normalized] ?? 'generic';
    }

    private static function normalize(?string $bank): ?string
    {
        if ($bank === null) {
            return null;
        }

        $normalized = strtolower(trim($bank));
        $normalized = (string) preg_replace('/[^a-z0-9]+/', ' ', $normalized);
        $normalized = trim((string) preg_replace('/\s+/', ' ', $normalized));

        return $normalized === '' ? null : $normalized;
    }
}
