<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, CheckCircle2, MessageCircle, Sparkles, ChevronRight } from 'lucide-vue-next';
import { computed } from 'vue';
import Reveal from '@/components/public/Reveal.vue';
import { useSeo } from '@/composables/useSeo';
import { vSpotlight } from '@/directives/spotlight';

type Locale = 'pt_BR' | 'es' | 'en';

interface ProcessStep {
    title: string;
    description: string;
}

interface FaqItem {
    question: string;
    answer: string;
}

interface Service {
    slug: string;
    icon: string;
    title: string;
    highlight: string;
    description: string;
    badge: string;
    whatsapp: string;
    deliverables: string[];
    process: ProcessStep[];
    seoTitle?: string | null;
    seoDescription?: string | null;
    faq?: FaqItem[];
}

interface RelatedService {
    slug: string;
    title: string;
    badge: string;
    highlight: string;
    description: string;
    whatsapp: string;
}

const props = defineProps<{
    locale: Locale;
    service: Service;
    related: RelatedService[];
    canonicalUrl: string;
    alternateUrls: Record<Locale, string>;
    servicesUrl: string;
}>();

const copy: Record<
    Locale,
    { back: string; cta: string; deliverables: string; process: string; related: string; faq: string; ctaTitle: string; ctaText: string; seeService: string; breadcrumb: string }
> = {
    pt_BR: {
        back: 'Ver todas as soluções',
        cta: 'Quero começar agora',
        deliverables: 'O que você recebe',
        process: 'Como funciona',
        related: 'Outras soluções',
        faq: 'Perguntas frequentes',
        ctaTitle: 'Pronto para começar?',
        ctaText: 'Fale agora com a equipe da WMST e receba um diagnóstico gratuito.',
        seeService: 'Ver solução',
        breadcrumb: 'Soluções',
    },
    es: {
        back: 'Ver todas las soluciones',
        cta: 'Quiero empezar ahora',
        deliverables: 'Lo que recibes',
        process: 'Cómo funciona',
        related: 'Otras soluciones',
        faq: 'Preguntas frecuentes',
        ctaTitle: '¿Listo para empezar?',
        ctaText: 'Habla ahora con el equipo de WMST y recibe un diagnóstico gratuito.',
        seeService: 'Ver solución',
        breadcrumb: 'Soluciones',
    },
    en: {
        back: 'View all solutions',
        cta: 'I want to start now',
        deliverables: 'What you receive',
        process: 'How it works',
        related: 'Other solutions',
        faq: 'Frequently asked questions',
        ctaTitle: 'Ready to start?',
        ctaText: 'Talk to the WMST team now and get a free assessment.',
        seeService: 'See solution',
        breadcrumb: 'Solutions',
    },
};

const serviceUrl = (slug: string): string =>
    props.locale === 'pt_BR' ? `/solucoes/${slug}` : `/${props.locale}/solucoes/${slug}`;

const metaTitle = computed(() => props.service.seoTitle || `${props.service.title} - WMST`);
const metaDescription = computed(() => props.service.seoDescription || props.service.description);
const faqItems = computed(() => props.service.faq ?? []);

const siteOrigin = props.alternateUrls.pt_BR.replace(/\/solucoes\/.*$/, '');

const serviceSchema = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'Service',
        name: props.service.title,
        description: metaDescription.value,
        url: props.canonicalUrl,
        provider: { '@type': 'Organization', name: 'WMST', url: siteOrigin },
        areaServed: { '@type': 'Country', name: 'Brazil' },
        hasOfferCatalog: {
            '@type': 'OfferCatalog',
            name: props.service.title,
            itemListElement: props.service.deliverables.map((d, i) => ({
                '@type': 'ListItem',
                position: i + 1,
                name: d,
            })),
        },
    }),
);

const breadcrumbSchema = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
            { '@type': 'ListItem', position: 1, name: 'Home', item: props.locale === 'pt_BR' ? siteOrigin : `${siteOrigin}/${props.locale}` },
            { '@type': 'ListItem', position: 2, name: copy[props.locale].breadcrumb, item: props.servicesUrl },
            { '@type': 'ListItem', position: 3, name: props.service.title, item: props.canonicalUrl },
        ],
    }),
);

const faqSchema = computed(() =>
    JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'FAQPage',
        mainEntity: faqItems.value.map((item) => ({
            '@type': 'Question',
            name: item.question,
            acceptedAnswer: { '@type': 'Answer', text: item.answer },
        })),
    }),
);

const { defaultOgImage } = useSeo();
const ogImage = defaultOgImage();
</script>

