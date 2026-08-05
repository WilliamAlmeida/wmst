<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SiteCatalog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class LegalController extends Controller
{
    public function privacy(Request $request, ?string $locale = null): InertiaResponse
    {
        $activeLocale = $this->resolveLocale($locale);

        app()->setLocale($activeLocale);

        return Inertia::render('public/PoliticaDePrivacidade', [
            'locale' => $activeLocale,
            'document' => SiteCatalog::privacyPolicy($activeLocale),
            'contact' => SiteCatalog::company($activeLocale)['contact'],
            ...$this->urls('/politica-de-privacidade', $activeLocale),
        ]);
    }

    public function terms(Request $request, ?string $locale = null): InertiaResponse
    {
        $activeLocale = $this->resolveLocale($locale);

        app()->setLocale($activeLocale);

        return Inertia::render('public/TermosDeUso', [
            'locale' => $activeLocale,
            'document' => SiteCatalog::termsOfUse($activeLocale),
            'contact' => SiteCatalog::company($activeLocale)['contact'],
            ...$this->urls('/termos-de-uso', $activeLocale),
        ]);
    }

    /**
     * @return array{canonicalUrl: string, alternateUrls: array<string, string>}
     */
    private function urls(string $path, string $activeLocale): array
    {
        return [
            'canonicalUrl' => $activeLocale === 'pt_BR' ? url($path) : url('/'.$activeLocale.$path),
            'alternateUrls' => [
                'pt_BR' => url($path),
                'es' => url('/es'.$path),
                'en' => url('/en'.$path),
            ],
        ];
    }

    private function resolveLocale(?string $locale): string
    {
        if (in_array($locale, ['es', 'en'], true)) {
            return $locale;
        }

        return 'pt_BR';
    }
}
