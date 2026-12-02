<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Support\SiteCatalog;
use Illuminate\Http\Response;

/**
 * Serve o /llms.txt: um resumo em Markdown da empresa, dos serviços, produtos,
 * cases e artigos, para assistentes de IA entenderem e citarem a WMST.
 */
class LlmsTxtController extends Controller
{
    public function __invoke(): Response
    {
        $contact = SiteCatalog::company()['contact'];

        $lines = [
            '# WMST — WM Soluções Tecnológicas',
            '',
            '> Software house brasileira de Lorena/SP (Vale do Paraíba) que desenvolve sistemas web sob medida, ERPs, automações com IA para WhatsApp e Instagram, sites, lojas virtuais e integrações para pequenas e médias empresas de todo o Brasil, com atendimento remoto.',
            '',
            '- Mais de 15 anos de experiência em desenvolvimento de software e mais de 30 projetos entregues.',
            '- Sistemas em uso por empresas de São Paulo (capital) e clientes em todo o Brasil.',
            '- Especialidade em resgatar e modernizar sistemas deixados pela metade por outros desenvolvedores, sem perder o histórico de dados.',
            '- Tecnologias: Laravel, Vue, n8n, Chatwoot, API oficial do WhatsApp (Meta), OpenAI, Claude e Gemini.',
            '',
            '## Serviços',
            '',
            ...array_map(
                fn (array $service): string => sprintf('- [%s](%s): %s', $service['title'], url('/solucoes/'.$service['slug']), $service['description']),
                SiteCatalog::services(),
            ),
            '',
            '## Produtos próprios',
            '',
            ...array_map(
                fn (array $product): string => sprintf('- [%s](%s): %s', $product['name'], url('/produtos/'.$product['slug']), $product['tagline']),
                SiteCatalog::products(),
            ),
            '',
            '## Cases reais',
            '',
            ...array_map(
                fn (array $case): string => sprintf('- %s: %s %s', $case['title'], $case['solution'], $case['result']),
                SiteCatalog::cases(),
            ),
            '',
            sprintf('Detalhes em [Cases](%s).', url('/cases')),
            '',
            '## Atendimento local',
            '',
            sprintf('- [Desenvolvimento de sistemas em Lorena e no Vale do Paraíba](%s): atendimento a empresas de Lorena, Guaratinguetá, Cachoeira Paulista, Cruzeiro, Taubaté, São José dos Campos e região.', url(LocalSeoController::LORENA_PATH)),
            '',
            '## Artigos do blog',
            '',
            ...BlogPost::query()
                ->published()
                ->where('locale', 'pt_BR')
                ->latest('published_at')
                ->limit(30)
                ->get(['title', 'slug', 'excerpt'])
                ->map(fn (BlogPost $post): string => sprintf('- [%s](%s)%s', $post->title, url('/blog/'.$post->slug), $post->excerpt ? ': '.$post->excerpt : ''))
                ->all(),
            '',
            '## Contato',
            '',
            sprintf('- Site: %s', url('/')),
            sprintf('- WhatsApp: %s', $contact['phone']),
            sprintf('- E-mail: %s', $contact['email']),
            sprintf('- Endereço: %s', $contact['address']),
            sprintf('- Página de contato: %s', url('/contato')),
            '',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
