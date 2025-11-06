<?php

namespace App\Helpers;

use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslationHelper
{
    public static function translateToArabic($text)
    {
        if (empty($text))
            return ['en' => null, 'ar' => null];

        // Detect if input already contains Arabic characters
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            // Input is Arabic → store Arabic as is, English fallback same as Arabic
            return ['en' => $text, 'ar' => $text];
        }

        $tr = new GoogleTranslate();
        $tr->setSource('en');
        $tr->setTarget('ar');

        try {
            $translated = $tr->translate($text);
        } catch (\Exception $e) {
            $translated = $text; // fallback if translation fails
        }

        return [
            'en' => $text,
            'ar' => $translated,
        ];
    }

    /**
     * Convert English digits (0-9) to Arabic numerals.
     */
    public static function arabicNumber($number)
    {
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        return str_replace($western, $eastern, (string) $number);
    }

    /**
     * Convert text to Arabic slug (replace spaces with hyphens, keep Arabic letters)
     */
    public static function convertToSlugArabic($text)
    {
        // Remove unwanted characters except Arabic letters and numbers
        $slug = preg_replace('/[^\p{Arabic}0-9\s]/u', '', $text);
        // Replace spaces with hyphens
        $slug = preg_replace('/\s+/u', '-', $slug);
        return $slug;
    }

    public static function translateToFullArabic($text)
    {
        if (empty($text)) {
            return ['en' => null, 'ar' => null];
        }

        $tr = new GoogleTranslate();
        $tr->setSource('en')->setTarget('ar');

        try {
            $translated = $tr->translate($text);
        } catch (\Exception $e) {
            $translated = $text;
        }

        // Numbers ko Arabic numerals me convert
        $translated = self::arabicNumber($translated);

        return [
            'en' => $text,
            'ar' => $translated,
        ];
    }

    public static function translatePromoCode($text)
    {
        return self::translateToFullArabic($text);
    }
    
}