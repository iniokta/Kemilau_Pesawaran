<?php
/**
 * Text Preprocessor - Pipeline NLP Bahasa Indonesia
 */
require_once __DIR__ . '/StopwordList.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Sastrawi\Stemmer\StemmerFactory;

class TextPreprocessor {
    private $stemmer;
    private $stopwords;

    public function __construct() {
        $factory = new StemmerFactory();
        $this->stemmer = $factory->createStemmer();
        $this->stopwords = StopwordList::getStopwords();
    }

    /**
     * Jalankan seluruh pipeline preprocessing
     */
    public function process(string $text): array {
        $text = $this->caseFolding($text);
        $text = $this->removePunctuation($text);
        $tokens = $this->tokenize($text);
        $tokens = $this->removeStopwords($tokens);
        $stemmed = $this->stem($tokens);
        return [
            'original' => $text,
            'tokens' => $tokens,
            'stemmed' => $stemmed
        ];
    }

    public function caseFolding(string $text): string {
        return mb_strtolower(trim($text), 'UTF-8');
    }

    public function removePunctuation(string $text): string {
        return preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
    }

    public function tokenize(string $text): array {
        $tokens = preg_split('/\s+/', trim($text));
        return array_filter($tokens, fn($t) => strlen($t) > 0);
    }

    public function removeStopwords(array $tokens): array {
        return array_values(array_filter($tokens, fn($t) => !in_array($t, $this->stopwords)));
    }

    public function stem(array $tokens): array {
        return array_map(fn($t) => $this->stemmer->stem($t), $tokens);
    }
}
