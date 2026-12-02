import {
    Brain,
    Database,
    Globe,
    GraduationCap,
    Headset,
    Instagram,
    LayoutTemplate,
    MessageCircle,
    Network,
    Send,
    ShoppingCart,
    Sparkles,
    Workflow,
} from 'lucide-vue-next';
import type { Component } from 'vue';

/**
 * Ícones das soluções do catálogo (SiteCatalog::services), pelo nome enviado pelo backend.
 */
const serviceIcons: Record<string, Component> = {
    Brain,
    Database,
    Globe,
    GraduationCap,
    Headset,
    Instagram,
    LayoutTemplate,
    MessageCircle,
    Network,
    Send,
    ShoppingCart,
    Workflow,
};

export function serviceIcon(name: string): Component {
    return serviceIcons[name] ?? Sparkles;
}
