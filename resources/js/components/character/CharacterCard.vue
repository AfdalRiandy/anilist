<template>
    <div class="character-card">
        <img :src="character.image_url" :alt="character.name" class="character-card__image" />
        <div class="character-card__info">
            <h3 class="character-card__name">{{ character.name }}</h3>
            <p class="character-card__role">{{ character.role }}</p>
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{ character: any }>();
</script>

<style scoped>
.character-card {
    border: 1px solid #eee;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.2s;
}
.character-card__image {
    width: 100%;
    aspect-ratio: 1/1.3;
    object-fit: cover;
}
.character-card__info {
    padding: 0.5rem 1rem 1rem 1rem;
}
.character-card__name {
    font-size: 1.1rem;
    margin: 0.5rem 0 0.2rem 0;
}
.character-card__role {
    color: #888;
}
</style>
