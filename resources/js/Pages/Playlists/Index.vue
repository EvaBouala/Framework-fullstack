<template>
    <MusicLayout>
        <template #title>
            {{ isAdmin ? 'Toutes les playlists' : 'Mes playlists' }}
        </template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Créer une playlist
            </Link>
        </template>

        <template #content>
            <div
                v-for="playlist in playlists"
                :key="playlist.uuid"
            >
                {{ playlist.title }} -
                {{ playlist.tracks_count }} musiques -
                <span v-if="isAdmin" class="text-gray-600">
                    Créée par {{ playlist.user.name }}
                </span>
                <ul v-if="isAdmin" class="ml-6 list-disc">
                    <li v-for="track in playlist.tracks" :key="track.uuid">
                        {{ track.title }} — {{ track.artist }}
                    </li>
                </ul>
                <template v-if="!isAdmin || playlist.user_id === currentUserId">
                    <Link :href="route('playlists.edit', { playlist: playlist })">
                        Modifier
                    </Link> -
                    <Link
                        :href="route('playlists.destroy', { playlist: playlist })"
                        as="button"
                        method="delete"
                        preserve-scroll
                    >
                        Supprimer
                    </Link>
                </template>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        props: {
            playlists: Array,
            isAdmin: Boolean,
            currentUserId: Number,
        },
        components: {
            MusicLayout,
        },
    }
</script>
