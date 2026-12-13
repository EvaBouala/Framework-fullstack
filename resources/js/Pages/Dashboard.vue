<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <Welcome />
                </div>
                <div class="mt-6 rounded-lg bg-white p-6 shadow-xl">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Gestion des clés API
                    </h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Crée, renomme et supprime tes clés API.
                    </p>
                    <Link
                        :href="route('api-keys.index')"
                        class="mt-4 inline-flex rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700"
                    >
                        Gérer mes clés API
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
