<?php

namespace App\Services;

class PreprocessingService
{
    /**
     * Create a new class instance.
     */
    public function process($text)
    {
        // Case folding
        $text = mb_strtolower($text);

        // Menghapus URL
        $text = preg_replace('/https?:\/\/\S+|www\.\S+/iu', ' ', $text);

        // Menghapus username
        $text = preg_replace('/@\w+/u', ' ', $text);

        // Menghapus simbol hashtag, tetapi mempertahankan katanya
        $text = preg_replace('/#(?=\w)/u', '', $text);

        // Menghapus tanda baca dan emoji
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);

        // Merapikan spasi
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }
}
