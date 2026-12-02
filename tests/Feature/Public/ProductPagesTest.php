<?php

use function Pest\Laravel\get;

it('shows the product index page', function () {
    get('/produtos')
        ->assertOk()
        ->assertSee('"component":"public\\/products\\/Index"', false);
});

it('shows the agenda-clinic product page', function () {
    get('/produtos/agenda-clinic')
        ->assertOk()
        ->assertSee('"component":"public\\/products\\/Show"', false)
        ->assertSee('agenda-clinic', false);
});

it('shows the ibox-delivery product page', function () {
    get('/produtos/ibox-delivery')
        ->assertOk()
        ->assertSee('"component":"public\\/products\\/Show"', false)
        ->assertSee('ibox-delivery', false);
});

it('exposes dedicated seo copy and up-to-date features for ibox-delivery', function () {
    get('/produtos/ibox-delivery')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('product.seoTitle', 'iBox Delivery: sistema de delivery próprio, mesas e comandas | WMST')
            ->where('product.seoDescription', fn (string $description) => str_contains($description, 'mesas e comandas'))
            ->where('product.features.0.title', 'Cardápio importado por IA')
            ->where('product.features.1.title', 'Controle de mesas e comandas')
            ->where('product.pricingNote', fn (string $note) => str_contains($note, 'white-label com a sua marca é opcional'))
        );
});

it('falls back to the default title when a product has no seo copy', function () {
    get('/produtos/conecta')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->missing('product.seoTitle'));
});

it('shows the conecta product page', function () {
    get('/produtos/conecta')
        ->assertOk()
        ->assertSee('"component":"public\\/products\\/Show"', false)
        ->assertSee('conecta', false);
});

it('returns 404 for unknown product slug', function () {
    get('/produtos/não-existe')->assertNotFound();
});

it('shows product pages in localized routes', function () {
    get('/es/produtos/agenda-clinic')
        ->assertOk()
        ->assertSee('"locale":"es"', false);

    get('/en/produtos/conecta')
        ->assertOk()
        ->assertSee('"locale":"en"', false);
});
