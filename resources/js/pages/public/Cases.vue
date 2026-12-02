<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { TrendingUp, Clock, Target, ArrowRight, MessageCircle, CheckCircle2, ShieldCheck, FileText, Landmark, Map as MapIcon, ExternalLink } from 'lucide-vue-next';
import { computed } from 'vue';
import JsonLd from '@/components/public/JsonLd.vue';
import Reveal from '@/components/public/Reveal.vue';
import SectionHeading from '@/components/public/SectionHeading.vue';
import TestimonialCard from '@/components/public/TestimonialCard.vue';
import { vSpotlight } from '@/directives/spotlight';

interface CaseStudy {
    slug: string;
    icon: string;
    metric: string;
    segment: string;
    title: string;
    challenge: string;
    solution: string;
    result: string;
    tags: string[];
    link?: string | null;
}

interface Testimonial { name: string; role: string; company: string; testimonial: string; }

const props = defineProps<{
    locale: string;
    cases: CaseStudy[];
    testimonials: Testimonial[];
    canonicalUrl: string;
    alternateUrls: Record<string, string>;
}>();

const iconMap: Record<string, unknown> = { TrendingUp, Clock, Target, ShieldCheck, FileText, Landmark, Map: MapIcon };

const copy = computed(() => {
    const map = {
        pt_BR: {
            title: 'Cases WMST | Sistemas reais para segurança privada, contabilidade e entidades',
            description: 'Conheça sistemas reais desenvolvidos pela WMST para empresas de São Paulo: controle de eventos de segurança privada, ERP fiscal para contabilidade e ERPs para entidades.',
            eyebrow: 'Cases de sucesso',
            heading: 'Resultados reais que',
            highlight: 'falam por nós',
            description2: 'Sistemas que desenvolvemos, assumimos e modernizamos para empresas de nichos diferentes, todos em uso em São Paulo.',
            challenge: 'Desafio',
            solution: 'Solução',
            result: 'Resultado',
            visitClient: 'Conhecer o cliente',
            testimonialsTitle: 'O que dizem',
            testimonialsHighlight: 'nossos clientes',
            ctaTitle: 'Quer ser nosso próximo case?',
            ctaDescription: 'Fale com nosso time e descubra em 15 minutos como podemos transformar seu negócio.',
            ctaButton: 'Falar no WhatsApp',
            ctaContact: 'Outras formas de contato',
            contactPath: '/contato',
            whatsapp: 'https://wa.me/5512982184879?text=Olá, vi os cases da WMST e quero conversar',
        },
        es: {
            title: 'Casos WMST | Sistemas reales para seguridad privada, contabilidad y entidades',
            description: 'Conoce sistemas reales desarrollados por WMST para empresas de São Paulo: control de eventos de seguridad privada, ERP fiscal para contabilidad y ERPs para entidades.',
            eyebrow: 'Casos de exito',
            heading: 'Resultados reales que',
            highlight: 'hablan por nosotros',
            description2: 'Sistemas que desarrollamos, asumimos y modernizamos para empresas de distintos nichos, todos en uso en São Paulo.',
            challenge: 'Desafio',
            solution: 'Solucion',
            result: 'Resultado',
            visitClient: 'Conocer al cliente',
            testimonialsTitle: 'Lo que dicen',
            testimonialsHighlight: 'nuestros clientes',
            ctaTitle: 'Quieres ser nuestro proximo caso?',
            ctaDescription: 'Habla con nuestro equipo y descubre en 15 minutos como transformar tu negócio.',
            ctaButton: 'Hablar por WhatsApp',
            ctaContact: 'Otras formas de contacto',
            contactPath: '/es/contato',
            whatsapp: 'https://wa.me/5512982184879?text=Hola, vi los casos de WMST y quiero conversar',
        },
        en: {
            title: 'WMST case studies | Real systems for security, accounting and associations',
            description: 'Real systems built by WMST for São Paulo companies: event control for private security, a fiscal ERP for accounting and ERPs for trade associations.',
            eyebrow: 'Success stories',
            heading: 'Real results that',
            highlight: 'speak for us',
            description2: 'Systems we built, took over and modernized for companies in different niches, all in use in São Paulo.',
            challenge: 'Challenge',
            solution: 'Solution',
            result: 'Result',
            visitClient: 'Visit the client',
            testimonialsTitle: 'What our',
            testimonialsHighlight: 'clients say',
            ctaTitle: 'Want to be our next case study?',
            ctaDescription: 'Talk to our team and discover in 15 minutes how to transform your business.',
            ctaButton: 'Talk on WhatsApp',
            ctaContact: 'Other contact options',
            contactPath: '/en/contato',
            whatsapp: 'https://wa.me/5512982184879?text=Hi, I saw the WMST cases and want to chat',
        },
    } as const;

    return map[props.locale as keyof typeof map] ?? map.pt_BR;
});

const itemListSchema = computed(() => JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'ItemList',
    name: copy.value.heading,
    itemListElement: props.cases.map((c, i) => ({
        '@type': 'ListItem',
        position: i + 1,
        item: { '@type': 'Article', name: c.title, description: c.result, about: c.segment },
    })),
}));
</script>

