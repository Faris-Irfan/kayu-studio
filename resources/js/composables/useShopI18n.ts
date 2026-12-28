import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

type TranslationTree = Record<string, unknown>;

export function useShopI18n() {
    const page = usePage();

    const locale = computed(() => (page.props.locale as string) ?? 'ms');
    const translations = computed(
        () => (page.props.translations as TranslationTree) ?? {},
    );

    function t(
        key: string,
        replacements: Record<string, string | number> = {},
    ): string {
        const value = key.split('.').reduce<unknown>((acc, part) => {
            if (
                acc &&
                typeof acc === 'object' &&
                part in (acc as TranslationTree)
            ) {
                return (acc as TranslationTree)[part];
            }
            return undefined;
        }, translations.value);

        if (typeof value !== 'string') {
            return key;
        }

        return value.replace(/:(\w+)/g, (match, name: string) =>
            name in replacements ? String(replacements[name]) : match,
        );
    }

    return { t, locale };
}
