<?php

namespace App\Services;

use App\Models\Translation;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TranslationExportService
{
    public function streamLatest(): StreamedResponse
    {
        $lastUpdatedAt = (string) Translation::query()->max('updated_at');

        $response = response()->stream(function (): void {
            $this->streamJsonPayload();
        }, 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);

        if ($lastUpdatedAt !== '') {
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s', strtotime($lastUpdatedAt)).' GMT');
        }

        return $response;
    }

    private function streamJsonPayload(): void
    {
        echo '{';
        $currentLocale = null;
        $firstLocale = true;
        $firstKey = true;

        foreach (
            Translation::query()
                ->select(['locale', 'key', 'value'])
                ->orderBy('locale')
                ->orderBy('key')
                ->cursor() as $translation
        ) {
            if ($currentLocale !== $translation->locale) {
                if ($currentLocale !== null) {
                    echo '}';
                }

                if (! $firstLocale) {
                    echo ',';
                }

                $currentLocale = $translation->locale;
                $firstLocale = false;
                $firstKey = true;

                echo json_encode((string) $currentLocale, JSON_THROW_ON_ERROR).':{';
            }

            if (! $firstKey) {
                echo ',';
            }

            $firstKey = false;

            echo json_encode($translation->key, JSON_THROW_ON_ERROR);
            echo ':';
            echo json_encode($translation->value, JSON_THROW_ON_ERROR);
        }

        if ($currentLocale !== null) {
            echo '}';
        }

        echo '}';
    }
}