<template>
    <Head>
        <title>{{ copy.title }}</title>
        <meta name="description" :content="copy.description" />
        <link rel="canonical" :href="canonicalUrl" />
        <link v-for="(href, lang) in alternateUrls" :key="lang" rel="alternate" :hreflang="lang === 'pt_BR' ? 'pt-BR' : lang" :href="href" />
        <meta property="og:type" content="website" />
        <meta property="og:title" :content="copy.title" />
        <meta property="og:description" :content="copy.description" />
        <meta property="og:url" :content="canonicalUrl" />
    </Head>
    <JsonLd :schemas="[itemListSchema]" />

    <!-- HERO -->
        <section class="relative overflow-hidden bg-hero-dark py-24 text-white">
            <div class="pointer-events-none absolute inset-0 bg-brand-grid opacity-[0.08]" />
            <div class="relative mx-auto max-w-5xl px-4 text-center md:px-8">
                <Reveal>
                    <p class="mb-4 text-xs font-semibold uppercase tracking-[0.3em] text-brand-2">{{ copy.eyebrow }}</p>
                    <h1 class="font-display text-4xl font-bold leading-tight md:text-6xl">
                        {{ copy.heading }} <span class="gradient-text-light">{{ copy.highlight }}</span>
                    </h1>
                    <p class="mx-auto mt-6 max-w-3xl text-lg leading-relaxed text-zinc-300">{{ copy.description2 }}</p>
                </Reveal>
            </div>
        </section>

        <!-- CASES -->
        <section class="bg-white py-20">
            <div class="mx-auto max-w-6xl px-4 md:px-8">
                <div class="grid gap-8">
                    <Reveal v-for="(c, i) in cases" :key="c.slug" :delay="i * 100">
                        <article v-spotlight class="spotlight-card overflow-hidden rounded-3xl border border-zinc-200 bg-gradient-to-br from-white to-zinc-50 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="grid gap-0 lg:grid-cols-[280px_1fr]">
                                <!-- Metric -->
                                <div class="relative flex flex-col items-center justify-center bg-gradient-to-br from-brand via-(--wmst-navy-700) to-brand-2 p-8 text-white">
                                    <component :is="iconMap[c.icon]" class="h-10 w-10 opacity-80" />
                                    <p class="mt-4 font-display text-5xl font-bold md:text-6xl">{{ c.metric }}</p>
                                    <p class="mt-2 text-center text-sm font-medium uppercase tracking-wide text-white/90">{{ c.segment }}</p>
                                </div>

                                <!-- Body -->
                                <div class="p-6 md:p-8">
                                    <div class="flex flex-wrap gap-2">
                                        <span v-for="t in c.tags" :key="t" class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-medium text-brand">{{ t }}</span>
                                    </div>
                                    <h2 class="mt-3 font-display text-2xl font-bold text-zinc-900 md:text-3xl">{{ c.title }}</h2>
                                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-rose-500">{{ copy.challenge }}</p>
                                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ c.challenge }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-amber-500">{{ copy.solution }}</p>
                                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ c.solution }}</p>
                                        </div>
                                        <div>
                                            <p class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-(--wmst-green-700)">
                                                <CheckCircle2 class="h-3.5 w-3.5" /> {{ copy.result }}
                                            </p>
                                            <p class="mt-1.5 text-sm font-medium leading-relaxed text-zinc-800">{{ c.result }}</p>
                                        </div>
                                    </div>
                                    <a
                                        v-if="c.link"
                                        :href="c.link"
                                        target="_blank"
                                        rel="noopener"
                                        class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-brand hover:underline"
                                    >
                                        {{ copy.visitClient }} <ExternalLink class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    </Reveal>
                </div>
            </div>
        </section>

        <!-- TESTIMONIALS -->
        <section class="bg-zinc-50 py-20">
            <div class="mx-auto max-w-6xl px-4 md:px-8">
                <SectionHeading :title="copy.testimonialsTitle + ' '" :highlight="copy.testimonialsHighlight" />
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <Reveal v-for="(t, i) in testimonials" :key="t.name" :delay="i * 100">
                        <TestimonialCard v-bind="t" />
                    </Reveal>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="relative overflow-hidden bg-gradient-to-br from-brand via-(--wmst-navy-700) to-brand-2 py-20">
            <div class="relative mx-auto max-w-4xl px-4 text-center text-white md:px-8">
                <Reveal>
                    <h2 class="font-display text-3xl font-bold md:text-4xl">{{ copy.ctaTitle }}</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-white/90">{{ copy.ctaDescription }}</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a v-spotlight :href="copy.whatsapp" target="_blank" rel="noopener noreferrer" class="spotlight-btn-dark inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-semibold text-zinc-900 shadow-lg transition hover:-translate-y-0.5">
                            <MessageCircle class="h-5 w-5 text-[#25D366]" /> {{ copy.ctaButton }}
                        </a>
                        <Link :href="copy.contactPath" class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                            {{ copy.ctaContact }} <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>
                </Reveal>
            </div>
        </section>
</template>
