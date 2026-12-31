<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import LanguageSwitcher from '@/components/LanguageSwitcher.vue';
import { useShopI18n } from '@/composables/useShopI18n';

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
    bicycle: Bicycle;
    related: Bicycle[];
}>();

const page = usePage();
const { t } = useShopI18n();

const flashSuccess = computed(() => {
    const flash = page.props.flash as { order_success?: string } | undefined;
    return flash?.order_success;
});

const form = useForm({
    customer_name: '',
    customer_phone: '',
    customer_email: '',
    notes: '',
    quantity: 1,
});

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

const totalPrice = computed(() => {
    const n = typeof props.bicycle.price === 'string' ? parseFloat(props.bicycle.price) : props.bicycle.price;
    return formatPrice(n * form.quantity);
});

function submit() {
    form.post(`/basikal/${props.bicycle.id}/order`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('notes');
            form.quantity = 1;
        },
    });
}

function decrement() {
    if (form.quantity > 1) form.quantity--;
}
function increment() {
    if (form.quantity < Math.min(10, props.bicycle.stock)) form.quantity++;
}
</script>

<template>
    <Head :title="bicycle.name">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap"
            rel="stylesheet"
        />
    </Head>

    <div class="shop-root min-h-screen bg-[#FAF7F2] text-[#2A2520]">
        <!-- Header -->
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
                <div class="flex items-center gap-4">
                    <LanguageSwitcher compact />
                    <a
                        v-if="!$page.props.auth?.user"
                        href="/#log-masuk"
                        class="hidden rounded-full border border-[#2A2520]/20 px-4 py-2 text-[13px] font-semibold text-[#2A2520] transition-colors hover:border-[#2F6F4E] hover:text-[#2F6F4E] sm:inline-flex"
                    >
                        {{ t('nav.login') }}
                    </a>
                    <Link
                        v-else
                        href="/dashboard"
                        class="hidden rounded-full border border-[#2A2520]/20 px-4 py-2 text-[13px] font-semibold text-[#2A2520] transition-colors hover:border-[#2F6F4E] hover:text-[#2F6F4E] sm:inline-flex"
                    >
                        {{ t('nav.dashboard') }}
                    </Link>
                    <Link href="/" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#5A5550] transition-colors hover:text-[#2F6F4E]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                        <span class="hidden sm:inline">{{ t('nav.back') }}</span>
                    </Link>
                </div>
            </div>
        </header>

        <!-- Success banner -->
        <div v-if="flashSuccess" class="border-b border-[#2F6F4E]/20 bg-[#EDF5F0] px-5 py-4">
            <div class="mx-auto flex max-w-7xl items-start gap-3 text-[#2F5E42]">
                <span class="mt-0.5 flex h-6 w-6 flex-none items-center justify-center rounded-full bg-[#2F6F4E] text-white">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                <div>
                    <p class="font-semibold text-[15px]">{{ t('detail.success_title') }}</p>
                    <p class="mt-0.5 text-[14px] text-[#3E6A55]">{{ flashSuccess }}</p>
                </div>
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-12">
            <!-- Breadcrumb -->
            <nav class="mb-8 flex items-center gap-2 text-[12px] text-[#7A746C]">
                <Link href="/" class="hover:text-[#2F6F4E] transition-colors">{{ t('nav.collection') }}</Link>
                <span class="text-[#CFC9C0]">/</span>
                <span class="text-[#7A746C]">{{ categoryLabel(bicycle.category) }}</span>
                <span class="text-[#CFC9C0]">/</span>
                <span class="text-[#2A2520] font-medium">{{ bicycle.name }}</span>
            </nav>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-14">
                <!-- Image column -->
                <div class="lg:col-span-7">
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[6px] bg-[#EAE4D9]">
                        <img
                            :src="bicycle.image_url"
                            :alt="bicycle.name"
                            class="h-full w-full object-cover"
                            style="filter: saturate(0.75) brightness(0.98);"
                        />
                        <div class="absolute top-5 left-5 flex flex-wrap gap-2">
                            <span class="rounded-full bg-[#FAF7F2]/95 px-4 py-2 text-[11px] font-semibold tracking-[0.12em] text-[#5A5550] uppercase backdrop-blur">
                                {{ categoryLabel(bicycle.category) }}
                            </span>
                            <span
                                v-if="bicycle.featured"
                                class="rounded-full bg-[#C76B2A] px-4 py-2 text-[11px] font-semibold tracking-[0.12em] text-white uppercase"
                            >
                                {{ t('collection.featured') }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-5 grid grid-cols-3 gap-4 border-t border-[#2A2520]/10 pt-5 text-center">
                        <div>
                            <p class="text-[11px] tracking-[0.14em] text-[#8A857E] uppercase">{{ t('detail.brand_label') }}</p>
                            <p class="font-display mt-1 text-[17px] font-semibold text-[#2A2520]">{{ bicycle.brand }}</p>
                        </div>
                        <div class="border-x border-[#2A2520]/10">
                            <p class="text-[11px] tracking-[0.14em] text-[#8A857E] uppercase">{{ t('detail.category_label') }}</p>
                            <p class="font-display mt-1 text-[17px] font-semibold text-[#2A2520]">{{ categoryLabel(bicycle.category) }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] tracking-[0.14em] text-[#8A857E] uppercase">{{ t('detail.stock_label') }}</p>
                            <p class="font-display mt-1 text-[17px] font-semibold" :class="bicycle.stock > 0 ? 'text-[#2F6F4E]' : 'text-[#B05A5A]'">
                                {{ bicycle.stock > 0 ? t('detail.stock_unit', { count: bicycle.stock }) : t('detail.sold_out') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Details / order column -->
                <div class="lg:col-span-5">
                    <p class="text-[12px] font-semibold tracking-[0.2em] text-[#8A857E] uppercase">{{ bicycle.brand }}</p>
                    <h1 class="font-display mt-3 text-[clamp(2rem,4vw,3.2rem)] leading-[1.05] font-bold tracking-tight text-[#2A2520]">
                        {{ bicycle.name }}
                    </h1>
                    <p class="font-display mt-5 text-[2rem] font-semibold text-[#2F6F4E]">
                        {{ formatPrice(bicycle.price) }}
                    </p>

                    <div class="mt-6 border-y border-[#2A2520]/10 py-6">
                        <p class="text-[15px] leading-[1.85] text-[#5A5650]">
                            {{ bicycle.description }}
                        </p>
                    </div>

                    <ul class="mt-6 space-y-3 text-[13px] text-[#5A5650]">
                        <li v-for="(benefit, index) in ['benefit1', 'benefit2', 'benefit3']" :key="benefit" class="flex items-center gap-3">
                            <span class="flex h-7 w-7 flex-none items-center justify-center rounded-full bg-[#2F6F4E]/10 text-[#2F6F4E]">
                                <svg v-if="index === 0" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                <svg v-else-if="index === 1" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V7l-8-4-8 4v5c0 6 8 10 8 10z"/></svg>
                                <svg v-else class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <span>{{ t(`detail.${benefit}`) }}</span>
                        </li>
                    </ul>

                    <!-- Order form -->
                    <div class="mt-10 rounded-xl border border-[#2A2520]/10 bg-white p-6 sm:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-display text-[1.4rem] font-semibold text-[#2A2520]">{{ t('detail.order_title') }}</p>
                                <p class="mt-1 text-[13px] leading-relaxed text-[#6A665F]">{{ t('detail.order_subtitle') }}</p>
                            </div>
                            <span class="rounded-full bg-[#F3EEE6] px-3 py-1 text-[10px] font-semibold tracking-[0.12em] text-[#7A746C] uppercase whitespace-nowrap">{{ t('detail.no_online') }}</span>
                        </div>

                        <div v-if="bicycle.stock <= 0" class="mt-6 rounded-lg bg-[#FBF3F2] px-4 py-4 text-[14px] text-[#8A4A4A]">
                            {{ t('detail.out_of_stock') }}
                        </div>

                        <form v-else class="mt-6 space-y-4" @submit.prevent="submit">
                            <div>
                                <label for="customer_name" class="mb-1.5 block text-[13px] font-medium text-[#3D3935]">{{ t('detail.name') }} <span class="text-[#C76B2A]">*</span></label>
                                <input
                                    id="customer_name"
                                    v-model="form.customer_name"
                                    type="text"
                                    required
                                    autocomplete="name"
                                    :placeholder="t('detail.name_placeholder')"
                                    class="w-full rounded-lg border border-[#2A2520]/15 bg-[#FAFAF8] px-4 py-3 text-[14px] text-[#2A2520] placeholder:text-[#A8A29A] outline-none transition focus:border-[#2F6F4E] focus:ring-2 focus:ring-[#2F6F4E]/10"
                                />
                                <p v-if="form.errors.customer_name" class="mt-1.5 text-[12px] text-[#B05050]">{{ form.errors.customer_name }}</p>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="customer_phone" class="mb-1.5 block text-[13px] font-medium text-[#3D3935]">{{ t('detail.phone') }} <span class="text-[#C76B2A]">*</span></label>
                                    <input
                                        id="customer_phone"
                                        v-model="form.customer_phone"
                                        type="tel"
                                        required
                                        autocomplete="tel"
                                        :placeholder="t('detail.phone_placeholder')"
                                        class="w-full rounded-lg border border-[#2A2520]/15 bg-[#FAFAF8] px-4 py-3 text-[14px] text-[#2A2520] placeholder:text-[#A8A29A] outline-none transition focus:border-[#2F6F4E] focus:ring-2 focus:ring-[#2F6F4E]/10"
                                    />
                                    <p v-if="form.errors.customer_phone" class="mt-1.5 text-[12px] text-[#B05050]">{{ form.errors.customer_phone }}</p>
                                </div>
                                <div>
                                    <label for="customer_email" class="mb-1.5 block text-[13px] font-medium text-[#3D3935]">{{ t('detail.email') }} <span class="text-[#9A9590]">{{ t('detail.email_optional') }}</span></label>
                                    <input
                                        id="customer_email"
                                        v-model="form.customer_email"
                                        type="email"
                                        autocomplete="email"
                                        :placeholder="t('detail.email_placeholder')"
                                        class="w-full rounded-lg border border-[#2A2520]/15 bg-[#FAFAF8] px-4 py-3 text-[14px] text-[#2A2520] placeholder:text-[#A8A29A] outline-none transition focus:border-[#2F6F4E] focus:ring-2 focus:ring-[#2F6F4E]/10"
                                    />
                                    <p v-if="form.errors.customer_email" class="mt-1.5 text-[12px] text-[#B05050]">{{ form.errors.customer_email }}</p>
                                </div>
                            </div>

                            <div>
                                <label for="quantity" class="mb-1.5 block text-[13px] font-medium text-[#3D3935]">{{ t('detail.quantity') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="inline-flex items-center rounded-lg border border-[#2A2520]/15 bg-[#FAFAF8]">
                                        <button type="button" @click="decrement" class="px-4 py-3 text-[#5A5550] hover:text-[#2A2520] disabled:opacity-40" :disabled="form.quantity <= 1" :aria-label="t('detail.decrease_qty')">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14"/></svg>
                                        </button>
                                        <span class="w-10 text-center text-[15px] font-medium tabular-nums text-[#2A2520]">{{ form.quantity }}</span>
                                        <button type="button" @click="increment" class="px-4 py-3 text-[#5A5550] hover:text-[#2A2520] disabled:opacity-40" :disabled="form.quantity >= Math.min(10, bicycle.stock)" :aria-label="t('detail.increase_qty')">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
                                        </button>
                                    </div>
                                    <span class="text-[12px] text-[#7A746C]">{{ t('detail.max_units', { count: Math.min(10, bicycle.stock) }) }}</span>
                                </div>
                                <p v-if="form.errors.quantity" class="mt-1.5 text-[12px] text-[#B05050]">{{ form.errors.quantity }}</p>
                            </div>

                            <div>
                                <label for="notes" class="mb-1.5 block text-[13px] font-medium text-[#3D3935]">{{ t('detail.notes') }} <span class="text-[#9A9590]">{{ t('detail.email_optional') }}</span></label>
                                <textarea
                                    id="notes"
                                    v-model="form.notes"
                                    rows="3"
                                    :placeholder="t('detail.notes_placeholder')"
                                    class="w-full rounded-lg border border-[#2A2520]/15 bg-[#FAFAF8] px-4 py-3 text-[14px] text-[#2A2520] placeholder:text-[#A8A29A] outline-none transition focus:border-[#2F6F4E] focus:ring-2 focus:ring-[#2F6F4E]/10 resize-none"
                                ></textarea>
                                <p v-if="form.errors.notes" class="mt-1.5 text-[12px] text-[#B05050]">{{ form.errors.notes }}</p>
                            </div>

                            <div class="flex items-center justify-between gap-4 border-t border-[#2A2520]/10 pt-5">
                                <div>
                                    <p class="text-[11px] tracking-[0.14em] text-[#8A857E] uppercase">{{ t('detail.total') }}</p>
                                    <p class="font-display mt-1 text-2xl font-semibold text-[#2A2520]">{{ totalPrice }}</p>
                                </div>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center gap-2 rounded-full bg-[#2F6F4E] px-7 py-3.5 text-[14px] font-semibold text-[#FAF7F2] transition-colors hover:bg-[#24543C] disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <span>{{ form.processing ? t('detail.submitting') : t('detail.submit') }}</span>
                                    <svg v-if="!form.processing" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </button>
                            </div>
                            <p class="text-[11px] leading-relaxed text-[#8A857E]">
                                {{ t('detail.consent') }}
                            </p>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Related -->
            <section v-if="related.length > 0" class="mt-20 border-t border-[#2A2520]/10 pt-14">
                <div class="flex items-end justify-between gap-6">
                    <div>
                        <p class="text-[12px] font-semibold tracking-[0.22em] text-[#C76B2A] uppercase">{{ t('detail.related_eyebrow') }}</p>
                        <h2 class="font-display mt-3 text-[clamp(1.8rem,3vw,2.6rem)] font-bold tracking-tight text-[#2A2520]">{{ t('detail.related_title') }}</h2>
                    </div>
                    <Link href="/" class="hidden items-center gap-2 text-[13px] font-medium text-[#5A5550] underline decoration-[#2A2520]/20 underline-offset-4 hover:text-[#2F6F4E] sm:inline-flex">
                        {{ t('detail.view_all') }}
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </Link>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="bike in related" :key="bike.id" class="group">
                        <Link :href="`/basikal/${bike.id}`" class="block">
                            <div class="relative aspect-[4/5] overflow-hidden rounded-[6px] bg-[#EAE4D9]">
                                <img
                                    :src="bike.image_url"
                                    :alt="bike.name"
                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                                    style="filter: saturate(0.72) brightness(0.98);"
                                    loading="lazy"
                                />
                                <div class="absolute top-4 left-4">
                                    <span class="rounded-full bg-[#FAF7F2]/95 px-3 py-1.5 text-[10px] font-semibold tracking-[0.12em] text-[#5A5550] uppercase backdrop-blur">
                                        {{ categoryLabel(bike.category) }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-4 flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-[11px] font-medium tracking-[0.14em] text-[#8A857E] uppercase">{{ bike.brand }}</p>
                                    <h3 class="font-display mt-1.5 text-[1.25rem] font-semibold tracking-tight text-[#2A2520] group-hover:text-[#2F6F4E] transition-colors">{{ bike.name }}</h3>
                                </div>
                                <p class="font-display mt-1 text-[1.1rem] font-semibold text-[#2A2520] whitespace-nowrap">{{ formatPrice(bike.price) }}</p>
                            </div>
                        </Link>
                    </article>
                </div>
            </section>
        </main>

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
</style>
