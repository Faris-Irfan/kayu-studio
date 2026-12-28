<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { useShopI18n } from '@/composables/useShopI18n';

const props = withDefaults(
    defineProps<{ compact?: boolean }>(),
    { compact: false },
);

const { locale } = useShopI18n();

const languages = [
    { code: 'ms', label: 'BM', title: 'Bahasa Melayu' },
    { code: 'en', label: 'EN', title: 'English' },
];

function switchLanguage(code: string) {
    if (code === locale.value) {
        return;
    }

    router.post('/locale', { locale: code }, { preserveScroll: true });
}
</script>

<template>
    <div
        class="inline-flex items-center rounded-full border border-[#2A2520]/15 bg-white p-1"
        role="group"
        aria-label="Language / Bahasa"
    >
        <button
            v-for="lang in languages"
            :key="lang.code"
            type="button"
            :title="lang.title"
            :aria-pressed="locale === lang.code"
            @click="switchLanguage(lang.code)"
            :class="[
                'rounded-full text-[11px] font-semibold tracking-wide transition-all',
                props.compact ? 'px-2.5 py-1' : 'px-3 py-1.5',
                locale === lang.code
                    ? 'bg-[#2A2520] text-[#FAF7F2]'
                    : 'text-[#7A746C] hover:text-[#2A2520]',
            ]"
        >
            {{ lang.label }}
        </button>
    </div>
</template>
