type GaEventParams = Record<string, string | number | boolean | null | undefined>;

type ContactMethod = 'whatsapp' | 'phone' | 'email';

declare global {
    interface Window {
        gtag?: (...args: unknown[]) => void;
    }
}

/**
 * Envia um evento ao GA4. O gtag só é carregado no domínio de produção
 * (ver app.blade.php), então em dev/SSR isto vira no-op silencioso.
 */
export const trackGaEvent = (eventName: string, params: GaEventParams = {}): void => {
    if (typeof window === 'undefined' || typeof window.gtag !== 'function') {
        return;
    }

    window.gtag(
        'event',
        eventName,
        Object.fromEntries(Object.entries(params).filter(([, value]) => value !== undefined)),
    );
};

const resolveContactMethod = (href: string): ContactMethod | null => {
    if (/^https?:\/\/(wa\.me|api\.whatsapp\.com)\//i.test(href)) {
        return 'whatsapp';
    }

    if (href.startsWith('tel:')) {
        return 'phone';
    }

    if (href.startsWith('mailto:')) {
        return 'email';
    }

    return null;
};

/**
 * Rastreia como conversão ("contact") qualquer clique em link de WhatsApp,
 * telefone ou e-mail do site — inclusive CTAs que não têm handler próprio.
 * Delegado no document para cobrir também conteúdo renderizado depois.
 */
export const registerContactClickTracking = (): void => {
    document.addEventListener(
        'click',
        (event) => {
            const link = (event.target as Element | null)?.closest?.('a[href]') as HTMLAnchorElement | null;

            if (!link) {
                return;
            }

            const method = resolveContactMethod(link.getAttribute('href') ?? '');

            if (!method) {
                return;
            }

            trackGaEvent('contact', {
                method,
                page_path: window.location.pathname,
                link_text: (link.textContent ?? '').trim().slice(0, 80) || undefined,
            });
        },
        { capture: true },
    );
};
