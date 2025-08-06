<template>
    <div class="anime-detail">
        <img :src="anime.image_url" :alt="anime.title" class="anime-detail__image" />
        <div class="anime-detail__info">
            <h2>{{ anime.title }}</h2>
            <p>{{ anime.synopsis }}</p>
            <p><strong>Score:</strong> {{ anime.score }}</p>
            <p><strong>Episodes:</strong> {{ anime.episodes }}</p>
            <p><strong>Status:</strong> {{ anime.status }}</p>
            <p>
                <strong>Genres:</strong> <span v-for="g in anime.genres" :key="g.mal_id">{{ g.name }} </span>
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{ anime: any }>();
</script>

<style scoped>
.anime-detail {
    display: flex;
    gap: 2rem;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    padding: 2rem;
}
.anime-detail__image {
    width: 220px;
    border-radius: 8px;
    object-fit: cover;
}
.anime-detail__info {
    flex: 1;
}
.anime-detail__info h2 {
    margin-top: 0;
}
</style>
