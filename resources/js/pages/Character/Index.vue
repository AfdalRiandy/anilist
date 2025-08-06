<template>
    <AppShell variant="header">
        <ModernNavbar appName="AnimeStream" :navItems="navItems" @search="handleSearch" />

        <div class="content-container">
            <div class="page-header">
                <h1>Anime Characters</h1>
                <p>Explore your favorite anime characters</p>
            </div>

            <div class="characters-grid">
                <CharacterList :characters="characters" />
            </div>
        </div>
    </AppShell>
</template>

<script setup lang="ts">
import AppShell from '@/components/AppShell.vue';
import ModernNavbar from '@/components/ModernNavbar.vue';
import CharacterList from '@/components/character/CharacterList.vue';
import { router } from '@inertiajs/vue3';
import { Home, List, Search, Star, Users } from 'lucide-vue-next';
import { ref } from 'vue';

// Define navigation items
const navItems = [
    {
        title: 'Home',
        href: '/anime',
        icon: Home,
    },
    {
        title: 'Browse',
        href: '/anime/search',
        icon: Search,
    },
    {
        title: 'Characters',
        href: '/characters',
        icon: Users,
    },
    {
        title: 'Watchlist',
        href: '/watchlist',
        icon: List,
    },
    {
        title: 'Favorites',
        href: '/favorites',
        icon: Star,
    },
];

// Sample data - this would typically come from your backend
const characters = ref([
    {
        mal_id: 1,
        name: 'Monkey D. Luffy',
        role: 'Main Character',
        image_url: 'https://cdn.myanimelist.net/images/characters/9/310307.jpg',
    },
    {
        mal_id: 2,
        name: 'Naruto Uzumaki',
        role: 'Main Character',
        image_url: 'https://cdn.myanimelist.net/images/characters/5/284125.jpg',
    },
    // Add more characters as needed
]);

const handleSearch = (query: string) => {
    router.visit(`/characters/search?q=${encodeURIComponent(query)}`);
};
</script>

<style scoped>
.content-container {
    padding-top: 80px; /* Accounts for the fixed navbar */
    max-width: 1200px;
    margin: 0 auto;
    padding-inline: 1.5rem;
}

.page-header {
    margin-bottom: 2rem;
    text-align: center;
}

.page-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 0.5rem;
}

.page-header p {
    font-size: 1.1rem;
    color: #718096;
}

.characters-grid {
    padding: 1rem 0 3rem;
}
</style>
