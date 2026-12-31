<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { useShopI18n } from '@/composables/useShopI18n';
import { store as loginStore } from '@/routes/login';
import { request as passwordRequest } from '@/routes/password';
import { register } from '@/routes';

type Bicycle = {
    id: number;
    name: string;
    brand: string;
    category: string;
    price: string | number;
    description: string;
    image_url: string;
    accent_color: string;
    stock: number;
    featured: boolean;
};

const props = defineProps<{
    bicycles: Bicycle[];
    categories: string[];
    canResetPassword?: boolean;
}>();

const page = usePage();
const { t } = useShopI18n();

const flashSuccess = computed(() => {
    const flash = page.props.flash as { order_success?: string } | undefined;
    return flash?.order_success;
});

const currentUser = computed(() => (page.props.auth as { user?: { name: string } | null } | undefined)?.user ?? null);

const activeCategory = ref<string>('semua');
const search = ref('');

const filteredBicycles = computed(() => {
    return props.bicycles.filter((bike) => {
        const matchCategory =
            activeCategory.value === 'semua' || bike.category === activeCategory.value;
        const q = search.value.trim().toLowerCase();
        const matchSearch =
            !q ||
            bike.name.toLowerCase().includes(q) ||
            bike.brand.toLowerCase().includes(q) ||
            categoryLabel(bike.category).toLowerCase().includes(q);
        return matchCategory && matchSearch;
    });
});

const featured = computed(() => props.bicycles.find((b) => b.featured) ?? props.bicycles[0]);

