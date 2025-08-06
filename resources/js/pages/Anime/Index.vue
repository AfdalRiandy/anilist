<template>
    <div class="anime-index-bg">
        <!-- Modern Header Navbar -->
        <ModernNavbar appName="AnimeStream" :navItems="navItems" @search="handleQuickSearch" />

        <!-- Trending Section -->
        <div class="glassmorph-section">
            <div class="section-header">
                <h2 class="section-title">🔥 Trending Now</h2>
                <button class="view-all-btn" @click="navigateToSearch('trending')">View All</button>
            </div>
            <div class="horizontal-scroll">
                <div class="trending-cards">
                    <div v-for="anime in trendingAnime" :key="anime.mal_id" class="trending-card" @click="viewAnimeDetail(anime.mal_id)">
                        <img :src="anime.images.jpg.image_url" :alt="anime.title" class="trending-image" />
                        <div class="trending-overlay">
                            <h3 class="trending-title">{{ anime.title }}</h3>
                            <div class="trending-meta">
                                <span class="score">★ {{ anime.score }}</span>
                                <span class="type">{{ anime.type }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Current Season Section -->
        <div class="glassmorph-section">
            <div class="section-header">
                <h2 class="section-title">📅 Current Season</h2>
                <button class="view-all-btn" @click="navigateToSearch('seasonal')">View All</button>
            </div>
            <AnimeGrid :animes="seasonalAnime" :loading="loadingSeasonal" title="" />
        </div>

        <!-- Top Rated Section -->
        <div class="glassmorph-section">
            <div class="section-header">
                <h2 class="section-title">⭐ Top Rated</h2>
                <button class="view-all-btn" @click="navigateToSearch('top')">View All</button>
            </div>
            <AnimeGrid :animes="topRatedAnime" :loading="loadingTopRated" title="" />
        </div>

        <!-- Recently Added -->
        <div class="glassmorph-section">
            <div class="section-header">
                <h2 class="section-title">🆕 Recently Added</h2>
                <button class="view-all-btn" @click="navigateToSearch('recent')">View All</button>
            </div>
            <div class="recent-grid">
                <div v-for="anime in recentAnime" :key="anime.mal_id" class="recent-card" @click="viewAnimeDetail(anime.mal_id)">
                    <img :src="anime.images.jpg.small_image_url" :alt="anime.title" class="recent-image" />
                    <div class="recent-info">
                        <h4 class="recent-title">{{ anime.title }}</h4>
                        <p class="recent-synopsis">{{ truncateText(anime.synopsis, 100) }}</p>
                        <div class="recent-meta">
                            <span class="recent-score">★ {{ anime.score }}</span>
                            <span class="recent-eps">{{ anime.episodes }} eps</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import ModernNavbar from '@/components/ModernNavbar.vue';
import AnimeGrid from '@/components/anime/AnimeGrid.vue';
import { useJikanApi } from '@/composables/useJikanApi';
import { router } from '@inertiajs/vue3';
import { Home, List, Search, Star, Users } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

// Define navigation items with Lucide icons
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

const { getTopAnime, getCurrentSeasonAnime, getRandomAnime } = useJikanApi();

const trendingAnime = ref<any[]>([]);
const seasonalAnime = ref<any[]>([]);
const topRatedAnime = ref<any[]>([]);
const recentAnime = ref<any[]>([]);

const loadingSeasonal = ref(false);
const loadingTopRated = ref(false);
const loadingTrending = ref(false);
const loadingRecent = ref(false);

// Search functionality
const searchQuery = ref('');

const handleQuickSearch = (query: string) => {
    if (query.trim()) {
        router.visit(`/anime/search?q=${encodeURIComponent(query)}`);
    }
};

// Utility function
const truncateText = (text: string, length: number) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

// Navigation functions
const navigateToSearch = (type: string) => {
    router.visit(`/anime/search?type=${type}`);
};

const viewAnimeDetail = (id: number) => {
    router.visit(`/anime/${id}`);
};

// API functions
const fetchTrendingAnime = async () => {
    loadingTrending.value = true;
    try {
        // Use different API call for trending (seasonal anime for trending effect)
        const data = await getCurrentSeasonAnime(6);
        if (data && Array.isArray(data)) {
            trendingAnime.value = data.slice(0, 6);
        }
    } catch (error) {
        console.error('Error fetching trending anime:', error);
        // Fallback to dummy data
        trendingAnime.value = [
            {
                mal_id: 16498,
                title: 'Attack on Titan Final Season',
                images: {
                    jpg: {
                        image_url: 'https://cdn.myanimelist.net/images/anime/1517/110633.jpg',
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/1517/110633t.jpg',
                    },
                },
                type: 'TV',
                score: 9.0,
            },
            {
                mal_id: 51009,
                title: 'Jujutsu Kaisen 2nd Season',
                images: {
                    jpg: {
                        image_url: 'https://cdn.myanimelist.net/images/anime/1792/138022.jpg',
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/1792/138022t.jpg',
                    },
                },
                type: 'TV',
                score: 8.8,
            },
        ];
    } finally {
        loadingTrending.value = false;
    }
};

const fetchSeasonalAnime = async () => {
    loadingSeasonal.value = true;
    try {
        const data = await getCurrentSeasonAnime(8);
        if (data && Array.isArray(data)) {
            seasonalAnime.value = data.map((anime: any) => ({
                ...anime,
                title_english: anime.title_english || anime.title,
                // Limit synopsis length to prevent long cards
                synopsis: anime.synopsis
                    ? anime.synopsis.length > 100
                        ? anime.synopsis.substring(0, 100) + '...'
                        : anime.synopsis
                    : 'No synopsis available.',
            }));
        }
    } catch (error) {
        console.error('Error fetching seasonal anime:', error);
        // Fallback to dummy data with shorter synopsis
        seasonalAnime.value = [
            {
                mal_id: 58391,
                title: 'Dandadan',
                title_english: 'Dandadan',
                images: {
                    jpg: {
                        image_url: 'https://cdn.myanimelist.net/images/anime/1778/142915.jpg',
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/1778/142915t.jpg',
                    },
                },
                type: 'TV',
                episodes: 12,
                score: 8.2,
                year: 2025,
                synopsis: 'A high school student gets caught up in supernatural events involving aliens and spirits...',
            },
            {
                mal_id: 58392,
                title: 'Blue Lock vs. U-20 Japan',
                title_english: 'Blue Lock vs. U-20 Japan',
                images: {
                    jpg: {
                        image_url: 'https://cdn.myanimelist.net/images/anime/1258/142916.jpg',
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/1258/142916t.jpg',
                    },
                },
                type: 'TV',
                episodes: 14,
                score: 8.5,
                year: 2025,
                synopsis: 'The Blue Lock project reaches its climax as players face the national team...',
            },
        ];
    } finally {
        loadingSeasonal.value = false;
    }
};

const fetchTopRatedAnime = async () => {
    loadingTopRated.value = true;
    try {
        // Fetch top anime from Jikan API directly
        const response = await fetch('https://api.jikan.moe/v4/top/anime?limit=6');
        const json = await response.json();
        if (json && Array.isArray(json.data)) {
            topRatedAnime.value = json.data.map((anime: any) => ({
                ...anime,
                title_english: anime.title_english || anime.title,
                synopsis: anime.synopsis
                    ? anime.synopsis.length > 120
                        ? anime.synopsis.substring(0, 120) + '...'
                        : anime.synopsis
                    : 'No synopsis available.',
            }));
        }
    } catch (error) {
        console.error('Error fetching top rated anime:', error);
        // Fallback to dummy data with better variety
        topRatedAnime.value = [
            {
                mal_id: 5114,
                title: 'Fullmetal Alchemist: Brotherhood',
                title_english: 'Fullmetal Alchemist: Brotherhood',
                images: {
                    jpg: {
                        image_url: 'https://cdn.myanimelist.net/images/anime/1223/96541.jpg',
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/1223/96541t.jpg',
                    },
                },
                type: 'TV',
                episodes: 64,
                score: 9.1,
                year: 2009,
                synopsis: 'Two brothers use alchemy to bring back their mother, but face dire consequences...',
            },
            {
                mal_id: 9253,
                title: 'Steins;Gate',
                title_english: 'Steins;Gate',
                images: {
                    jpg: {
                        image_url: 'https://cdn.myanimelist.net/images/anime/5/73199.jpg',
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/5/73199t.jpg',
                    },
                },
                type: 'TV',
                episodes: 24,
                score: 9.0,
                year: 2011,
                synopsis: 'A self-proclaimed mad scientist discovers time travel through microwaves...',
            },
        ];
    } finally {
        loadingTopRated.value = false;
    }
};

const fetchRecentAnime = async () => {
    loadingRecent.value = true;
    try {
        // Get random anime for "recent" section
        const randomAnime = [];
        for (let i = 0; i < 4; i++) {
            const data = await getRandomAnime();
            if (data) {
                randomAnime.push(data);
            }
        }
        recentAnime.value = randomAnime;
    } catch (error) {
        console.error('Error fetching recent anime:', error);
        // Fallback to dummy data
        recentAnime.value = [
            {
                mal_id: 7,
                title: 'Recent Anime 1',
                images: {
                    jpg: {
                        small_image_url: 'https://cdn.myanimelist.net/images/anime/10/47347t.jpg',
                    },
                },
                score: 8.0,
                episodes: 12,
                synopsis: 'A recently added anime with great story and characters that will keep you engaged throughout the series.',
            },
        ];
    } finally {
        loadingRecent.value = false;
    }
};

// Initialize data
onMounted(() => {
    // Fetch all data
    fetchTrendingAnime();
    fetchSeasonalAnime();
    fetchTopRatedAnime();
    fetchRecentAnime();
});
</script>

<style scoped>
.anime-index-bg {
    min-height: 100vh;
    background: linear-gradient(120deg, #f8fafc 0%, #e0e7ef 100%);
    padding-top: 70px; /* Account for fixed navbar */
    overflow-x: hidden;
}

/* Hero Section */
.hero-section {
    position: relative;
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    overflow: hidden;
}

.hero-content {
    text-align: center;
    z-index: 2;
    max-width: 800px;
    padding: 2rem;
}

.hero-title {
    font-size: 4rem;
    font-weight: 800;
    margin-bottom: 1rem;
    background: linear-gradient(45deg, #fff, #e0e7ef);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.hero-actions {
    margin-top: 3rem;
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.hero-btn {
    padding: 1rem 2.5rem;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.hero-btn.primary {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
}

.hero-btn.secondary {
    background: linear-gradient(135deg, #ffd700 0%, #ffb347 100%);
    color: #2d3748;
}

.hero-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
}

.hero-decoration {
    position: absolute;
    top: -50%;
    right: -20%;
    width: 100%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: float 20s ease-in-out infinite;
}

@keyframes float {
    0%,
    100% {
        transform: translateY(0px) rotate(0deg);
    }
    50% {
        transform: translateY(-20px) rotate(5deg);
    }
}

/* Glass Sections */
.glassmorph-section {
    margin: 4rem auto;
    max-width: 1200px;
    padding: 3rem;
    border-radius: 2rem;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.2);
    backdrop-filter: blur(25px) saturate(150%);
    -webkit-backdrop-filter: blur(25px) saturate(150%);
    border: 1px solid rgba(255, 255, 255, 0.25);
    margin-left: 2rem;
    margin-right: 2rem;
    transition: all 0.3s ease;
}

.glassmorph-section:hover {
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 15px 50px 0 rgba(31, 38, 135, 0.3);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2.5rem;
}

.section-title {
    font-size: 2.2rem;
    font-weight: 800;
    color: #1a202c;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.view-all-btn {
    padding: 0.75rem 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 30px;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.view-all-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

/* Trending Cards */
.horizontal-scroll {
    overflow-x: auto;
    padding-bottom: 1.5rem;
    scrollbar-width: thin;
    scrollbar-color: rgba(102, 126, 234, 0.3) transparent;
}

.horizontal-scroll::-webkit-scrollbar {
    height: 8px;
}

.horizontal-scroll::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}

.horizontal-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 4px;
}

.trending-cards {
    display: flex;
    gap: 2rem;
    min-width: min-content;
    padding: 0.5rem;
}

.trending-card {
    position: relative;
    width: 220px;
    height: 320px;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    flex-shrink: 0;
}

.trending-card:hover {
    transform: translateY(-15px) scale(1.05);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    z-index: 10;
}

.trending-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.trending-card:hover .trending-image {
    transform: scale(1.1);
}

.trending-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
    color: white;
    padding: 2rem 1.5rem 1.5rem;
    transform: translateY(10px);
    transition: transform 0.3s ease;
}

.trending-card:hover .trending-overlay {
    transform: translateY(0);
}

.trending-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    line-height: 1.3;
    color: white;
}

.trending-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9rem;
}

.score {
    color: #ffd700;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.type {
    background: rgba(255, 255, 255, 0.25);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

/* Recent Cards */
.recent-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.recent-card {
    display: flex;
    gap: 1.5rem;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.recent-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    background: rgba(255, 255, 255, 0.95);
}

.recent-image {
    width: 90px;
    height: 130px;
    object-fit: cover;
    border-radius: 12px;
    flex-shrink: 0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.recent-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.recent-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a202c;
    margin: 0;
    line-height: 1.3;
}

.recent-synopsis {
    font-size: 0.95rem;
    color: #4a5568;
    line-height: 1.5;
    flex: 1;
}

.recent-meta {
    display: flex;
    gap: 1.5rem;
    font-size: 0.95rem;
    align-items: center;
    margin-top: auto;
}

.recent-score {
    color: #ed8936;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.recent-eps {
    color: #667eea;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .hero-subtitle {
        font-size: 1.1rem;
    }

    .glassmorph-section {
        margin-left: 1rem;
        margin-right: 1rem;
        padding: 1.5rem;
    }

    .section-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }

    .trending-card {
        width: 150px;
        height: 225px;
    }

    .recent-grid {
        grid-template-columns: 1fr;
    }
}
</style>
