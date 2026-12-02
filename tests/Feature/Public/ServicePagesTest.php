<?php

use App\Support\SiteCatalog;

use function Pest\Laravel\get;

dataset('new services', [
    'criacao-de-sites-e-landing-pages',
    'loja-virtual-ecommerce',
    'implantacao-chatwoot',
    'disparos-whatsapp',
    'automacao-n8n',
    'mentoria-automacao-e-tecnologia',
]);

it('renders the new service pages with seo copy and faq', function (string $slug) {
    get('/solucoes/'.$slug)
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('public/services/Show')
            ->where('service.slug', $slug)
            ->where('service.seoTitle', fn (string $title) => str_ends_with($title, '| WMST') && mb_strlen($title) <= 65)
            ->where('service.seoDescription', fn (string $description) => mb_strlen($description) <= 160)
            ->has('service.faq.0', fn ($faq) => $faq->hasAll(['question', 'answer']))
            ->has('related', 3));
})->with('new services');

it('serves the new service pages in other locales without portuguese-only seo copy', function (string $slug) {
    get('/es/solucoes/'.$slug)
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('locale', 'es')
            ->where('service.seoTitle', null)
            ->where('service.faq', []));
})->with('new services');

it('groups every service and lists the groups on the solutions page', function () {
    $services = SiteCatalog::services('pt_BR');

    expect($services)->toHaveCount(12)
        ->and(collect($services)->pluck('group')->unique()->diff(SiteCatalog::SERVICE_GROUPS))->toBeEmpty();

    get('/solucoes')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('public/services/Index')
            ->where('groups', SiteCatalog::SERVICE_GROUPS)
            ->has('services', 12));
});

it('suggests related services from the same group first', function () {
    get('/solucoes/implantacao-chatwoot')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('related.0.group', 'service')
            ->where('related.1.group', 'service')
            ->where('related.2.group', 'service'));
});

it('does not promise unverified numbers in service highlights', function () {
    $serialized = json_encode(SiteCatalog::services('pt_BR'), JSON_UNESCAPED_UNICODE);

    expect($serialized)
        ->not->toContain('300%')
        ->not->toContain('500%')
        ->not->toContain('85%')
        ->not->toContain('Zero downtime')
        ->not->toContain('100% adequação');
});

it('shows featured catalog services and real cases on the home page', function () {
    get('/')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('services', 6)
            ->where('services.0.slug', 'criacao-de-sites-e-landing-pages')
            ->has('cases', 3)
            ->where('cases.0.slug', 'zcops-seguranca-privada-eventos'));
});

it('lists the new service pages in the sitemap', function (string $slug) {
    expect(get('/sitemap.xml')->getContent())->toContain('/solucoes/'.$slug);
})->with('new services');
