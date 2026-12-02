<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Sparkles, MessageCircle, CheckCircle2 } from 'lucide-vue-next';
import { computed } from 'vue';
import JsonLd from '@/components/public/JsonLd.vue';
import Reveal from '@/components/public/Reveal.vue';
import { useSeo } from '@/composables/useSeo';
import { vSpotlight } from '@/directives/spotlight';
import { serviceIcon } from '@/lib/serviceIcons';

type Locale = 'pt_BR' | 'es' | 'en';

interface Service {
    slug: string;
    icon: string;
    group: string;
    title: string;
    highlight: string;
    description: string;
    badge: string;
    whatsapp: string;
    deliverables: string[];
}

const props = defineProps<{
    locale: Locale;
    services: Service[];
    groups: string[];
    canonicalUrl: string;
    alternateUrls: Record<Locale, string>;
}>();

const titleByLocale: Record<Locale, string> = {
    pt_BR: 'Soluções e Serviços | Sites, automação, IA e sistemas sob medida - WMST',
    es: 'Soluciones y Servicios | Sitios, automatización, IA y sistemas a medida - WMST',
    en: 'Solutions & Services | Websites, automation, AI and custom systems - WMST',
};

const copy: Record<Locale, { eyebrow: string; title: string; subtitle: string; cta: string; details: string; ctaTitle: string; ctaText: string }> = {
    pt_BR: {
        eyebrow: 'Serviços',
        title: 'Tudo o que você precisa para crescer',
        subtitle: 'Sites, lojas virtuais, atendimento, automação, IA, sistemas sob medida e mentoria para empresas que querem crescer com tecnologia.',
        cta: 'Falar com especialista',
        details: 'Ver detalhes',
        ctaTitle: 'Não sabe por onde começar?',
        ctaText: 'Fazemos um diagnóstico gratuito e apontamos as maiores oportunidades para o seu negócio.',
    },
    es: {
        eyebrow: 'Servicios',
        title: 'Todo lo que necesitas para crecer',
        subtitle: 'Sitios web, tiendas virtuales, atención, automatización, IA, sistemas a medida y mentoría para empresas que quieren crecer con tecnología.',
        cta: 'Hablar con especialista',
        details: 'Ver detalles',
        ctaTitle: '¿No sabes por dónde empezar?',
        ctaText: 'Hacemos un diagnóstico gratuito y señalamos las mayores oportunidades para tu negocio.',
    },
    en: {
        eyebrow: 'Services',
        title: 'Everything you need to grow',
        subtitle: 'Websites, online stores, customer service, automation, AI, custom systems and mentoring for companies that want to grow with technology.',
        cta: 'Talk to a specialist',
        details: 'See details',
        ctaTitle: 'Not sure where to start?',
        ctaText: 'We run a free assessment and point out the biggest opportunities for your business.',
    },
};

const groupCopy: Record<Locale, Record<string, { title: string; description: string }>> = {
    pt_BR: {
        presence: { title: 'Presença digital', description: 'Sites, landing pages e lojas virtuais rápidos, encontráveis no Google e prontos para vender.' },
        service: { title: 'Atendimento e vendas', description: 'WhatsApp, Instagram e todos os canais organizados, com IA e campanhas para a sua base.' },
        automation: { title: 'Automação e integração', description: 'Seus sistemas e ferramentas conversando entre si, sem digitação dupla.' },
        systems: { title: 'Sistemas e IA', description: 'Software sob medida para o seu processo e IA aplicada aos seus dados.' },
        mentoring: { title: 'Mentoria', description: 'Aprenda a automatizar e tome decisões de tecnologia com segurança.' },
    },
    es: {
        presence: { title: 'Presencia digital', description: 'Sitios web, landing pages y tiendas virtuales rápidas, visibles en Google y listas para vender.' },
        service: { title: 'Atención y ventas', description: 'WhatsApp, Instagram y todos los canales organizados, con IA y campañas para tu base.' },
        automation: { title: 'Automatización e integración', description: 'Tus sistemas y herramientas conversando entre sí, sin doble digitación.' },
        systems: { title: 'Sistemas e IA', description: 'Software a medida para tu proceso e IA aplicada a tus datos.' },
        mentoring: { title: 'Mentoría', description: 'Aprende a automatizar y toma decisiones de tecnología con seguridad.' },
    },
    en: {
        presence: { title: 'Digital presence', description: 'Fast websites, landing pages and online stores, easy to find on Google and ready to sell.' },
        service: { title: 'Customer service and sales', description: 'WhatsApp, Instagram and every channel organized, with AI and campaigns for your contacts.' },
        automation: { title: 'Automation and integration', description: 'Your systems and tools talking to each other, with no double entry.' },
        systems: { title: 'Systems and AI', description: 'Software built for your process and AI applied to your data.' },
        mentoring: { title: 'Mentoring', description: 'Learn to automate and make technology decisions with confidence.' },
    },
};

const serviceUrl = (slug: string): string =>
    props.locale === 'pt_BR' ? `/solucoes/${slug}` : `/${props.locale}/solucoes/${slug}`;

const groupedServices = computed(() =>
    props.groups
        .map((group) => ({
            key: group,
            ...(groupCopy[props.locale][group] ?? { title: group, description: '' }),
            services: props.services.filter((service) => service.group === group),
        }))
        .filter((group) => group.services.length > 0),
);

