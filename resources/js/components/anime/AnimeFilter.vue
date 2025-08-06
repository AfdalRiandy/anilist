<template>
    <form class="anime-filter" @submit.prevent="onFilter">
        <select v-model="selectedGenre">
            <option value="">All Genres</option>
            <option v-for="genre in genres" :key="genre.mal_id" :value="genre.mal_id">{{ genre.name }}</option>
        </select>
        <select v-model="selectedSeason">
            <option value="">All Seasons</option>
            <option value="winter">Winter</option>
            <option value="spring">Spring</option>
            <option value="summer">Summer</option>
            <option value="fall">Fall</option>
        </select>
        <button type="submit">Filter</button>
    </form>
</template>

<script setup lang="ts">
import { ref } from 'vue';
defineProps<{ genres: any[] }>();
const emit = defineEmits(['filter']);
const selectedGenre = ref('');
const selectedSeason = ref('');
function onFilter() {
    emit('filter', { genre: selectedGenre.value, season: selectedSeason.value });
}
</script>

<style scoped>
.anime-filter {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.anime-filter select,
.anime-filter button {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    border: 1px solid #ddd;
}
</style>
