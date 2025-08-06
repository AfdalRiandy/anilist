<template>
    <div class="user-favorites">
        <h2>My Favorites</h2>
        <AnimeGrid :animes="favorites" />
        <div v-if="!favorites.length">No favorites yet.</div>
    </div>
</template>

<script setup lang="ts">
import AnimeGrid from '../anime/AnimeGrid.vue';
defineProps<{ favorites: any[] }>();
</script>

<style scoped>
.user-favorites {
    max-width: 900px;
    margin: 0 auto;
}
</style>