const serviceListSchema = JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'ItemList',
    name: titleByLocale[props.locale],
    itemListElement: props.services.map((s, i) => ({
        '@type': 'ListItem',
        position: i + 1,
        name: s.title,
        description: s.description,
        url: `${props.canonicalUrl.replace(/\/(es\/|en\/)?solucoes$/, '')}${serviceUrl(s.slug)}`,
    })),
});

const { defaultOgImage } = useSeo();
const ogImage = defaultOgImage();
</script>

<template>
    <Head :title="titleByLocale[locale]">
        <meta name="description" :content="copy[locale].subtitle" />
        <link rel="canonical" :href="canonicalUrl" />
        <link rel="alternate" hreflang="pt-BR" :href="alternateUrls.pt_BR" />
        <link rel="alternate" hreflang="es" :href="alternateUrls.es" />
        <link rel="alternate" hreflang="en" :href="alternateUrls.en" />
        <link rel="alternate" hreflang="x-default" :href="alternateUrls.pt_BR" />
        <meta property="og:title" :content="titleByLocale[locale]" />
        <meta property="og:description" :content="copy[locale].subtitle" />
        <meta property="og:url" :content="canonicalUrl" />
        <meta property="og:image" :content="ogImage" />
        <meta property="og:site_name" content="WMST" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:image" :content="ogImage" />
    </Head>
    <JsonLd :schemas="[serviceListSchema]" />

    <!-- HERO -->
    <section class="relative overflow-hidden bg-brand-radial">
        <div class="pointer-events-none absolute inset-0 bg-brand-grid opacity-30 [mask-image:radial-gradient(ellipse_at_center,black,transparent_70%)]" />
        <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-14 md:px-8 md:pt-24 md:pb-20">
            <Reveal>
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-2/25 bg-brand-2-soft px-3 py-1 text-xs font-semibold text-(--wmst-green-700)">
                    <Sparkles class="h-3.5 w-3.5" />
                    {{ copy[locale].eyebrow }}
                </span>
                <h1 class="mt-4 max-w-3xl font-display text-4xl font-bold leading-tight md:text-5xl">
                    {{ copy[locale].title }}
                </h1>
                <p class="mt-4 max-w-2xl text-lg text-zinc-600">{{ copy[locale].subtitle }}</p>

                <nav class="mt-8 flex flex-wrap gap-2" aria-label="Grupos de soluções">
                    <a
                        v-for="group in groupedServices"
                        :key="group.key"
                        :href="`#${group.key}`"
                        class="rounded-full border border-zinc-200 bg-white/80 px-4 py-1.5 text-sm font-medium text-zinc-700 transition hover:border-brand/30 hover:text-brand"
                    >
                        {{ group.title }}
                    </a>
                </nav>
            </Reveal>
        </div>
    </section>

    <!-- SERVICES BY GROUP -->
    <section class="bg-zinc-50 py-16 md:py-20">
        <div class="mx-auto max-w-7xl space-y-16 px-4 md:px-8">
            <div v-for="group in groupedServices" :id="group.key" :key="group.key" class="scroll-mt-24">
                <Reveal>
                    <h2 class="font-display text-2xl font-bold text-zinc-900 md:text-3xl">{{ group.title }}</h2>
                    <p class="mt-2 max-w-2xl text-zinc-600">{{ group.description }}</p>
                </Reveal>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <Reveal v-for="(service, i) in group.services" :key="service.slug" :delay="(i % 3) * 80">
                        <Link
                            v-spotlight
                            :href="serviceUrl(service.slug)"
                            class="group spotlight-card flex h-full flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                        >
                            <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-soft to-brand-2-soft text-brand transition-transform group-hover:-rotate-6 group-hover:scale-110">
                                <component :is="serviceIcon(service.icon)" class="h-5 w-5" />
                            </div>
                            <span class="inline-flex w-fit rounded-md border border-brand/15 bg-brand-soft px-2 py-0.5 text-xs font-semibold text-brand">
                                {{ service.badge }}
                            </span>
                            <h3 class="mt-3 font-display text-lg font-semibold text-zinc-900 group-hover:text-brand">
                                {{ service.title }}
                            </h3>
                            <p class="mt-1 text-sm font-semibold text-(--wmst-green-700)">{{ service.highlight }}</p>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-zinc-600">{{ service.description }}</p>

                            <ul class="mt-4 space-y-1.5 border-t border-zinc-100 pt-4 text-xs text-zinc-600">
                                <li v-for="d in service.deliverables.slice(0, 3)" :key="d" class="flex items-start gap-2">
                                    <CheckCircle2 class="mt-px h-3.5 w-3.5 shrink-0 text-(--wmst-green-700)" />
                                    {{ d }}
                                </li>
                            </ul>

                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-zinc-900 group-hover:text-brand">
                                {{ copy[locale].details }}
                                <ArrowRight class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                            </span>
                        </Link>
                    </Reveal>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BANNER -->
    <section class="bg-white py-16">
        <div class="mx-auto max-w-4xl px-4 text-center md:px-8">
            <Reveal>
                <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-brand via-(--wmst-navy-700) to-brand-2 px-8 py-12 text-white shadow-2xl">
                    <h2 class="font-display text-3xl font-bold">{{ copy[locale].ctaTitle }}</h2>
                    <p class="mt-3 text-base text-white/90">{{ copy[locale].ctaText }}</p>
                    <a
                        v-spotlight
                        href="https://wa.me/5512982184879?text=Ol%C3%A1%2C%20gostaria%20de%20um%20diagn%C3%B3stico%20gratuito"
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
</template>
