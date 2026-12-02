<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Support\SiteCatalog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class HomeController extends Controller
{
    public function index(Request $request, ?string $locale = null): InertiaResponse
    {
        $activeLocale = $this->resolveLocale($locale);

        app()->setLocale($activeLocale);

        $whatsappBase = 'https://wa.me/5512982184879?text=';

        return Inertia::render('public/Home', [
            'locale' => $activeLocale,
            'alternateUrls' => [
                'pt_BR' => url('/'),
                'es' => url('/es'),
                'en' => url('/en'),
            ],
            'blogUrls' => [
                'pt_BR' => url('/blog'),
                'es' => url('/es/blog'),
                'en' => url('/en/blog'),
            ],
            'activeAgents' => AiAgent::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'description']),
            'metrics' => [
                ['label' => 'Projetos entregues', 'value' => '30+'],
                ['label' => 'Satisfação de clientes', 'value' => '98%'],
                ['label' => 'Disponibilidade média', 'value' => '99.9%'],
                ['label' => 'Suporte especializado', 'value' => '24/7'],
            ],
            'services' => $this->featuredServices($activeLocale),
            'cases' => array_map(
                fn (array $case): array => array_intersect_key($case, array_flip(['slug', 'icon', 'metric', 'segment', 'title'])),
                array_slice(SiteCatalog::cases($activeLocale), 0, 3),
            ),
            'whatsappBase' => $whatsappBase,
            'whatsappUrl' => $whatsappBase.rawurlencode('Olá, gostaria de falar com a WMST!'),
        ]);
    }

    /**
     * Soluções em destaque na home, na ordem de exibição.
     *
     * @return array<int, array<string, mixed>>
     */
    private function featuredServices(string $locale): array
    {
        $featured = ['criacao-de-sites-e-landing-pages', 'loja-virtual-ecommerce', 'automacao-whatsapp', 'implantacao-chatwoot', 'automacao-n8n', 'sistemas-sob-medida'];

        $services = collect(SiteCatalog::services($locale))->keyBy('slug');

        return collect($featured)
            ->map(fn (string $slug): array => $services[$slug])
            ->map(fn (array $service): array => array_intersect_key($service, array_flip(['slug', 'icon', 'title', 'highlight', 'description', 'badge'])))
            ->values()
            ->all();
    }

    private function resolveLocale(?string $locale): string
    {
        if (in_array($locale, ['es', 'en'], true)) {
            return $locale;
        }

        return 'pt_BR';
    }
}
