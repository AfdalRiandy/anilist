<template>
    <div class="anime-search">
        <AnimeFilter :genres="genres" @filter="onFilter" />
        <form class="anime-search__form" @submit.prevent="onSearch">
            <input v-model="query" type="text" placeholder="Search anime..." />
            <button type="submit">Search</button>
        </form>
        <AnimeGrid v-if="animeList.length" :animes="animeList" />
        <div v-else-if="searched">No results found.</div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import AnimeFilter from './AnimeFilter.vue';
import AnimeGrid from './AnimeGrid.vue';

const genres = ref<any[]>([]); // Fetch from API or props
const animeList = ref<any[]>([]);
const query = ref('');
const searched = ref(false);

function onSearch() {
    // TODO: fetch anime from API using query.value
    searched.value = true;
}
function onFilter(filter: { genre: string; season: string }) {
    // TODO: fetch anime from API using filter
}
</script>

<style scoped>
.anime-search {
    max-width: 900px;
    margin: 0 auto;
}
.anime-search__form {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.anime-search__form input {
    flex: 1;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    border: 1px solid #ddd;
}
</style>
