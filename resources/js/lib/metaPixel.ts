type MetaPixelStandardEvent = 'PageView' | 'Contact' | 'Lead' | 'ViewContent' | 'CompleteRegistration';

type MetaPixelParams = Record<string, string | number | boolean | null | undefined>;

declare global {
    interface Window {
        fbq?: (...args: unknown[]) => void;
    }
}

const isMetaPixelReady = (): boolean => {
    return typeof window !== 'undefined' && typeof window.fbq === 'function';
};

const cleanParams = (params: MetaPixelParams): Record<string, string | number | boolean | null> => {
    return Object.fromEntries(Object.entries(params).filter(([, value]) => value !== undefined));
};

export const trackMetaEvent = (eventName: MetaPixelStandardEvent, params: MetaPixelParams = {}): void => {
    if (!isMetaPixelReady()) {
        return;
    }

    window.fbq?.('track', eventName, cleanParams(params));
};

export const trackMetaCustomEvent = (eventName: string, params: MetaPixelParams = {}): void => {
    if (!isMetaPixelReady()) {
        return;
    }

    window.fbq?.('trackCustom', eventName, cleanParams(params));
};
