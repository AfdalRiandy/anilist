<template>
    <div class="user-watchlist">
        <h2>My Watchlist</h2>
        <AnimeGrid :animes="watchlist" />
        <div v-if="!watchlist.length">Watchlist is empty.</div>
    </div>
</template>

<script setup lang="ts">
import AnimeGrid from '../anime/AnimeGrid.vue';
defineProps<{ watchlist: any[] }>();
</script>

<style scoped>
.user-watchlist {
    max-width: 900px;
    margin: 0 auto;
}
</style>
