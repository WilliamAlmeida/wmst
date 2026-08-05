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
            title: 'Política de Privacidade | WMST',
            description: 'Como a WMST coleta, usa, compartilha e protege dados pessoais em seu site, produtos e automações com IA, conforme a LGPD.',
            eyebrow: 'Privacidade',
            heading: 'Política de',
            highlight: 'Privacidade',
            updatedLabel: 'Última atualização:',
            contactTitle: 'Exercer seus direitos ou tirar dúvidas',
            contactDescription: 'Fale com nosso encarregado de proteção de dados. Respondemos solicitações de acesso, correção ou exclusão em até 15 dias corridos.',
            relatedLabel: 'Ver Termos de Uso',
            relatedHref: '/termos-de-uso',
        },
        es: {
            title: 'Política de Privacidad | WMST',
            description: 'Cómo WMST recopila, usa, comparte y protege datos personales en su sitio, productos y automatizaciones con IA, conforme a la LGPD.',
            eyebrow: 'Privacidad',
            heading: 'Política de',
            highlight: 'Privacidad',
            updatedLabel: 'Última actualización:',
            contactTitle: 'Ejercer tus derechos o resolver dudas',
            contactDescription: 'Habla con nuestro encargado de protección de datos. Respondemos solicitudes de acceso, corrección o eliminación en hasta 15 días corridos.',
            relatedLabel: 'Ver Términos de Uso',
            relatedHref: '/es/termos-de-uso',
        },
        en: {
            title: 'Privacy Policy | WMST',
            description: 'How WMST collects, uses, shares and protects personal data across its website, products and AI automations under the Brazilian LGPD.',
            eyebrow: 'Privacy',
            heading: 'Privacy',
            highlight: 'Policy',
            updatedLabel: 'Last updated:',
            contactTitle: 'Exercise your rights or ask a question',
            contactDescription: 'Talk to our data protection contact. We answer access, correction and deletion requests within 15 calendar days.',
            relatedLabel: 'See Terms of Use',
            relatedHref: '/en/termos-de-uso',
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
