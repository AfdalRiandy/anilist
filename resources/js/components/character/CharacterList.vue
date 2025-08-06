<template>
    <div class="character-list">
        <CharacterCard v-for="character in characters" :key="character.mal_id" :character="character" />
    </div>
</template>

<script setup lang="ts">
import CharacterCard from './CharacterCard.vue';
defineProps<{ characters: any[] }>();
</script>

<style scoped>
.character-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 1.2rem;
}
</style>
