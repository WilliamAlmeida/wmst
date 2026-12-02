<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Bot, CheckCircle2, ChevronDown, ChevronRight, MapPin, MessageCircle, Sparkles, Wrench } from 'lucide-vue-next';
import { computed } from 'vue';
import Reveal from '@/components/public/Reveal.vue';
import { useSeo } from '@/composables/useSeo';
import { vSpotlight } from '@/directives/spotlight';

interface ProductItem {
    slug: string;
    name: string;
    badge: string;
    tagline: string;
}

interface ServiceItem {
    slug: string;
    title: string;
    description: string;
}

const props = defineProps<{
    locale: 'pt_BR';
    products: ProductItem[];
    services: ServiceItem[];
    whatsappUrl: string;
    canonicalUrl: string;
}>();

const metaTitle = 'Desenvolvimento de Sistemas em Lorena e Vale do Paraíba | WMST';
const metaDescription =
    'Software house de Lorena/SP: sistemas sob medida, automação com IA no WhatsApp e integrações para empresas do Vale do Paraíba e de todo o Brasil. Diagnóstico gratuito.';

/** Cidades citadas no texto e no schema (areaServed). */
const regionCities = [
    'Lorena',
    'Guaratinguetá',
    'Cachoeira Paulista',
    'Cruzeiro',
    'Aparecida',
    'Canas',
    'Piquete',
    'Potim',
    'Roseira',
    'Lavrinhas',
    'Silveiras',
    'Queluz',
    'Pindamonhangaba',
    'Taubaté',
    'São José dos Campos',
];

const reasons = [
    {
        icon: MapPin,
        title: 'Equipe em Lorena',
        description: 'Você fala direto com quem desenvolve, sem intermediários. Estamos em Lorena/SP e conhecemos a realidade das empresas da região.',
    },
    {
        icon: Sparkles,
        title: 'Plataformas próprias no ar',
        description: 'Além de projetos sob medida, mantemos produtos próprios em operação, como o iBox Delivery, o Agenda Clinic e o Conecta.',
    },
    {
        icon: Bot,
        title: 'IA aplicada ao dia a dia',
        description: 'Agentes de IA no WhatsApp, automação de processos e integrações que economizam horas de trabalho manual, sem promessas vazias.',
    },
];

const aiExamples = [
    'Uma clínica que confirma consultas e reduz faltas com lembretes automáticos pelo WhatsApp.',
    'Um restaurante que recebe pedidos pelo próprio cardápio digital, sem depender só de marketplace.',
    'Um comércio que responde dúvidas frequentes 24h por dia com um agente de IA treinado no seu negócio.',
    'Uma empresa que integra planilhas, ERP e sistemas antigos para parar de digitar a mesma informação duas vezes.',
];

const steps = [
    { title: 'Diagnóstico gratuito', description: 'Uma conversa pelo WhatsApp ou por vídeo para entender o seu processo e onde a tecnologia gera resultado.' },
    { title: 'Proposta clara', description: 'Escopo, prazo e investimento definidos antes de começar, sem surpresas no meio do caminho.' },
    { title: 'Entregas curtas', description: 'Desenvolvimento em etapas, com versões para você testar e ajustar desde o início.' },
    { title: 'Suporte e evolução', description: 'Depois de entregue, o sistema continua recebendo suporte e melhorias conforme o seu negócio cresce.' },
];

