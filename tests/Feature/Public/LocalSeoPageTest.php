<?php

use function Pest\Laravel\get;

it('renders the Lorena local SEO landing page', function () {
    get('/desenvolvimento-de-sistemas-lorena-vale-do-paraiba')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('public/local/Lorena')
            ->where('locale', 'pt_BR')
            ->where('canonicalUrl', url('/desenvolvimento-de-sistemas-lorena-vale-do-paraiba'))
            ->has('products', 3)
            ->has('services.0', fn ($service) => $service
                ->hasAll(['slug', 'title', 'description'])
                ->missing('highlight'))
            ->where('whatsappUrl', fn (string $url) => str_starts_with($url, 'https://wa.me/5512982184879?text='))
        );
});

it('lists the Lorena landing page in the sitemap', function () {
    get('/sitemap.xml')
        ->assertOk()
        ->assertSee(url('/desenvolvimento-de-sistemas-lorena-vale-do-paraiba'), false);
});