function formatPrice(price: string | number): string {
    const n = typeof price === 'string' ? parseFloat(price) : price;
    return new Intl.NumberFormat('ms-MY', {
        style: 'currency',
        currency: 'MYR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(n);
}

function categoryLabel(cat: string): string {
    return t(`collection.category.${cat}`);
}

function scrollToKoleksi() {
    document.getElementById('koleksi')?.scrollIntoView({ behavior: 'smooth' });
}
</script>

<template>
    <Head :title="t('title')">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap"
            rel="stylesheet"
        />
    </Head>

    <div class="shop-root min-h-screen bg-[#FAF7F2] text-[#2A2520]">
        <!-- Top nav -->
        <header class="sticky top-0 z-40 border-b border-[#2A2520]/10 bg-[#FAF7F2]/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <Link href="/" class="flex items-center gap-3">
                    <span class="logo-mark" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="10" cy="21" r="6.5" stroke="#2F6F4E" stroke-width="1.8"/>
                            <circle cx="24" cy="21" r="6.5" stroke="#2F6F4E" stroke-width="1.8"/>
                            <path d="M10 21L14 11H18L24 21M14 11L10 21M18 11L21 16H24" stroke="#2A2520" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="10" cy="21" r="1.5" fill="#C76B2A"/>
                            <circle cx="24" cy="21" r="1.5" fill="#C76B2A"/>
                        </svg>
                    </span>
                    <div class="leading-none">
                        <span class="font-display block text-[1.35rem] font-semibold tracking-tight text-[#2A2520]">Kayu <span class="text-[#2F6F4E]">Cycle</span></span>
                        <span class="mt-0.5 block text-[10px] font-medium tracking-[0.22em] text-[#7A746C] uppercase">{{ t('title') }}</span>
                    </div>
                </Link>
                <nav class="hidden items-center gap-8 text-[13px] font-medium text-[#5A5550] md:flex">
                    <button @click="scrollToKoleksi" class="nav-link hover:text-[#2F6F4E] transition-colors">{{ t('nav.collection') }}</button>
                    <a href="#tentang" class="nav-link hover:text-[#2F6F4E] transition-colors">{{ t('nav.about') }}</a>
                    <a href="#hubungi" class="nav-link hover:text-[#2F6F4E] transition-colors">{{ t('nav.contact') }}</a>
                </nav>
                <div class="flex items-center gap-3">
                    <LanguageSwitcher compact />
                    <a
                        v-if="!currentUser"
                        href="#log-masuk"
                        class="inline-flex rounded-full border border-[#2A2520]/20 px-4 py-2.5 text-[13px] font-semibold text-[#2A2520] transition-colors hover:border-[#2F6F4E] hover:text-[#2F6F4E] sm:px-5"
                    >
                        {{ t('nav.login') }}
                    </a>
                    <Link
                        v-else
                        href="/dashboard"
                        class="inline-flex rounded-full border border-[#2A2520]/20 px-4 py-2.5 text-[13px] font-semibold text-[#2A2520] transition-colors hover:border-[#2F6F4E] hover:text-[#2F6F4E] sm:px-5"
                    >
                        {{ t('nav.dashboard') }}
                    </Link>
                    <button
                        @click="scrollToKoleksi"
                        class="rounded-full bg-[#2F6F4E] px-5 py-2.5 text-[13px] font-semibold text-[#FAF7F2] transition-colors hover:bg-[#24543C]"
                    >
                        {{ t('nav.view_bikes') }}
                    </button>
                </div>
            </div>
        </header>

        <!-- Success banner -->
        <div v-if="flashSuccess" class="bg-[#2F6F4E] px-5 py-3 text-center text-sm text-[#F4F8F5]">
            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                {{ flashSuccess }}
            </span>
        </div>

        <!-- Hero -->
        <section class="relative overflow-hidden border-b border-[#2A2520]/10">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-end gap-10 px-5 pt-10 pb-0 sm:px-8 lg:grid-cols-12 lg:gap-6 lg:pt-16">
                <div class="relative z-10 pb-10 lg:col-span-6 lg:pb-16">
                    <p class="mb-5 flex items-center gap-3 text-[12px] font-semibold tracking-[0.25em] text-[#C76B2A] uppercase">
                        <span class="inline-block h-px w-8 bg-[#C76B2A]"></span>
                        {{ t('hero.eyebrow') }}
                    </p>
                    <h1 class="font-display text-[clamp(2.4rem,6vw,4.6rem)] leading-[0.95] font-bold tracking-tight text-[#2A2520]">
                        {{ t('hero.line1') }}
                        <span class="relative inline-block text-[#2F6F4E]">
                            {{ t('hero.line2') }}
                            <svg class="absolute -bottom-1 left-0 w-full" height="10" viewBox="0 0 200 10" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M1 7C40 2 80 2 120 5C150 7 180 6 199 3" stroke="#E8C9A0" stroke-width="3" fill="none" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>
                    <p class="mt-7 max-w-md text-[16px] leading-[1.75] text-[#5E5A54]">
                        {{ t('hero.subtitle') }}
                    </p>
                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        <button
                            @click="scrollToKoleksi"
                            class="group inline-flex items-center gap-3 rounded-full bg-[#2A2520] px-7 py-3.5 text-[14px] font-semibold text-[#FAF7F2] transition-all hover:bg-[#2F6F4E]"
                        >
                            {{ t('hero.cta') }}
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </button>
                        <div class="flex items-center gap-3 pl-2 text-[13px] text-[#6A665F]">
                            <span class="flex -space-x-1">
                                <span class="inline-block h-6 w-6 rounded-full border-2 border-[#FAF7F2] bg-[#D9D2C6]"></span>
                                <span class="inline-block h-6 w-6 rounded-full border-2 border-[#FAF7F2] bg-[#C9BFAE]"></span>
                                <span class="inline-block h-6 w-6 rounded-full border-2 border-[#FAF7F2] bg-[#B8AFA0]"></span>
                            </span>
                            <span>{{ t('hero.trust') }}</span>
                        </div>
                    </div>

                    <div class="mt-12 flex gap-10 border-t border-[#2A2520]/10 pt-8">
                        <div>
                            <p class="font-display text-3xl font-semibold text-[#2A2520]">{{ bicycles.length }}+</p>
                            <p class="mt-1 text-[12px] tracking-wide text-[#7A746C] uppercase">{{ t('hero.stat_models') }}</p>
                        </div>
                        <div>
                            <p class="font-display text-3xl font-semibold text-[#2A2520]">{{ t('hero.stat_warranty_value') }}</p>
                            <p class="mt-1 text-[12px] tracking-wide text-[#7A746C] uppercase">{{ t('hero.stat_warranty') }}</p>
                        </div>
                        <div>
                            <p class="font-display text-3xl font-semibold text-[#2A2520]">{{ t('hero.stat_service_value') }}</p>
                            <p class="mt-1 text-[12px] tracking-wide text-[#7A746C] uppercase">{{ t('hero.stat_service') }}</p>
                        </div>
                    </div>
                </div>

                <div class="relative lg:col-span-6">
                    <div class="relative mx-auto aspect-[4/5] w-full max-w-[560px] overflow-hidden rounded-t-[220px] rounded-b-[8px] bg-[#EAE4D9] lg:ml-auto">
                        <img
                            src="https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?q=80&w=1200&auto=format&fit=crop"
                            alt="Kayu Cycle"
                            class="h-full w-full object-cover object-center mix-blend-multiply"
                            style="filter: saturate(0.75) contrast(1.02) brightness(1.02);"
                        />
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#FAF7F2]/40 via-transparent to-transparent"></div>
                        <div v-if="featured" class="absolute bottom-6 left-6 rounded-lg bg-[#FAF7F2]/95 px-5 py-4 shadow-[0_8px_30px_rgba(42,37,32,0.08)] backdrop-blur">
                            <p class="text-[10px] font-semibold tracking-[0.18em] text-[#7A746C] uppercase">{{ t('hero.featured_eyebrow') }}</p>
                            <p class="font-display mt-1 text-xl font-semibold text-[#2A2520]">{{ featured.name }}</p>
                            <p class="mt-1 text-sm font-medium text-[#2F6F4E]">{{ formatPrice(featured.price) }}</p>
                        </div>
                    </div>
                    <!-- decorative wheel -->
                    <div class="pointer-events-none absolute -top-6 -right-10 hidden text-[#D8D1C4] lg:block" aria-hidden="true">
                        <svg width="220" height="220" viewBox="0 0 220 220" fill="none" class="animate-spin-slow">
                            <circle cx="110" cy="110" r="90" stroke="currentColor" stroke-width="1"/>
                            <circle cx="110" cy="110" r="70" stroke="currentColor" stroke-width="0.5"/>
                            <circle cx="110" cy="110" r="6" stroke="currentColor" stroke-width="1"/>
                            <line x1="110" y1="20" x2="110" y2="200" stroke="currentColor" stroke-width="0.5"/>
                            <line x1="20" y1="110" x2="200" y2="110" stroke="currentColor" stroke-width="0.5"/>
                            <line x1="46" y1="46" x2="174" y2="174" stroke="currentColor" stroke-width="0.5"/>
                            <line x1="174" y1="46" x2="46" y2="174" stroke="currentColor" stroke-width="0.5"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- Value props -->
        <section class="border-b border-[#2A2520]/10 bg-[#F3EEE6]">
            <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-[#2A2520]/10 sm:grid-cols-3 sm:divide-x sm:divide-y-0 px-5 sm:px-8">
                <div class="flex gap-4 py-7 sm:pr-8">
                    <div class="mt-0.5 flex h-10 w-10 flex-none items-center justify-center rounded-full bg-[#2F6F4E]/10 text-[#2F6F4E]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    </div>
                    <div>
                        <p class="font-display text-[17px] font-semibold text-[#2A2520]">{{ t('value.serviced_title') }}</p>
                        <p class="mt-1 text-[13px] leading-relaxed text-[#6A665F]">{{ t('value.serviced_desc') }}</p>
                    </div>
                </div>
                <div class="flex gap-4 py-7 sm:px-8">
                    <div class="mt-0.5 flex h-10 w-10 flex-none items-center justify-center rounded-full bg-[#C76B2A]/10 text-[#C76B2A]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 22s8-4 8-10V7l-8-4-8 4v5c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <div>
                        <p class="font-display text-[17px] font-semibold text-[#2A2520]">{{ t('value.warranty_title') }}</p>
                        <p class="mt-1 text-[13px] leading-relaxed text-[#6A665F]">{{ t('value.warranty_desc') }}</p>
                    </div>
                </div>
                <div class="flex gap-4 py-7 sm:pl-8">
                    <div class="mt-0.5 flex h-10 w-10 flex-none items-center justify-center rounded-full bg-[#1F5F8B]/10 text-[#1F5F8B]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </div>
                    <div>
                        <p class="font-display text-[17px] font-semibold text-[#2A2520]">{{ t('value.advice_title') }}</p>
                        <p class="mt-1 text-[13px] leading-relaxed text-[#6A665F]">{{ t('value.advice_desc') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Collection -->
        <section id="koleksi" class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-[12px] font-semibold tracking-[0.22em] text-[#C76B2A] uppercase">{{ t('collection.eyebrow') }}</p>
                    <h2 class="font-display mt-3 text-[clamp(2rem,4vw,3.2rem)] leading-[1.05] font-bold tracking-tight text-[#2A2520]">
                        {{ t('collection.title_a') }} <span class="text-[#2F6F4E]">{{ t('collection.title_b') }}</span> {{ t('collection.title_c') }}
                    </h2>
                    <p class="mt-4 max-w-lg text-[15px] leading-relaxed text-[#6A665F]">
                        {{ t('collection.desc') }}
                    </p>
                </div>
                <div class="w-full md:w-72">
                    <label class="sr-only" for="carian">{{ t('collection.search') }}</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-[#8A857E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input
                            id="carian"
                            v-model="search"
                            type="text"
                            :placeholder="t('collection.search')"
                            class="w-full rounded-full border border-[#2A2520]/15 bg-white py-3 pr-5 pl-11 text-[14px] text-[#2A2520] placeholder:text-[#A09A92] outline-none transition focus:border-[#2F6F4E] focus:ring-2 focus:ring-[#2F6F4E]/10"
                        />
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-10 flex flex-wrap items-center gap-2">
                <button
                    @click="activeCategory = 'semua'"
                    :class="[
                        'rounded-full px-5 py-2.5 text-[13px] font-medium transition-all',
                        activeCategory === 'semua'
                            ? 'bg-[#2A2520] text-[#FAF7F2]'
                            : 'bg-white text-[#5A5550] ring-1 ring-[#2A2520]/10 hover:ring-[#2A2520]/30',
                    ]"
                >
                    {{ t('collection.all') }}
                    <span class="ml-1.5 opacity-60">{{ bicycles.length }}</span>
                </button>
                <button
                    v-for="cat in categories"
                    :key="cat"
                    @click="activeCategory = cat"
                    :class="[
                        'rounded-full px-5 py-2.5 text-[13px] font-medium transition-all',
                        activeCategory === cat
                            ? 'bg-[#2A2520] text-[#FAF7F2]'
                            : 'bg-white text-[#5A5550] ring-1 ring-[#2A2520]/10 hover:ring-[#2A2520]/30',
                    ]"
                >
                    {{ categoryLabel(cat) }}
                </button>
            </div>

            <!-- Grid -->
            <div class="mt-10 grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="bike in filteredBicycles"
                    :key="bike.id"
                    class="group"
                >
                    <Link :href="`/basikal/${bike.id}`" class="block">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-[6px] bg-[#EAE4D9]">
                            <img
                                :src="bike.image_url"
                                :alt="bike.name"
                                class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                                style="filter: saturate(0.72) brightness(0.98);"
                                loading="lazy"
                            />
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#2A2520]/25 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

                            <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                <span class="rounded-full bg-[#FAF7F2]/95 px-3 py-1.5 text-[10px] font-semibold tracking-[0.12em] text-[#5A5550] uppercase backdrop-blur">
                                    {{ categoryLabel(bike.category) }}
                                </span>
                                <span
                                    v-if="bike.featured"
                                    class="rounded-full bg-[#C76B2A] px-3 py-1.5 text-[10px] font-semibold tracking-[0.12em] text-white uppercase"
                                >
                                    {{ t('collection.featured') }}
                                </span>
                            </div>

                            <div class="absolute bottom-4 left-4">
                                <span
                                    v-if="bike.stock > 0"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-medium text-[#3F6A4A] backdrop-blur"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#4A8A5A]"></span>
                                    {{ t('collection.available', { count: bike.stock }) }}
                                </span>
                                <span
                                    v-else
                                    class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-medium text-[#9A5A5A] backdrop-blur"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#C47A7A]"></span>
                                    {{ t('collection.out_of_stock') }}
                                </span>
                            </div>

                            <div class="absolute right-4 bottom-4 translate-y-2 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#FAF7F2] text-[#2A2520] shadow-lg">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M7 17 17 7M7 7h10v10"/></svg>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-medium tracking-[0.14em] text-[#8A857E] uppercase">{{ bike.brand }}</p>
                                <h3 class="font-display mt-1.5 text-[1.35rem] leading-tight font-semibold tracking-tight text-[#2A2520] group-hover:text-[#2F6F4E] transition-colors">
                                    {{ bike.name }}
                                </h3>
                            </div>
                            <p class="mt-1 font-display text-[1.2rem] font-semibold whitespace-nowrap text-[#2A2520]">
                                {{ formatPrice(bike.price) }}
                            </p>
                        </div>
                        <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-[#6F6A64]">
                            {{ bike.description }}
                        </p>
                    </Link>
                </article>
            </div>

            <div v-if="filteredBicycles.length === 0" class="mt-16 rounded-xl border border-dashed border-[#2A2520]/20 bg-white/50 px-8 py-16 text-center">
                <p class="font-display text-2xl font-semibold text-[#2A2520]">{{ t('collection.empty_title') }}</p>
                <p class="mt-2 text-[14px] text-[#6A665F]">{{ t('collection.empty_desc') }}</p>
                <button
                    @click="activeCategory = 'semua'; search = ''"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#2A2520] px-5 py-2.5 text-[13px] font-semibold text-[#FAF7F2] hover:bg-[#2F6F4E]"
                >
                    {{ t('collection.reset') }}
                </button>
            </div>
        </section>

        <!-- About / banner -->
        <section id="tentang" class="border-y border-[#2A2520]/10 bg-[#2F4A3A] text-[#F4F1EB]">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:py-20">
                <div class="relative">
                    <div class="aspect-[5/4] overflow-hidden rounded-[6px] bg-[#244033]">
                        <img
                            src="https://images.unsplash.com/photo-1534787238916-9ba6764efd4f?q=80&w=1200&auto=format&fit=crop"
                            alt="Kayu Cycle"
                            class="h-full w-full object-cover"
                            style="filter: saturate(0.35) brightness(0.9) sepia(0.15);"
                            loading="lazy"
                        />
                    </div>
                    <div class="absolute -bottom-5 -right-3 hidden rounded-lg bg-[#FAF7F2] px-6 py-5 text-[#2A2520] shadow-xl sm:block sm:-right-5">
                        <p class="font-display text-3xl font-bold text-[#2F6F4E]">500+</p>
                        <p class="mt-1 text-[12px] tracking-wide text-[#6A665F] uppercase">{{ t('about.stat') }}</p>
                    </div>
                </div>
                <div class="lg:pl-8">
                    <p class="text-[12px] font-semibold tracking-[0.22em] text-[#D4C4A0] uppercase">{{ t('about.eyebrow') }}</p>
                    <h2 class="font-display mt-4 text-[clamp(2rem,4vw,3rem)] leading-[1.1] font-bold tracking-tight text-[#F7F4EE]">
                        {{ t('about.title') }}
                    </h2>
                    <p class="mt-6 max-w-lg text-[15px] leading-[1.85] text-[#D8DCD6]">
                        {{ t('about.desc') }}
                    </p>
                    <ul class="mt-8 space-y-4 text-[14px] text-[#E6E8E3]">
                        <li v-for="bullet in ['bullet1', 'bullet2', 'bullet3']" :key="bullet" class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-[#D4C4A0]/20 text-[#E8D9B8]">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span>{{ t(`about.${bullet}`) }}</span>
                        </li>
                    </ul>
                    <a href="#hubungi" class="mt-10 inline-flex items-center gap-3 text-[14px] font-semibold text-[#F0E6D2] underline decoration-[#D4C4A0]/40 underline-offset-8 transition hover:decoration-[#F0E6D2]">
                        {{ t('about.cta') }}
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Contact / CTA -->
        <section id="hubungi" class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="text-[12px] font-semibold tracking-[0.22em] text-[#C76B2A] uppercase">{{ t('contact.eyebrow') }}</p>
                    <h2 class="font-display mt-3 text-[clamp(1.8rem,3.5vw,2.8rem)] leading-[1.1] font-bold tracking-tight text-[#2A2520]">
                        {{ t('contact.title') }}
                    </h2>
                    <p class="mt-5 max-w-md text-[15px] leading-[1.8] text-[#6A665F]">
                        {{ t('contact.desc') }}
                    </p>
                </div>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 lg:col-span-7">
                    <div class="rounded-lg border border-[#2A2520]/10 bg-white p-6">
                        <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8A857E] uppercase">{{ t('contact.address_label') }}</p>
                        <p class="font-display mt-3 text-lg font-semibold text-[#2A2520]">{{ t('contact.address_title') }}</p>
                        <p class="mt-2 text-[14px] leading-relaxed text-[#5E5A54] whitespace-pre-line">{{ t('contact.address') }}</p>
                    </div>
                    <div class="rounded-lg border border-[#2A2520]/10 bg-white p-6">
                        <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8A857E] uppercase">{{ t('contact.hours_label') }}</p>
                        <p class="font-display mt-3 text-lg font-semibold text-[#2A2520]">{{ t('contact.hours_title') }}</p>
                        <p class="mt-2 text-[14px] leading-relaxed text-[#5E5A54] whitespace-pre-line">{{ t('contact.hours') }}</p>
                        <p class="mt-1 text-[13px] text-[#8A857E]">{{ t('contact.closed') }}</p>
                    </div>
                    <div class="rounded-lg border border-[#2A2520]/10 bg-white p-6">
                        <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8A857E] uppercase">{{ t('contact.contact_label') }}</p>
                        <p class="font-display mt-3 text-lg font-semibold text-[#2A2520]">{{ t('contact.contact_title') }}</p>
                        <p class="mt-2 text-[14px] leading-relaxed text-[#5E5A54]">
                            <a href="tel:+60123456789" class="text-[#2F6F4E] underline decoration-[#2F6F4E]/30 underline-offset-4 hover:decoration-[#2F6F4E]">+60 12-345 6789</a><br/>
                            <a href="mailto:hello@kayucycle.my" class="text-[#2F6F4E] underline decoration-[#2F6F4E]/30 underline-offset-4 hover:decoration-[#2F6F4E]">hello@kayucycle.my</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Login / Sign in -->
        <section id="log-masuk" class="border-t border-[#2A2520]/10 bg-[#F3EEE6]">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-5 py-16 sm:px-8 lg:grid-cols-12 lg:items-start lg:py-20">
                <div class="lg:col-span-5">
                    <p class="text-[12px] font-semibold tracking-[0.22em] text-[#C76B2A] uppercase">{{ t('login.eyebrow') }}</p>
                    <h2 class="font-display mt-3 text-[clamp(1.8rem,3.5vw,2.8rem)] leading-[1.1] font-bold tracking-tight text-[#2A2520]">
                        {{ t('login.title') }}
                    </h2>
                    <p class="mt-5 max-w-md text-[15px] leading-[1.8] text-[#6A665F]">
                        {{ t('login.desc') }}
                    </p>
                    <div class="mt-8 flex items-center gap-3 text-[13px] text-[#6A665F]">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#2F6F4E]/10 text-[#2F6F4E]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <span>{{ t('hero.trust') }}</span>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-2xl border border-[#2A2520]/10 bg-[#FAF7F2] p-6 shadow-[0_10px_40px_rgba(42,37,32,0.05)] sm:p-8">
                        <div v-if="currentUser" class="space-y-6">
                            <div class="rounded-xl border border-[#2F6F4E]/15 bg-[#EDF5F0] p-5">
                                <p class="text-[12px] font-semibold tracking-[0.14em] text-[#5F7A6A] uppercase">{{ t('login.signed_in_as') }}</p>
                                <p class="font-display mt-2 text-2xl font-semibold text-[#2A2520]">{{ currentUser.name }}</p>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <Link href="/dashboard" class="inline-flex items-center justify-center rounded-full bg-[#2F6F4E] px-6 py-3 text-[14px] font-semibold text-[#FAF7F2] transition-colors hover:bg-[#24543C]">
                                    {{ t('login.go_dashboard') }}
                                </Link>
                                <Link href="/tasks" class="inline-flex items-center justify-center rounded-full border border-[#2A2520]/20 px-6 py-3 text-[14px] font-semibold text-[#2A2520] transition-colors hover:border-[#2F6F4E] hover:text-[#2F6F4E]">
                                    {{ t('login.go_tasks') }}
                                </Link>
                            </div>
                        </div>

                        <Form
                            v-else
                            v-bind="loginStore.form()"
                            :reset-on-success="['password']"
                            v-slot="{ errors, processing }"
                            class="space-y-5"
                        >
                            <div>
                                <label for="login-email" class="mb-2 block text-[13px] font-medium text-[#3E3A35]">{{ t('login.email') }}</label>
                                <input
                                    id="login-email"
                                    type="email"
                                    name="email"
                                    required
                                    autocomplete="email"
                                    placeholder="nama@contoh.com"
                                    class="w-full rounded-xl border border-[#2A2520]/15 bg-white px-4 py-3.5 text-[15px] text-[#2A2520] placeholder:text-[#A8A29A] outline-none transition focus:border-[#2F6F4E] focus:ring-4 focus:ring-[#2F6F4E]/8"
                                />
                                <p v-if="errors.email" class="mt-2 text-[13px] text-[#B85C5C]">{{ errors.email }}</p>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between gap-4">
                                    <label for="login-password" class="block text-[13px] font-medium text-[#3E3A35]">{{ t('login.password') }}</label>
                                    <Link
                                        v-if="canResetPassword"
                                        :href="passwordRequest()"
                                        class="text-[12px] font-medium text-[#2F6F4E] underline decoration-[#2F6F4E]/30 underline-offset-4 hover:decoration-[#2F6F4E]"
                                    >
                                        {{ t('login.forgot') }}
                                    </Link>
                                </div>
                                <input
                                    id="login-password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="w-full rounded-xl border border-[#2A2520]/15 bg-white px-4 py-3.5 text-[15px] text-[#2A2520] placeholder:text-[#A8A29A] outline-none transition focus:border-[#2F6F4E] focus:ring-4 focus:ring-[#2F6F4E]/8"
                                />
                                <p v-if="errors.password" class="mt-2 text-[13px] text-[#B85C5C]">{{ errors.password }}</p>
                            </div>

                            <label for="remember" class="inline-flex items-center gap-3 text-[14px] text-[#5A5550]">
                                <input id="remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-[#2A2520]/25 text-[#2F6F4E] focus:ring-[#2F6F4E]/30" />
                                <span>{{ t('login.remember') }}</span>
                            </label>

                            <button
                                type="submit"
                                :disabled="processing"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#2A2520] px-7 py-3.5 text-[14px] font-semibold text-[#FAF7F2] transition-all hover:bg-[#2F6F4E] disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <svg v-if="processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                                <span>{{ processing ? t('login.submitting') : t('login.submit') }}</span>
                            </button>

                            <p class="pt-1 text-center text-[13px] text-[#6A665F]">
                                {{ t('login.no_account') }}
                                <Link :href="register()" class="font-medium text-[#2F6F4E] underline decoration-[#2F6F4E]/30 underline-offset-4 hover:decoration-[#2F6F4E]">{{ t('login.register') }}</Link>
                            </p>
                        </Form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-[#2A2520]/10 bg-[#F3EEE6]">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-5 py-8 sm:flex-row sm:items-center sm:px-8">
                <div class="flex items-center gap-3">
                    <span class="font-display text-lg font-semibold text-[#2A2520]">Kayu <span class="text-[#2F6F4E]">Cycle</span></span>
                    <span class="hidden h-4 w-px bg-[#2A2520]/15 sm:inline-block"></span>
                    <span class="text-[13px] text-[#7A746C]">{{ t('footer.tagline') }}</span>
                </div>
                <p class="text-[12px] text-[#8A857E]">{{ t('footer.copyright', { year: new Date().getFullYear() }) }}</p>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.shop-root {
    font-family: 'DM Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
.font-display {
    font-family: 'Fraunces', ui-serif, Georgia, serif;
}
.nav-link {
    position: relative;
}
.nav-link::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 100%;
    height: 1px;
    background: #2F6F4E;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.25s ease;
}
.nav-link:hover::after {
    transform: scaleX(1);
}
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin-slow {
    animation: spin-slow 60s linear infinite;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
