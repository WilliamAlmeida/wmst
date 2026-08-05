<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { CalendarClock, Mail, ArrowRight } from 'lucide-vue-next';
import Reveal from '@/components/public/Reveal.vue';
import type { LegalSection } from '@/types/legal';

defineProps<{
    eyebrow: string;
    heading: string;
    highlight: string;
    intro: string;
    updatedLabel: string;
    updatedAt: string;
    sections: LegalSection[];
    contactTitle: string;
    contactDescription: string;
    email: string;
    relatedLabel: string;
    relatedHref: string;
}>();
</script>

<template>
    <!-- HERO -->
    <section class="relative overflow-hidden bg-hero-dark py-20 text-white">
        <div class="pointer-events-none absolute inset-0 bg-brand-grid opacity-[0.08]" />
        <div class="relative mx-auto max-w-4xl px-4 text-center md:px-8">
            <Reveal>
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.3em] text-brand-2">{{ eyebrow }}</p>
                <h1 class="font-display text-3xl font-bold leading-tight md:text-5xl">
                    {{ heading }} <span class="gradient-text-light">{{ highlight }}</span>
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-zinc-300">{{ intro }}</p>
                <p class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-xs text-zinc-300">
                    <CalendarClock class="h-3.5 w-3.5 text-brand-2" />
                    {{ updatedLabel }} {{ updatedAt }}
                </p>
            </Reveal>
        </div>
    </section>

    <!-- CONTEÚDO -->
    <section class="bg-white py-16">
        <div class="mx-auto max-w-3xl px-4 md:px-8">
            <article class="space-y-10">
                <Reveal v-for="(section, i) in sections" :key="section.title" :delay="Math.min(i * 40, 200)">
                    <section>
                        <h2 class="font-display text-xl font-semibold text-zinc-900 md:text-2xl">{{ section.title }}</h2>
                        <p v-for="paragraph in section.body" :key="paragraph" class="mt-3 text-base leading-relaxed text-zinc-600">
                            {{ paragraph }}
                        </p>
                        <ul v-if="section.items.length" class="mt-4 space-y-2">
                            <li v-for="item in section.items" :key="item" class="flex gap-3 text-base leading-relaxed text-zinc-600">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-2" />
                                <span>{{ item }}</span>
                            </li>
                        </ul>
                    </section>
                </Reveal>
            </article>
        </div>
    </section>

    <!-- CONTATO -->
    <section class="bg-zinc-50 py-16">
        <div class="mx-auto max-w-3xl px-4 md:px-8">
            <div class="rounded-2xl border border-zinc-200 bg-white p-8 shadow-sm">
                <h2 class="font-display text-xl font-semibold text-zinc-900">{{ contactTitle }}</h2>
                <p class="mt-3 text-base leading-relaxed text-zinc-600">{{ contactDescription }}</p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a
                        :href="`mailto:${email}`"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:shadow-lg"
                    >
                        <Mail class="h-4 w-4" /> {{ email }}
                    </a>
                    <Link
                        :href="relatedHref"
                        class="inline-flex items-center gap-2 rounded-lg border border-zinc-300 px-5 py-2.5 text-sm font-semibold text-zinc-700 transition hover:border-zinc-400 hover:bg-zinc-50"
                    >
                        {{ relatedLabel }} <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
