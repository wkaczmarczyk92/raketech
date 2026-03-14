<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

type Country = {
    name: string;
    flag: string;
};

const countries = ref<Country[]>([]);
const loading = ref(true);
const error = ref<string | null>(null);

const loadCountries = async (): Promise<void> => {
    loading.value = true;
    error.value = null;

    try {
        const response = await fetch('/countries-flags/data', {
            headers: {
                Accept: 'application/json',
            },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            throw new Error('Nie udalo sie pobrac listy krajow.');
        }

        const payload = (await response.json()) as { data: Country[] };
        countries.value = payload.data;
    } catch (err) {
        error.value = err instanceof Error ? err.message : 'Wystapil nieznany blad.';
    } finally {
        loading.value = false;
    }
};

onMounted(loadCountries);
</script>

<template>
    <Head title="Countries Flags" />

    <main class="min-h-screen bg-slate-100 px-4 py-10">
        <section class="mx-auto flex w-full max-w-7xl flex-col gap-6">
            <header class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Countries & Flags</h1>
                    <!-- <p class="mt-1 text-slate-600">Lista krajow pobierana z RestCountries API i keszowana w Redis.</p> -->
                </div>

                <div class="flex gap-3">
                    <button
                        type="button"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
                        @click="loadCountries"
                    >
                        Refresh list
                    </button>
                    <a
                        href="/logout"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Logout
                    </a>
                </div>
            </header>

            <div v-if="loading" class="rounded-2xl bg-white p-8 text-center text-slate-600 shadow-sm">
                Loading...
            </div>

            <div v-else-if="error" class="rounded-2xl border border-red-200 bg-red-50 p-8 text-center text-red-700 shadow-sm">
                {{ error }}
            </div>

            <div
                v-else
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6"
            >
                <article
                    v-for="country in countries"
                    :key="country.name"
                    class="group overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow"
                >
                    <img
                        :src="country.flag"
                        :alt="`Flaga ${country.name}`"
                        class="h-28 w-full object-cover"
                        loading="lazy"
                    />
                    <div class="p-3 text-center">
                        <p class="text-sm font-semibold text-slate-800">{{ country.name }}</p>
                    </div>
                </article>
            </div>
        </section>
    </main>
</template>
