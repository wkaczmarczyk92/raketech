<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="RakeTech Countries Flags" />

    <main class="flex min-h-screen items-center justify-center bg-slate-100 px-4">
        <section class="w-full max-w-2xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <h1 class="text-3xl font-bold text-slate-900">Raketech - flags & countries</h1>
            <!-- <p class="mt-3 text-slate-600">
                Prosta aplikacja Laravel + Vue: logowanie przez Auth0, dane krajow z RestCountries,
                cache w Redis i responsywna siatka flag.
            </p> -->

            <div class="mt-6 flex flex-wrap gap-3">
                <a
                    href="/login"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
                >
                    Login
                </a>
                <!-- <a
                    href="/countries-flags"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Otworz countries-flags
                </a> -->
            </div>
        </section>
    </main>
</template>
