<script setup>
import { computed, reactive, ref } from 'vue';

const props = defineProps({
    products: { type: Array, required: true },
    categories: { type: Array, required: true },
    initialCategory: { type: String, default: 'Semua' },
    homeUrl: { type: String, required: true },
});

const selectedCategory = ref(props.initialCategory);
const searchQuery = ref('');
const sortBy = ref('default');

const selectedColors = reactive(
    Object.fromEntries(props.products.map((p) => [p.id, p.colors?.[0]?.name || '']))
);

const filteredProducts = computed(() => {
    const query = searchQuery.value.trim().toLowerCase();

    const list = props.products.filter((product) => {
        const matchesCategory =
            selectedCategory.value === 'Semua' || product.category === selectedCategory.value;
        const matchesQuery =
            !query ||
            product.name.toLowerCase().includes(query) ||
            product.description.toLowerCase().includes(query) ||
            product.category.toLowerCase().includes(query);

        return matchesCategory && matchesQuery;
    });

    if (sortBy.value === 'price-asc') {
        return [...list].sort((a, b) => a.price - b.price);
    }
    if (sortBy.value === 'price-desc') {
        return [...list].sort((a, b) => b.price - a.price);
    }
    return list;
});

function selectColor(productId, colorName) {
    selectedColors[productId] = colorName;
}

function resetFilters() {
    selectedCategory.value = 'Semua';
    searchQuery.value = '';
    sortBy.value = 'default';
}
</script>

<template>
    <section aria-labelledby="katalog-heading" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <!-- Breadcrumb & Page Heading -->
        <div class="mb-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-slate-500 mb-3 flex items-center gap-2">
                <a :href="homeUrl" class="hover:text-teal-600 transition">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-slate-800 font-semibold">Katalog Produk</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Koleksi Resmi HydroNusa</span>
                    <h1 id="katalog-heading" class="mt-1 text-2xl sm:text-4xl font-extrabold text-slate-900">
                        Katalog Botol Minum
                    </h1>
                    <p class="mt-2 text-sm text-slate-600 max-w-2xl">
                        Temukan botol minum bebas BPA yang sesuai untuk aktivitas harian, olahraga, kantor, maupun si kecil.
                    </p>
                </div>

                <p class="text-xs font-semibold text-slate-500">
                    Menampilkan <span class="text-slate-900 font-bold">{{ filteredProducts.length }}</span> dari {{ products.length }} produk
                </p>
            </div>
        </div>

        <!-- Filter Bar (Kategori, Search, Sort) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm mb-8 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Category Filter Pills -->
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori produk">
                    <button
                        v-for="category in categories"
                        :key="category"
                        type="button"
                        @click="selectedCategory = category"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition cursor-pointer"
                        :class="
                            selectedCategory === category
                                ? 'bg-teal-600 text-white border-teal-600 shadow-sm'
                                : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-teal-500 hover:text-teal-700'
                        "
                    >
                        {{ category }}
                    </button>
                </div>

                <!-- Search & Sort Controls -->
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <input
                        v-model="searchQuery"
                        type="search"
                        aria-label="Cari produk botol minum"
                        placeholder="Cari produk atau ukuran..."
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                    />
                    <select
                        v-model="sortBy"
                        aria-label="Urutkan produk"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-500"
                    >
                        <option value="default">Urutan: Rekomendasi</option>
                        <option value="price-asc">Harga: Termurah</option>
                        <option value="price-desc">Harga: Termahal</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div v-if="filteredProducts.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <article
                v-for="product in filteredProducts"
                :key="product.id"
                class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col"
            >
                <figure class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img
                        :src="product.image"
                        :alt="product.name"
                        class="w-full h-full object-cover hover:scale-105 transition duration-300"
                    />
                    <span
                        v-if="product.badge"
                        class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-teal-600 text-white shadow-sm"
                    >
                        {{ product.badge }}
                    </span>
                    <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/90 text-slate-800 backdrop-blur">
                        {{ product.capacity }}
                    </span>
                </figure>

                <div class="p-5 flex-1 flex flex-col">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">
                        {{ product.category }}
                    </span>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">{{ product.name }}</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed flex-1">{{ product.description }}</p>

                    <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-[11px] text-slate-500">
                                Warna: <span class="font-semibold text-slate-700">{{ selectedColors[product.id] }}</span>
                            </p>
                            <div class="mt-1.5 flex items-center gap-2">
                                <button
                                    v-for="color in product.colors"
                                    :key="color.name"
                                    type="button"
                                    @click="selectColor(product.id, color.name)"
                                    :aria-label="`Pilih warna ${color.name}`"
                                    :style="{ backgroundColor: color.hex }"
                                    class="w-5 h-5 rounded-full border border-slate-300 transition cursor-pointer"
                                    :class="selectedColors[product.id] === color.name ? 'ring-2 ring-offset-2 ring-teal-600' : ''"
                                ></button>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-base font-extrabold text-slate-900">{{ product.price_formatted }}</p>
                            <a :href="`${homeUrl}#tersedia`" class="inline-block mt-1 text-xs font-bold text-teal-600 hover:text-teal-700">
                                Beli sekarang &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Empty State -->
        <div v-else class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
            <p class="text-base font-bold text-slate-800">Produk tidak ditemukan</p>
            <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau ubah filter kategori.</p>
            <button
                type="button"
                @click="resetFilters"
                class="mt-4 px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition cursor-pointer"
            >
                Reset Filter
            </button>
        </div>
    </section>
</template>
