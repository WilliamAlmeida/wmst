<?php

use App\Enums\BlogPostStatus;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\get;

uses(RefreshDatabase::class);

it('serves llms.txt with services, cases and only published posts', function () {
    BlogPost::factory()->published()->create(['locale' => 'pt_BR', 'slug' => 'post-publicado', 'title' => 'Post publicado sobre n8n']);
    BlogPost::factory()->create([
        'locale' => 'pt_BR',
        'slug' => 'rascunho',
        'title' => 'Rascunho secreto',
        'status' => BlogPostStatus::Draft,
        'published_at' => null,
    ]);

    $response = get('/llms.txt');

    $response->assertOk()->assertHeader('Content-Type', 'text/plain; charset=utf-8');

    expect($response->getContent())
        ->toStartWith('# WMST — WM Soluções Tecnológicas')
        ->toContain('/solucoes/implantacao-chatwoot')
        ->toContain('/produtos/ibox-delivery')
        ->toContain('ZCOPS')
        ->toContain('[Post publicado sobre n8n]('.url('/blog/post-publicado').')')
        ->not->toContain('Rascunho secreto')
        ->not->toContain('MAPA')
        ->not->toContain('vacina');
});

it('extracts the faq section of a post for the FAQPage schema', function () {
    $content = <<<'MD'
    > **Resposta rápida:** o Chatwoot reúne os canais de atendimento.

    ## O que é

    Texto introdutório.

    ## Perguntas frequentes

    ### O Chatwoot é gratuito?

    A versão de **código aberto** não cobra licença por atendente.

    ### Funciona com WhatsApp?

    Sim, pela API oficial.

    ## Fale com a gente

    Chamada final.
    MD;

    BlogPost::factory()->published()->create(['locale' => 'pt_BR', 'slug' => 'com-faq', 'content' => $content]);

    get('/blog/com-faq')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('post.faq', 2)
            ->where('post.faq.0', [
                'question' => 'O Chatwoot é gratuito?',
                'answer' => 'A versão de código aberto não cobra licença por atendente.',
            ])
            ->where('post.faq.1.question', 'Funciona com WhatsApp?'));
});

it('returns no faq when the post has no faq section', function () {
    BlogPost::factory()->published()->create(['locale' => 'pt_BR', 'slug' => 'sem-faq', 'content' => "## Introdução\n\nTexto."]);

    get('/blog/sem-faq')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('post.faq', []));
});

it('exposes the author job title and bio on the post page', function () {
    $author = User::factory()->create(['name' => 'William', 'job_title' => 'Fundador da WMST', 'bio' => 'Desenvolvedor há mais de 15 anos.']);

    BlogPost::factory()->published()->create(['locale' => 'pt_BR', 'slug' => 'com-autor', 'author_id' => $author->id]);

    get('/blog/com-autor')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('post.author.name', 'William')
            ->where('post.author.job_title', 'Fundador da WMST')
            ->where('post.author.bio', 'Desenvolvedor há mais de 15 anos.')
            ->missing('post.author.email'));
});

it('never renders JSON-LD inside the Inertia Head, where SSR leaves the script empty', function () {
    $offenders = collect(File::allFiles(resource_path('js')))
        ->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'vue')
        ->filter(fn (SplFileInfo $file): bool => (bool) preg_match('/application\/ld\+json"[^>]*v-html/', File::get($file->getPathname())))
        ->map(fn (SplFileInfo $file): string => $file->getFilename())
        ->values()
        ->all();

    expect($offenders)->toBe([]);
});
