<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    apiKey: Object,
});

const form = useForm({
    name: props.apiKey.name,
});

function submit() {
    form.put(route('api-keys.update', { api_key: props.apiKey.uuid }));
}
</script>

<template>
    <AppLayout title="Modifier le titre">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Modifier le titre
                </h2>
                <Link
                    :href="route('api-keys.index')"
                    class="text-blue-600 hover:text-blue-800"
                >
                    Retour aux clés API
                </Link>
            </div>
        </template>

        <div class="max-w-3xl mx-auto py-10 sm:px-6 lg:px-8">
            <form class="rounded bg-white p-6 shadow" @submit.prevent="submit">
                <label for="name" class="mb-2 block font-medium text-gray-700">
                    Titre
                </label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    maxlength="255"
                    required
                    autofocus
                    class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    :class="{ 'border-red-500': form.errors.name }"
                >
                <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">
                    {{ form.errors.name }}
                </p>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-6 rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Enregistrer
                </button>
            </form>
        </div>
    </AppLayout>
</template>
