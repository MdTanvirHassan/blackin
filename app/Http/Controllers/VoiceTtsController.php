<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VoiceTtsController extends Controller
{
    public function speak(Request $request)
    {
        $text = trim((string) $request->query('text', ''));
        $lang = strtolower((string) $request->query('lang', 'bn'));

        if ($text === '' || mb_strlen($text, 'UTF-8') > 450) {
            return response('', 400);
        }

        $tl = str_starts_with($lang, 'en') ? 'en' : 'bn';
        $cacheDir = storage_path('framework/cache/voice_tts');
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }

        $cacheKey = md5($tl . '|' . $text);
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $cacheKey . '.mp3';

        if (is_file($cacheFile) && filesize($cacheFile) > 512) {
            return response(file_get_contents($cacheFile), 200, [
                'Content-Type' => 'audio/mpeg',
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        $chunks = $this->splitTextIntoChunks($text, 165);
        $audioBinary = '';

        foreach ($chunks as $chunk) {
            $mp3 = $this->fetchTtsChunk($chunk, $tl);
            if ($mp3 === null) {
                return response('', 502);
            }
            $audioBinary .= $mp3;
        }

        if (strlen($audioBinary) < 512) {
            return response('', 502);
        }

        @file_put_contents($cacheFile, $audioBinary);

        return response($audioBinary, 200, [
            'Content-Type' => 'audio/mpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function splitTextIntoChunks(string $text, int $maxLen): array
    {
        $text = preg_replace('/\s+/u', ' ', $text);
        $sentences = preg_split('/(?<=[।.!?])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            if ($sentence === '') {
                continue;
            }

            if (mb_strlen($sentence, 'UTF-8') > $maxLen) {
                if ($current !== '') {
                    $chunks[] = $current;
                    $current = '';
                }
                $words = preg_split('/\s+/u', $sentence, -1, PREG_SPLIT_NO_EMPTY);
                $buf = '';
                foreach ($words as $w) {
                    $candidate = $buf === '' ? $w : ($buf . ' ' . $w);
                    if (mb_strlen($candidate, 'UTF-8') > $maxLen && $buf !== '') {
                        $chunks[] = $buf;
                        $buf = $w;
                    } else {
                        $buf = $candidate;
                    }
                }
                if ($buf !== '') {
                    $chunks[] = $buf;
                }
                continue;
            }

            $candidate = $current === '' ? $sentence : ($current . ' ' . $sentence);
            if (mb_strlen($candidate, 'UTF-8') > $maxLen && $current !== '') {
                $chunks[] = $current;
                $current = $sentence;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $chunks[] = $current;
        }

        return $chunks ?: [$text];
    }

    private function fetchTtsChunk(string $chunk, string $tl): ?string
    {
        $url = 'https://translate.googleapis.com/translate_tts?ie=UTF-8&tl=' . rawurlencode($tl) . '&client=tw-ob&q=' . rawurlencode($chunk);

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            ]);
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($code === 200 && is_string($body) && strlen($body) > 256) {
                return $body;
            }
            return null;
        }

        $ctx = stream_context_create([
            'http' => [
                'timeout' => 8,
                'header' => "User-Agent: Mozilla/5.0\r\n",
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        return (is_string($body) && strlen($body) > 256) ? $body : null;
    }
}
