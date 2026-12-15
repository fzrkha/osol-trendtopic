<?php

namespace App\Services;

class NgramsService
{
    /**
     * Create a new class instance.
     */
    public function extract($text)
    {
        $words = preg_split('/\s+/u', trim($text));

        $bigram = [];
        $trigram = [];

        if (count($words) < 2 || $words[0] === '') {
            return [
                'bigram' => [],
                'trigram' => []
            ];
        }

        // Ekstraksi Bigram: 2 kata berurutan
        for ($i = 0; $i < count($words) - 1; $i++) {
            $bigram[] = $words[$i] . ' ' . $words[$i + 1];
        }

        // Ekstraksi Trigram: 3 kata berurutan
        for ($i = 0; $i < count($words) - 2; $i++) {
            $trigram[] = $words[$i] . ' ' . $words[$i + 1] . ' ' . $words[$i + 2];
        }

        return [
            'bigram' => $bigram,
            'trigram' => $trigram
        ];
    }
}
