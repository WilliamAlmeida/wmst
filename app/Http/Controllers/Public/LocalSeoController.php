<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SiteCatalog;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

/**
 * Landing pages de SEO local (só pt_BR): pegam buscas como
 * "desenvolvimento de sistemas em Lorena" e "software house Vale do Paraíba".
 */
class LocalSeoController extends Controller
{
    public const LORENA_PATH = '/desenvolvimento-de-sistemas-lorena-vale-do-paraiba';

    public function lorena(): InertiaResponse
    {
        app()->setLocale('pt_BR');

        return Inertia::render('public/local/Lorena', [
            'locale' => 'pt_BR',
            'products' => collect(SiteCatalog::products('pt_BR'))
                ->map(fn (array $product): array => [
                    'slug' => $product['slug'],
                    'name' => $product['name'],
                    'badge' => $product['badge'],
                    'tagline' => $product['tagline'],
                ])
                ->values()
                ->all(),
            'services' => collect(SiteCatalog::services('pt_BR'))
                ->map(fn (array $service): array => [
                    'slug' => $service['slug'],
                    'title' => $service['title'],
                    'description' => $service['description'],
                ])
                ->values()
                ->all(),
            'whatsappUrl' => 'https://wa.me/5512982184879?text='.rawurlencode('Olá! Sou de Lorena/Vale do Paraíba e quero conversar sobre um sistema para a minha empresa.'),
            'canonicalUrl' => url(self::LORENA_PATH),
        ]);
    }
}