const faqs = [
    {
        question: 'Quanto custa desenvolver um sistema sob medida em Lorena?',
        answer: 'Depende do escopo: um fluxo de automação simples custa bem menos que um sistema completo com vários módulos. Por isso começamos com um diagnóstico gratuito e enviamos uma proposta com escopo, prazo e investimento definidos antes de iniciar.',
    },
    {
        question: 'Vocês atendem presencialmente em Lorena e região?',
        answer: 'Estamos em Lorena/SP. A maior parte do trabalho acontece de forma remota, por vídeo e WhatsApp, o que agiliza o projeto. Para empresas do Vale do Paraíba, encontros presenciais podem ser combinados quando o projeto pedir.',
    },
    {
        question: 'É melhor um sistema pronto ou sob medida?',
        answer: 'Se a sua necessidade se encaixa em uma das nossas plataformas (delivery, agenda para clínicas ou automação de Instagram), a implantação é mais rápida e econômica. Quando o processo é único da sua empresa, o sistema sob medida costuma compensar.',
    },
    {
        question: 'O sistema integra com o WhatsApp e com o ERP que eu já uso?',
        answer: 'Na maioria dos casos, sim. Trabalhamos com APIs, webhooks e integrações com sistemas legados para que as informações circulem entre WhatsApp, ERP, planilhas e o novo sistema sem retrabalho.',
    },
    {
        question: 'Vocês atendem empresas fora do Vale do Paraíba?',
        answer: 'Sim. Nosso atendimento é 100% remoto quando necessário, então atendemos empresas de todo o Brasil com o mesmo processo.',
    },
    {
        question: 'Como fica a segurança dos dados e a LGPD?',
        answer: 'Seguimos boas práticas de segurança, criptografia e adequação à LGPD em cada projeto, com controle de acesso e cuidado no tratamento de dados pessoais.',
    },
];

const productUrl = (slug: string): string => `/produtos/${slug}`;
const serviceUrl = (slug: string): string => `/solucoes/${slug}`;

const localBusinessSchema = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'ProfessionalService',
        name: 'WMST — WM Soluções Tecnológicas',
        alternateName: ['WMST', 'WM Soluções Tecnológicas'],
        url: 'https://wmst.com.br',
        telephone: '+55-12-98218-4879',
        email: 'contato@wmst.com.br',
        address: { '@type': 'PostalAddress', addressLocality: 'Lorena', addressRegion: 'SP', addressCountry: 'BR' },
        areaServed: [
            ...regionCities.map((name) => ({ '@type': 'City', name })),
            { '@type': 'Country', name: 'Brasil' },
        ],
        hasOfferCatalog: {
            '@type': 'OfferCatalog',
            name: 'Serviços de desenvolvimento de software',
            itemListElement: props.services.map((service) => ({
                '@type': 'Offer',
                itemOffered: { '@type': 'Service', name: service.title },
            })),
        },
    }),
);

const faqSchema = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'FAQPage',
        mainEntity: faqs.map((faq) => ({
            '@type': 'Question',
            name: faq.question,
            acceptedAnswer: { '@type': 'Answer', text: faq.answer },
        })),
    }),
);

const breadcrumbSchema = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
            { '@type': 'ListItem', position: 1, name: 'Home', item: 'https://wmst.com.br/' },
            { '@type': 'ListItem', position: 2, name: 'Sistemas em Lorena e Vale do Paraíba', item: props.canonicalUrl },
        ],
    }),
);

const { defaultOgImage } = useSeo();
const ogImage = defaultOgImage();
</script>

