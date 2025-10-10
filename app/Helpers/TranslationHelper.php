<?php

namespace App\Helpers;

use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslationHelper
{
    public static function translateToArabic($text)
    {
        if (empty($text)) return ['en' => null, 'ar' => null];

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
}