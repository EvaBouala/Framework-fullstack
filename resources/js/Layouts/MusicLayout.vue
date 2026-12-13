<template>
    <div>
        <nav class="bg-gray-800">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex flex-shrink-0 items-center">
                        <Link :href="route('home')">
                            <img class="h-8 w-auto" src="/images/spotify.png">
                        </Link>
                    </div>
                    <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <Link
                            :href="route('tracks.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('tracks.') ? 'text-white' : 'text-gray-500']"
                        >Musiques</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('playlists.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('playlists.') ? 'text-white' : 'text-gray-500']"
                        >Mes playlists</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('api-keys.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current('api-keys.*') ? 'text-white' : 'text-gray-500']"
                        >Clés API</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('api-tokens.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current('api-tokens.*') ? 'text-white' : 'text-gray-500']"
                        >Tokens Sanctum</Link>
                        <a
                            v-if="$page.props.auth.user"
                            href="/api/playlists"
                            target="_blank"
                            rel="noopener"
                            class="rounded-md px-3 py-2 text-sm font-medium text-gray-500 hover:text-white"
                        >API playlists (JSON)</a>
                    </div>
                    </div>
                </div>
                <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0">
                    <Link
                        v-if="! $page.props.auth.user"
                        :href="route('login')"
                        class="rounded-md px-3 py-2 text-sm font-medium text-white"
                    >Login</Link>
                    <Link
                        v-else
                        :href="route('logout')"
                        class="rounded-md px-3 py-2 text-sm font-medium text-white"
                        method="post"
                        as="button"
                        preserve-scroll
                    >Logout</Link>
                </div>
                </div>
            </div>
        </nav>

        <div class="px-16">
            <div class="flex justify-between items-center">
                <h4 class="text-3xl font-bold my-8">
                    <slot name="title" />
                </h4>
                <div>
                    <slot name="action" />
                </div>
            </div>
            <slot name="content" />
        </div>
    </div>
</template>

<script>
export default {
    name: 'MusicLayout',
}
</script>
