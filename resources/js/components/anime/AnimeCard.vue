<template>
    <div
        class="group relative overflow-hidden rounded-xl border bg-card text-card-foreground shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg"
    >
        <!-- Image Container -->
        <div class="relative aspect-[3/4] overflow-hidden">
            <img
                :src="anime.images.jpg.image_url"
                :alt="anime.title"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                loading="lazy"
            />

            <!-- Gradient Overlay -->
            <div
                class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"
            ></div>

            <!-- Score Badge -->
            <div
                v-if="anime.score"
                class="absolute top-3 right-3 flex items-center gap-1 rounded-full border border-white/20 bg-black/80 px-3 py-1.5 text-sm font-semibold text-white backdrop-blur-md"
            >
                <Star class="h-3.5 w-3.5 fill-yellow-400 text-yellow-400" />
                {{ anime.score }}
            </div>

            <!-- Status Badge -->
            <div
                v-if="anime.status"
                class="absolute top-3 left-3 rounded-full border border-white/20 px-3 py-1.5 text-xs font-semibold backdrop-blur-md"
                :class="getStatusBadgeClass(anime.status)"
            >
                {{ anime.status }}
            </div>

            <!-- Action Buttons -->
            <div class="absolute inset-0 flex items-center justify-center gap-3 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                <Button
                    size="sm"
                    variant="secondary"
                    @click.stop="$emit('addToList', anime)"
                    class="bg-white/95 text-black shadow-lg backdrop-blur-sm hover:bg-white"
                >
                    <Plus class="mr-2 h-4 w-4" />
                    Add to List
                </Button>

                <Button
                    size="sm"
                    variant="outline"
                    @click.stop="$emit('addToFavorites', anime)"
                    class="border-white/70 bg-white/20 text-white shadow-lg backdrop-blur-sm hover:bg-white/30"
                >
                    <Heart class="h-4 w-4" />
                </Button>
            </div>
        </div>

        <!-- Content -->
        <div class="space-y-3 p-4">
            <!-- Title -->
            <div class="space-y-1">
                <h3 class="line-clamp-2 text-base leading-tight font-semibold">
                    <Link :href="`/anime/${anime.mal_id}`" class="transition-colors hover:text-primary">
                        {{ anime.title }}
                    </Link>
                </h3>

                <!-- English Title -->
                <p v-if="anime.title_english && anime.title_english !== anime.title" class="line-clamp-1 text-sm font-medium text-muted-foreground">
                    {{ anime.title_english }}
                </p>
            </div>

            <!-- Metadata -->
            <div class="flex items-center gap-2 text-xs">
                <span class="rounded-md bg-primary/10 px-2 py-1 font-medium text-primary">{{ anime.type }}</span>
                <span v-if="anime.episodes" class="text-muted-foreground">{{ anime.episodes }} eps</span>
                <span v-if="anime.year" class="text-muted-foreground">{{ anime.year }}</span>
            </div>

            <!-- Genres -->
            <div v-if="anime.genres && anime.genres.length > 0" class="flex flex-wrap gap-1">
                <span
                    v-for="genre in anime.genres.slice(0, 2)"
                    :key="genre.mal_id"
                    class="rounded-full bg-secondary/80 px-2 py-1 text-xs font-medium text-secondary-foreground"
                >
                    {{ genre.name }}
                </span>
                <span v-if="anime.genres.length > 2" class="rounded-full bg-muted px-2 py-1 text-xs text-muted-foreground">
                    +{{ anime.genres.length - 2 }}
                </span>
            </div>

            <!-- Synopsis -->
            <p v-if="anime.synopsis" class="line-clamp-2 text-sm leading-relaxed text-muted-foreground">
                {{ truncatedSynopsis }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button';
import type { Anime } from '@/types/anime';
import { Link } from '@inertiajs/vue3';
import { Heart, Plus, Star } from 'lucide-vue-next';
import { computed } from 'vue';

interface Props {
    anime: Anime;
}

const props = defineProps<Props>();

interface Emits {
    addToList: [anime: Anime];
    addToFavorites: [anime: Anime];
}

defineEmits<Emits>();

const truncatedSynopsis = computed(() => {
    if (!props.anime.synopsis) return '';
    return props.anime.synopsis.length > 120 ? props.anime.synopsis.substring(0, 120) + '...' : props.anime.synopsis;
});

const getStatusBadgeClass = (status: string) => {
    switch (status) {
        case 'Currently Airing':
            return 'bg-green-500/90 text-white';
        case 'Finished Airing':
            return 'bg-blue-500/90 text-white';
        case 'Not yet aired':
            return 'bg-orange-500/90 text-white';
        default:
            return 'bg-gray-500/90 text-white';
    }
};
</script>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
