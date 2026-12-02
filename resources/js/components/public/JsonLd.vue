<script setup lang="ts">
import { computed } from 'vue';

/**
 * Renderiza dados estruturados (JSON-LD) no corpo da página.
 *
 * O <Head> do Inertia transforma v-html em atributo innerHTML no SSR, o que deixa o
 * <script type="application/ld+json"> vazio para o Google e para as IAs. Aqui o JSON
 * vai como conteúdo real do script, renderizado no servidor.
 */
const props = defineProps<{
    schemas: Array<string | null | undefined | false>;
}>();

const closingTag = '<' + '/script>';

const html = computed(() =>
    props.schemas
        .filter((schema): schema is string => typeof schema === 'string' && schema !== '')
        // Escapa "<" para que nenhum texto do conteúdo feche o <script> antes da hora.
        .map((schema) => `<script type="application/ld+json">${schema.replace(/</g, '\\u003c')}${closingTag}`)
        .join(''),
);
</script>

<template>
    <div v-if="html" hidden data-json-ld v-html="html" />
</template>
