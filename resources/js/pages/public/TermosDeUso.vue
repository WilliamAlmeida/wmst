<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import LegalDocument from '@/components/public/LegalDocument.vue';
import type { LegalDocumentContent } from '@/types/legal';

const props = defineProps<{
    locale: string;
    document: LegalDocumentContent;
    contact: { email: string };
    canonicalUrl: string;
    alternateUrls: Record<string, string>;
}>();

const copy = computed(() => {
    const map = {
        pt_BR: {
            title: 'Termos de Uso | WMST',
            description: 'Condições de uso do site, das plataformas e dos agentes de IA da WMST — W.M Soluções Tecnológicas.',
            eyebrow: 'Termos',
            heading: 'Termos de',
            highlight: 'Uso',
            updatedLabel: 'Última atualização:',
            contactTitle: 'Dúvidas sobre estes Termos?',
            contactDescription: 'Nosso time responde questões contratuais, de escopo e de uso das plataformas.',
            relatedLabel: 'Ver Política de Privacidade',
            relatedHref: '/politica-de-privacidade',
        },
        es: {
            title: 'Términos de Uso | WMST',
            description: 'Condiciones de uso del sitio, de las plataformas y de los agentes de IA de WMST — W.M Soluções Tecnológicas.',
            eyebrow: 'Términos',
            heading: 'Términos de',
            highlight: 'Uso',
            updatedLabel: 'Última actualización:',
            contactTitle: '¿Dudas sobre estos Términos?',
            contactDescription: 'Nuestro equipo responde cuestiones contractuales, de alcance y de uso de las plataformas.',
            relatedLabel: 'Ver Política de Privacidad',
            relatedHref: '/es/politica-de-privacidade',
        },
        en: {
            title: 'Terms of Use | WMST',
            description: 'Conditions for using the website, platforms and AI agents of WMST — W.M Soluções Tecnológicas.',
            eyebrow: 'Terms',
            heading: 'Terms of',
            highlight: 'Use',
            updatedLabel: 'Last updated:',
            contactTitle: 'Questions about these Terms?',
            contactDescription: 'Our team answers contractual, scope and platform usage questions.',
            relatedLabel: 'See Privacy Policy',
            relatedHref: '/en/politica-de-privacidade',
        },
    } as const;

    return map[props.locale as keyof typeof map] ?? map.pt_BR;
});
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

    <LegalDocument
        :eyebrow="copy.eyebrow"
        :heading="copy.heading"
        :highlight="copy.highlight"
        :intro="document.intro"
        :updated-label="copy.updatedLabel"
        :updated-at="document.updatedAt"
        :sections="document.sections"
        :contact-title="copy.contactTitle"
        :contact-description="copy.contactDescription"
        :email="contact.email"
        :related-label="copy.relatedLabel"
        :related-href="copy.relatedHref"
    />
</template>
