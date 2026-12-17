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

        if (count($words) < 2 || $words[0] === '') {
            return [
                'bigram' => []
            ];
        }

        // Ekstraksi Bigram: 2 kata berurutan
        for ($i = 0; $i < count($words) - 1; $i++) {
            $bigram[] = $words[$i] . ' ' . $words[$i + 1];
        }

        return [
            'bigram' => $bigram,
        ];
    }
}
