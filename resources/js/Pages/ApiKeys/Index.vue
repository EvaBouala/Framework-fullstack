<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    apiKeys: Array,
    isAdmin: Boolean,
    newApiKey: {
        type: String,
        default: null,
    },
});
</script>

<template>
    <AppLayout :title="isAdmin ? 'Clés API' : 'Mes clés API'">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ isAdmin ? 'Clés API de tous les utilisateurs' : 'Mes clés API' }}
                </h2>
                <Link
                    :href="route('api-keys.create')"
                    class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700"
                >
                    Créer une clé API
                </Link>
            </div>
        </template>

        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <div v-if="newApiKey" class="mb-6 rounded border border-green-200 bg-green-50 p-6 text-green-900">
                <h3 class="font-semibold">
                    Clé API créée
                </h3>
                <p class="mt-1 text-sm">
                    Copie cette clé maintenant. Elle ne sera plus affichée ensuite.
                </p>
                <code class="mt-3 block break-all rounded bg-white p-3 font-mono text-sm">
                    {{ newApiKey }}
                </code>
            </div>

            <p v-if="isAdmin" class="mb-6 text-sm text-gray-600">
                Tu peux consulter les propriétaires et les noms, mais pas les valeurs des clés API.
            </p>

            <div v-if="apiKeys.length === 0" class="rounded bg-white p-6 shadow">
                Aucune clé API pour le moment.
            </div>

            <div v-else class="space-y-4">
                <div
                    v-for="apiKey in apiKeys"
                    :key="apiKey.uuid"
                    class="rounded bg-white p-6 shadow"
                >
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-lg text-gray-800">
                                {{ apiKey.name }}
                            </h3>
                            <p v-if="isAdmin" class="mt-1 text-sm text-gray-600">
                                Propriétaire : {{ apiKey.user.name }}
                            </p>
                            <p class="mt-1 text-sm text-gray-600">
                                Créée le {{ apiKey.created_at }}
                            </p>
                        </div>
                        <div v-if="apiKey.user_id === $page.props.auth.user.id" class="flex shrink-0 gap-4">
                            <Link
                                :href="route('api-keys.edit', { api_key: apiKey.uuid })"
                                class="text-blue-600 hover:text-blue-800"
                            >
                                Modifier le titre
                            </Link>
                            <Link
                                :href="route('api-keys.destroy', { api_key: apiKey.uuid })"
                                as="button"
                                method="delete"
                                preserve-scroll
                                class="text-red-600 hover:text-red-800"
                            >
                                Supprimer
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