<template>
    <Head :title="metaTitle">
        <meta name="description" :content="metaDescription" />
        <link rel="canonical" :href="canonicalUrl" />
        <meta property="og:title" :content="metaTitle" />
        <meta property="og:description" :content="metaDescription" />
        <meta property="og:url" :content="canonicalUrl" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="pt_BR" />
        <meta property="og:image" :content="ogImage" />
        <meta property="og:site_name" content="WMST" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:image" :content="ogImage" />
        <component :is="'script'" type="application/ld+json" v-html="localBusinessSchema" />
        <component :is="'script'" type="application/ld+json" v-html="faqSchema" />
        <component :is="'script'" type="application/ld+json" v-html="breadcrumbSchema" />
    </Head>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-brand-radial">
        <div class="pointer-events-none absolute inset-0 bg-brand-grid opacity-30 [mask-image:radial-gradient(ellipse_at_center,black,transparent_70%)]" />
        <div class="relative mx-auto max-w-7xl px-4 pt-12 pb-14 md:px-8 md:pt-20 md:pb-20">
            <Reveal class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-2/25 bg-brand-2-soft px-3 py-1 text-xs font-semibold text-(--wmst-green-700)">
                    <MapPin class="h-3.5 w-3.5" />
                    Lorena · Vale do Paraíba · Todo o Brasil
                </span>
                <h1 class="mt-4 font-display text-4xl font-bold leading-tight text-zinc-900 md:text-5xl">
                    Desenvolvimento de sistemas sob medida em Lorena e no Vale do Paraíba
                </h1>
                <p class="mt-4 text-lg text-zinc-600">
                    A WMST é uma software house de Lorena/SP que cria sistemas web, automações com inteligência artificial e integrações para pequenas e
                    médias empresas da região e de todo o Brasil. Da ideia ao sistema no ar, com uma equipe que você conhece pelo nome.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        v-spotlight
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="spotlight-btn inline-flex items-center gap-2 rounded-lg bg-[#25D366] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1fb955]"
                    >
                        <MessageCircle class="h-4 w-4" />
                        Pedir diagnóstico gratuito
                    </a>
                    <Link
                        href="/produtos"
                        class="inline-flex items-center gap-2 rounded-lg border border-zinc-300 bg-white px-5 py-3 text-sm font-semibold text-zinc-800 transition hover:border-brand hover:text-brand"
                    >
                        Conhecer nossos produtos
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </Reveal>
        </div>
    </section>

    <!-- POR QUE A WMST -->
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">Por que escolher uma software house de Lorena</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <Reveal v-for="(reason, i) in reasons" :key="reason.title" :delay="i * 80">
                    <div class="h-full rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[color:var(--color-brand-soft)] to-[color:var(--color-brand-2-soft)]">
                            <component :is="reason.icon" class="h-5 w-5 text-[color:var(--color-brand)]" />
                        </div>
                        <h3 class="mt-4 font-display text-lg font-semibold text-zinc-900">{{ reason.title }}</h3>
                        <p class="mt-2 text-sm text-zinc-600">{{ reason.description }}</p>
                    </div>
                </Reveal>
            </div>
        </div>
    </section>

    <!-- O QUE DESENVOLVEMOS -->
    <section class="bg-zinc-50 py-20">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <div class="flex items-center gap-3">
                <Wrench class="h-6 w-6 text-brand" />
                <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">O que desenvolvemos para empresas da região</h2>
            </div>
            <p class="mt-3 max-w-3xl text-zinc-600">
                Do sistema web sob medida à automação do atendimento no WhatsApp, cada solução é pensada para tirar trabalho manual da sua equipe e
                dar mais controle sobre o negócio.
            </p>
            <div class="mt-10 grid gap-4 md:grid-cols-3">
                <Link
                    v-for="service in services"
                    v-spotlight
                    :key="service.slug"
                    :href="serviceUrl(service.slug)"
                    class="group spotlight-card flex flex-col gap-2 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg"
                >
                    <h3 class="font-display text-base font-semibold text-zinc-900 group-hover:text-brand">{{ service.title }}</h3>
                    <p class="text-sm text-zinc-600">{{ service.description }}</p>
                    <span class="mt-auto inline-flex items-center gap-1 pt-2 text-xs font-semibold text-zinc-700 group-hover:text-brand">
                        Ver solução <ChevronRight class="h-3.5 w-3.5" />
                    </span>
                </Link>
            </div>
        </div>
    </section>

    <!-- PRODUTOS PRÓPRIOS -->
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">Plataformas próprias, desenvolvidas em Lorena</h2>
            <p class="mt-3 max-w-3xl text-zinc-600">
                Se a sua necessidade já é atendida por uma das nossas plataformas, você começa mais rápido e investe menos do que em um sistema do zero.
            </p>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <Link
                    v-for="product in products"
                    v-spotlight
                    :key="product.slug"
                    :href="productUrl(product.slug)"
                    class="group spotlight-card flex flex-col gap-3 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg"
                >
                    <span class="text-xs font-semibold uppercase tracking-wide text-brand">{{ product.badge }}</span>
                    <h3 class="font-display text-lg font-semibold text-zinc-900 group-hover:text-brand">{{ product.name }}</h3>
                    <p class="text-sm text-zinc-600">{{ product.tagline }}</p>
                    <span class="mt-auto inline-flex items-center gap-1 pt-2 text-xs font-semibold text-zinc-700 group-hover:text-brand">
                        Conhecer {{ product.name }} <ChevronRight class="h-3.5 w-3.5" />
                    </span>
                </Link>
            </div>
        </div>
    </section>

    <!-- IA E WHATSAPP -->
    <section class="bg-zinc-50 py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 md:grid-cols-2 md:px-8">
            <div>
                <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">IA e automação no WhatsApp para negócios do Vale</h2>
                <p class="mt-4 text-zinc-600">
                    O WhatsApp já é o principal canal de atendimento da maioria das empresas da região. Com agentes de IA e automações bem
                    configuradas, ele passa a responder, agendar e vender também fora do horário comercial, e a sua equipe foca no que exige gente.
                </p>
                <Link href="/solucoes/automacao-whatsapp" class="mt-6 inline-flex items-center gap-1 text-sm font-semibold text-brand hover:underline">
                    Ver automação de WhatsApp <ChevronRight class="h-4 w-4" />
                </Link>
            </div>
            <ul class="space-y-4">
                <li v-for="example in aiExamples" :key="example" class="flex gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm">
                    <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0 text-(--wmst-green-700)" />
                    <span class="text-sm text-zinc-700">{{ example }}</span>
                </li>
            </ul>
        </div>
    </section>

    <!-- CIDADES -->
    <section class="bg-white py-20">
        <div class="mx-auto max-w-4xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">Cidades atendidas no Vale do Paraíba</h2>
            <p class="mt-4 text-zinc-600">
                Atendemos empresas de Lorena, Guaratinguetá, Cachoeira Paulista, Cruzeiro, Aparecida, Canas, Piquete, Potim, Roseira, Lavrinhas,
                Silveiras e Queluz, além de Pindamonhangaba, Taubaté e São José dos Campos. E, como o nosso processo funciona 100% de forma remota,
                também desenvolvemos sistemas para empresas de todo o Brasil.
            </p>
            <ul class="mt-6 flex flex-wrap gap-2" aria-label="Cidades atendidas">
                <li
                    v-for="city in regionCities"
                    :key="city"
                    class="rounded-full border border-zinc-200 bg-zinc-50 px-3 py-1 text-xs font-medium text-zinc-700"
                >
                    {{ city }}
                </li>
            </ul>
        </div>
    </section>

    <!-- COMO FUNCIONA -->
    <section class="bg-zinc-50 py-20">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">Como funciona</h2>
            <ol class="mt-10 grid gap-6 md:grid-cols-4">
                <li v-for="(step, i) in steps" :key="step.title" class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-brand to-brand-2 text-xs font-bold text-white">
                        {{ i + 1 }}
                    </span>
                    <h3 class="mt-4 font-display text-base font-semibold text-zinc-900">{{ step.title }}</h3>
                    <p class="mt-1 text-sm text-zinc-600">{{ step.description }}</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- FAQ -->
    <section class="bg-white py-20">
        <div class="mx-auto max-w-3xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">Perguntas frequentes</h2>
            <div class="mt-8 divide-y divide-zinc-200 rounded-2xl border border-zinc-200">
                <details v-for="faq in faqs" :key="faq.question" class="group p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold text-zinc-900">
                        <h3>{{ faq.question }}</h3>
                        <ChevronDown class="h-5 w-5 shrink-0 text-zinc-500 transition group-open:rotate-180" />
                    </summary>
                    <p class="mt-3 text-sm text-zinc-600">{{ faq.answer }}</p>
                </details>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-zinc-50 py-16">
        <div class="mx-auto max-w-4xl px-4 text-center md:px-8">
            <Reveal>
                <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-brand via-(--wmst-navy-700) to-brand-2 px-8 py-12 text-white shadow-2xl">
                    <h2 class="font-display text-3xl font-bold">Vamos conversar sobre o seu sistema?</h2>
                    <p class="mt-3 text-base text-white/90">Conte o que você precisa e receba um diagnóstico gratuito da nossa equipe em Lorena.</p>
                    <a
                        v-spotlight
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="spotlight-btn-dark mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-zinc-900 shadow transition hover:bg-zinc-100"
                    >
                        <MessageCircle class="h-4 w-4 text-[#25D366]" />
                        Falar no WhatsApp
                        <ArrowRight class="h-4 w-4" />
                    </a>
                </div>
            </Reveal>
        </div>
    </section>
</template>
