<?php

use App\Support\SiteCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\get;

uses(RefreshDatabase::class);

test('public home is available in default and prefixed locales', function () {
    get('/')
        ->assertOk()
        ->assertSee('"component":"public\\/Home"', false)
        ->assertSee('"locale":"pt_BR"', false);

    get('/es')
        ->assertOk()
        ->assertSee('"component":"public\\/Home"', false)
        ->assertSee('"locale":"es"', false);

    get('/en')
        ->assertOk()
        ->assertSee('"component":"public\\/Home"', false)
        ->assertSee('"locale":"en"', false);
});

it('shows the real number of delivered projects on home and about', function () {
    get('/')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('metrics.0', ['label' => 'Projetos entregues', 'value' => '30+']));

    get('/sobre')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('company.metrics.0.value', '30+')
            ->where('company.story', fn (string $story) => str_contains($story, 'mais de 30 projetos')));
});

it('keeps portuguese accents in service and product copy', function () {
    $services = collect(SiteCatalog::services('pt_BR'))->keyBy('slug');

    expect($services['automacao-processos']['description'])->toStartWith('Aprovações automáticas')
        ->and($services['ia-analise-preditiva']['title'])->toBe('IA para Análise Preditiva');

    $agenda = collect(SiteCatalog::products('pt_BR'))->firstWhere('slug', 'agenda-clinic');

    expect($agenda['tagline'])->toContain('gestão de clínicas');
});

it('shows only real portfolio cases, keeping confidential clients anonymous', function () {
    get('/cases')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('cases', 4)
            ->where('cases.0.slug', 'zcops-seguranca-privada-eventos')
            ->where('cases.0.link', 'https://zcops.com.br')
            ->where('cases.1.slug', 'wbco-erp-fiscal-financeiro')
            ->where('cases.2.link', null)
            ->where('cases.3.link', null));

    $serialized = json_encode(SiteCatalog::cases('pt_BR'), JSON_UNESCAPED_UNICODE);

    expect($serialized)
        ->not->toContain('300%')
        ->not->toContain('ROI de 500%')
        ->not->toContain('MAPA')
        ->not->toContain('vacina');
});
