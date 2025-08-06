<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 v-if="title" class="text-2xl font-bold">{{ title }}</h2>
                <p v-if="description" class="text-muted-foreground">{{ description }}</p>
            </div>

            <div class="flex items-center gap-2">
                <!-- View Toggle -->
                <div class="flex rounded-lg border p-1">
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="viewMode = 'grid'"
                        :class="{ 'bg-primary text-primary-foreground': viewMode === 'grid' }"
                    >
                        <Grid3X3 class="h-4 w-4" />
                    </Button>
                    <Button
                        variant="ghost"
                        size="sm"
                        @click="viewMode = 'list'"
                        :class="{ 'bg-primary text-primary-foreground': viewMode === 'list' }"
                    >
                        <List class="h-4 w-4" />
                    </Button>
                </div>

                <!-- Sort Options -->
                <select v-model="sortBy" @change="handleSortChange" class="w-[180px] rounded-md border border-input bg-background px-3 py-2 text-sm">
                    <option value="">Sort by...</option>
                    <option value="score">Score</option>
                    <option value="popularity">Popularity</option>
                    <option value="rank">Rank</option>
                    <option value="title">Title</option>
                    <option value="episodes">Episodes</option>
                    <option value="start_date">Start Date</option>
                </select>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            <div v-for="i in 20" :key="i" class="animate-pulse">
                <div class="mb-4 aspect-[3/4] rounded-lg bg-muted"></div>
                <div class="space-y-2">
                    <div class="h-4 w-3/4 rounded bg-muted"></div>
                    <div class="h-3 w-1/2 rounded bg-muted"></div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="animes.length === 0" class="py-12 text-center">
            <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-muted">
                <Search class="h-8 w-8 text-muted-foreground" />
            </div>
            <h3 class="mb-2 text-lg font-semibold">No anime found</h3>
            <p class="text-muted-foreground">
                {{ emptyMessage || 'Try adjusting your search criteria or browse popular anime instead.' }}
            </p>
        </div>

        <!-- Grid View -->
        <div v-else-if="viewMode === 'grid'" class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            <AnimeCard
                v-for="anime in animes"
                :key="anime.mal_id"
                :anime="anime"
                @add-to-list="$emit('addToList', $event)"
                @add-to-favorites="$emit('addToFavorites', $event)"
            />
        </div>

        <!-- List View -->
        <div v-else class="space-y-4">
            <div v-for="anime in animes" :key="anime.mal_id" class="flex gap-4 rounded-lg border bg-card p-4 transition-shadow hover:shadow-md">
                <!-- Image -->
                <div class="flex-shrink-0">
                    <img :src="anime.images.jpg.small_image_url" :alt="anime.title" class="h-20 w-16 rounded object-cover" loading="lazy" />
                </div>

                <!-- Content -->
                <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <h3 class="line-clamp-1 font-semibold">
                                <Link :href="`/anime/${anime.mal_id}`" class="transition-colors hover:text-primary">
                                    {{ anime.title }}
                                </Link>
                            </h3>

                            <p v-if="anime.title_english && anime.title_english !== anime.title" class="line-clamp-1 text-sm text-muted-foreground">
                                {{ anime.title_english }}
                            </p>

                            <div class="mt-2 flex items-center gap-2 text-sm text-muted-foreground">
                                <span class="rounded bg-muted px-2 py-1">{{ anime.type }}</span>
                                <span v-if="anime.episodes">{{ anime.episodes }} eps</span>
                                <span v-if="anime.year">{{ anime.year }}</span>
                                <span v-if="anime.score" class="flex items-center gap-1">
                                    <Star class="h-3 w-3 fill-yellow-400 text-yellow-400" />
                                    {{ anime.score }}
                                </span>
                            </div>

                            <p v-if="anime.synopsis" class="mt-2 line-clamp-2 text-sm text-muted-foreground">
                                {{ anime.synopsis }}
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <Button size="sm" variant="outline" @click="$emit('addToList', anime)">
                                <Plus class="mr-1 h-4 w-4" />
                                Add
                            </Button>

                            <Button size="sm" variant="ghost" @click="$emit('addToFavorites', anime)">
                                <Heart class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="pagination && pagination.last_visible_page > 1" class="flex justify-center">
            <div class="flex items-center gap-2">
                <Button variant="outline" size="sm" @click="emit('paginate', pagination.current_page - 1)" :disabled="pagination.current_page <= 1">
                    <ChevronLeft class="h-4 w-4" />
                    Previous
                </Button>

                <div class="flex items-center gap-1">
                    <Button
                        v-for="page in getVisiblePages()"
                        :key="page"
                        :variant="page === pagination.current_page ? 'default' : 'outline'"
                        size="sm"
                        @click="typeof page === 'number' ? emit('paginate', page) : undefined"
                        class="w-10"
                        :disabled="typeof page !== 'number'"
                    >
                        {{ page }}
                    </Button>
                </div>

                <Button variant="outline" size="sm" @click="emit('paginate', pagination.current_page + 1)" :disabled="!pagination.has_next_page">
                    Next
                    <ChevronRight class="h-4 w-4" />
                </Button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button';
import type { Anime, PaginatedAnimeResponse } from '@/types/anime';
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, Grid3X3, Heart, List, Plus, Search, Star } from 'lucide-vue-next';
import { ref } from 'vue';
import AnimeCard from './AnimeCard.vue';

interface Props {
    animes: Anime[];
    loading?: boolean;
    title?: string;
    description?: string;
    emptyMessage?: string;
    pagination?: PaginatedAnimeResponse['pagination'];
}

const props = withDefaults(defineProps<Props>(), {
    loading: false,
});

interface Emits {
    addToList: [anime: Anime];
    addToFavorites: [anime: Anime];
    paginate: [page: number];
    sort: [sortBy: string];
}

const emit = defineEmits<Emits>();

const viewMode = ref<'grid' | 'list'>('grid');
const sortBy = ref('');

const handleSortChange = (event: Event) => {
    const target = event.target as HTMLSelectElement;
    const value = target.value;
    sortBy.value = value;
    if (value) {
        emit('sort', value);
    }
};

const getVisiblePages = () => {
    if (!props.pagination) return [];

    const current = props.pagination.current_page;
    const total = props.pagination.last_visible_page;

    const delta = 2;
    const range = [];
    const rangeWithDots = [];

    for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
        range.push(i);
    }

    if (current - delta > 2) {
        rangeWithDots.push(1, '...');
    } else {
        rangeWithDots.push(1);
    }

    rangeWithDots.push(...range);

    if (current + delta < total - 1) {
        rangeWithDots.push('...', total);
    } else if (total > 1) {
        rangeWithDots.push(total);
    }

    return rangeWithDots.filter((item, index, arr) => {
        return item !== '...' || arr[index - 1] !== '...';
    });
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
</style>