<template>
    <Head :title="metaTitle">
        <meta name="description" :content="metaDescription" />
        <link rel="canonical" :href="canonicalUrl" />
        <link rel="alternate" hreflang="pt-BR" :href="alternateUrls.pt_BR" />
        <link rel="alternate" hreflang="es" :href="alternateUrls.es" />
        <link rel="alternate" hreflang="en" :href="alternateUrls.en" />
        <link rel="alternate" hreflang="x-default" :href="alternateUrls.pt_BR" />
        <meta property="og:title" :content="metaTitle" />
        <meta property="og:description" :content="metaDescription" />
        <meta property="og:url" :content="canonicalUrl" />
        <meta property="og:type" content="website" />
        <meta property="og:image" :content="ogImage" />
        <meta property="og:site_name" content="WMST" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:image" :content="ogImage" />
        <component :is="'script'" type="application/ld+json" v-html="serviceSchema" />
        <component :is="'script'" type="application/ld+json" v-html="breadcrumbSchema" />
        <component :is="'script'" v-if="faqItems.length" type="application/ld+json" v-html="faqSchema" />
    </Head>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-brand-radial">
        <div class="pointer-events-none absolute inset-0 bg-brand-grid opacity-30 [mask-image:radial-gradient(ellipse_at_center,black,transparent_70%)]" />
        <div class="relative mx-auto max-w-7xl px-4 pt-12 pb-14 md:px-8 md:pt-20 md:pb-20">
            <Link :href="servicesUrl" class="inline-flex items-center gap-1.5 text-sm text-zinc-600 hover:text-[color:var(--color-brand)]">
                <ArrowLeft class="h-4 w-4" />
                {{ copy[locale].back }}
            </Link>

            <Reveal class="mt-8 max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-2/25 bg-brand-2-soft px-3 py-1 text-xs font-semibold text-(--wmst-green-700)">
                    <Sparkles class="h-3.5 w-3.5" />
                    {{ service.badge }}
                </span>
                <h1 class="mt-4 font-display text-4xl font-bold leading-tight text-zinc-900 md:text-5xl">
                    {{ service.title }}
                </h1>
                <p class="mt-3 text-xl font-semibold text-(--wmst-green-700)">{{ service.highlight }}</p>
                <p class="mt-4 text-lg text-zinc-600">{{ service.description }}</p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        v-spotlight
                        :href="service.whatsapp"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="spotlight-btn inline-flex items-center gap-2 rounded-lg bg-[#25D366] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1fb955]"
                    >
                        <MessageCircle class="h-4 w-4" />
                        {{ copy[locale].cta }}
                    </a>
                </div>
            </Reveal>
        </div>
    </section>

    <!-- DELIVERABLES + PROCESS in two columns -->
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <div class="grid gap-12 md:grid-cols-2">
                <!-- Deliverables -->
                <div>
                    <h2 class="font-display text-2xl font-bold text-zinc-900">{{ copy[locale].deliverables }}</h2>
                    <ul class="mt-8 space-y-4">
                        <li
                            v-for="(d, i) in service.deliverables"
                            :key="d"
                            class="flex gap-4 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand to-brand-2 text-xs font-bold text-white">
                                {{ i + 1 }}
                            </span>
                            <div class="flex items-center gap-2 text-sm font-medium text-zinc-800">
                                <CheckCircle2 class="h-4 w-4 shrink-0 text-(--wmst-green-700)" />
                                {{ d }}
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Process -->
                <div>
                    <h2 class="font-display text-2xl font-bold text-zinc-900">{{ copy[locale].process }}</h2>
                    <ol class="mt-8 space-y-6">
                        <li
                            v-for="(step, i) in service.process"
                            :key="step.title"
                            class="flex gap-4"
                        >
                            <div class="flex flex-col items-center gap-1">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand to-brand-2 text-xs font-bold text-white">
                                    {{ i + 1 }}
                                </span>
                                <div v-if="i < service.process.length - 1" class="w-px flex-1 bg-zinc-200" />
                            </div>
                            <div class="pb-6">
                                <h3 class="font-display text-base font-semibold text-zinc-900">{{ step.title }}</h3>
                                <p class="mt-1 text-sm text-zinc-600">{{ step.description }}</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section v-if="faqItems.length" class="bg-zinc-50 py-16">
        <div class="mx-auto max-w-3xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900">{{ copy[locale].faq }}</h2>
            <div class="mt-8 space-y-3">
                <details
                    v-for="item in faqItems"
                    :key="item.question"
                    class="group rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm open:shadow-md"
                >
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-zinc-900 [&::-webkit-details-marker]:hidden">
                        {{ item.question }}
                        <ChevronRight class="h-4 w-4 shrink-0 text-zinc-500 transition-transform group-open:rotate-90" />
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-600">{{ item.answer }}</p>
                </details>
            </div>
        </div>
    </section>

    <!-- CTA BANNER -->
    <section :class="faqItems.length ? 'bg-white py-16' : 'bg-zinc-50 py-16'">
        <div class="mx-auto max-w-4xl px-4 text-center md:px-8">
            <Reveal>
                <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-brand via-(--wmst-navy-700) to-brand-2 px-8 py-12 text-white shadow-2xl">
                    <h2 class="font-display text-3xl font-bold">{{ copy[locale].ctaTitle }}</h2>
                    <p class="mt-3 text-base text-white/90">{{ copy[locale].ctaText }}</p>
                    <a
                        v-spotlight
                        :href="service.whatsapp"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="spotlight-btn-dark mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-zinc-900 shadow transition hover:bg-zinc-100"
                    >
                        <MessageCircle class="h-4 w-4 text-[#25D366]" />
                        {{ copy[locale].cta }}
                        <ArrowRight class="h-4 w-4" />
                    </a>
                </div>
            </Reveal>
        </div>
    </section>

    <!-- RELATED -->
    <section v-if="related.length" class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <h2 class="font-display text-2xl font-bold text-zinc-900">{{ copy[locale].related }}</h2>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                <Link
                    v-for="rel in related"
                    v-spotlight
                    :key="rel.slug"
                    :href="serviceUrl(rel.slug)"
                    class="group spotlight-card flex flex-col gap-3 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg"
                >
                    <span class="text-xs font-semibold uppercase tracking-wide text-brand">{{ rel.badge }}</span>
                    <h3 class="font-display text-base font-semibold text-zinc-900 group-hover:text-brand">{{ rel.title }}</h3>
                    <p class="text-sm font-medium text-(--wmst-green-700)">{{ rel.highlight }}</p>
                    <span class="mt-auto inline-flex items-center gap-1 text-xs font-semibold text-zinc-700 group-hover:text-brand">
                        {{ copy[locale].seeService }} <ChevronRight class="h-3.5 w-3.5" />
                    </span>
                </Link>
            </div>
        </div>
    </section>
</template>
