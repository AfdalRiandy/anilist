<template>
    <div class="anime-show-bg">
        <div class="show-container glassmorph-container">
            <!-- Loading State -->
            <div v-if="loading" class="loading-state">
                <div class="spinner"></div>
                <p>Loading anime details...</p>
            </div>

            <!-- Anime Details -->
            <div v-else-if="anime" class="anime-detail">
                <!-- Header Section with Backdrop -->
                <div
                    class="detail-backdrop"
                    :style="{ backgroundImage: `url(${anime.images?.jpg?.large_image_url || anime.images?.jpg?.image_url})` }"
                ></div>

                <!-- Header Section -->
                <div class="detail-header">
                    <div class="detail-poster-wrapper">
                        <img :src="anime.images?.jpg?.large_image_url || anime.images?.jpg?.image_url" :alt="anime.title" class="detail-image" />
                    </div>

                    <div class="detail-info">
                        <h1 class="detail-title">{{ anime.title }}</h1>
                        <h2 v-if="anime.title_english && anime.title_english !== anime.title" class="detail-title-english">
                            {{ anime.title_english }}
                        </h2>

                        <div class="detail-meta">
                            <div class="meta-item" v-if="anime.score">
                                <span class="meta-icon">⭐</span>
                                <div>
                                    <span class="meta-label">Score</span>
                                    <span class="meta-value score">{{ anime.score || 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <span class="meta-icon">📺</span>
                                <div>
                                    <span class="meta-label">Type</span>
                                    <span class="meta-value">{{ anime.type }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <span class="meta-icon">🎬</span>
                                <div>
                                    <span class="meta-label">Episodes</span>
                                    <span class="meta-value">{{ anime.episodes || 'Unknown' }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <span class="meta-icon">📅</span>
                                <div>
                                    <span class="meta-label">Status</span>
                                    <span class="meta-value">{{ anime.status }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <span class="meta-icon">📆</span>
                                <div>
                                    <span class="meta-label">Year</span>
                                    <span class="meta-value">{{ anime.year || anime.aired?.prop?.from?.year || 'Unknown' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button class="action-btn primary" @click="addToWatchlist">
                                <span class="btn-icon">📚</span>
                                <span class="btn-text">Add to Watchlist</span>
                            </button>
                            <button class="action-btn secondary" @click="addToFavorites">
                                <span class="btn-icon">❤️</span>
                                <span class="btn-text">Add to Favorites</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Synopsis -->
                <div class="section synopsis-section">
                    <h3 class="section-title">Synopsis</h3>
                    <p class="synopsis">{{ anime.synopsis || 'No synopsis available.' }}</p>
                </div>

                <!-- Additional Info -->
                <div class="additional-info">
                    <div class="info-section">
                        <h3 class="section-title">Information</h3>
                        <div class="info-grid">
                            <div class="info-item" v-if="anime.studios?.length">
                                <span class="info-label">Studios:</span>
                                <span class="info-value">{{ anime.studios.map((s: any) => s.name).join(', ') }}</span>
                            </div>
                            <div class="info-item" v-if="anime.genres?.length">
                                <span class="info-label">Genres:</span>
                                <div class="genre-tags">
                                    <span v-for="genre in anime.genres" :key="genre.mal_id" class="genre-tag">
                                        {{ genre.name }}
                                    </span>
                                </div>
                            </div>
                            <div class="info-item" v-if="anime.themes?.length">
                                <span class="info-label">Themes:</span>
                                <div class="genre-tags">
                                    <span v-for="theme in anime.themes" :key="theme.mal_id" class="genre-tag">
                                        {{ theme.name }}
                                    </span>
                                </div>
                            </div>
                            <div class="info-item" v-if="anime.duration">
                                <span class="info-label">Duration:</span>
                                <span class="info-value">{{ anime.duration }}</span>
                            </div>
                            <div class="info-item" v-if="anime.rating">
                                <span class="info-label">Rating:</span>
                                <span class="info-value">{{ anime.rating }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Characters Section -->
                <div v-if="characters.length" class="section characters-section">
                    <h3 class="section-title">Characters</h3>
                    <div class="characters-grid">
                        <div v-for="character in characters.slice(0, 12)" :key="character.character.mal_id" class="character-card">
                            <div class="character-image-container">
                                <img :src="character.character.images?.jpg?.image_url" :alt="character.character.name" class="character-image" />
                            </div>
                            <div class="character-info">
                                <h4 class="character-name">{{ character.character.name }}</h4>
                                <p class="character-role">{{ character.role }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recommendations Section -->
                <div v-if="recommendations.length" class="section recommendations-section">
                    <h3 class="section-title">Recommendations</h3>
                    <div class="recommendations-grid">
                        <div
                            v-for="rec in recommendations.slice(0, 6)"
                            :key="rec.entry.mal_id"
                            class="recommendation-card"
                            @click="viewAnimeDetail(rec.entry.mal_id)"
                        >
                            <div class="recommendation-image-container">
                                <img :src="rec.entry.images?.jpg?.image_url" :alt="rec.entry.title" class="recommendation-image" />
                                <div class="recommendation-overlay">
                                    <span class="recommendation-votes">{{ rec.votes }} votes</span>
                                </div>
                            </div>
                            <div class="recommendation-info">
                                <h4 class="recommendation-title">{{ rec.entry.title }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error State -->
            <div v-else class="error-state">
                <div class="error-icon">😞</div>
                <h3>Anime not found</h3>
                <p>The anime you're looking for doesn't exist or has been removed.</p>
                <button @click="goBack" class="back-btn">Go Back</button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useJikanApi } from '@/composables/useJikanApi';
import { router } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const props = defineProps<{ id: string }>();

const { getAnimeById, getAnimeCharacters, getAnimeRecommendations } = useJikanApi();

const anime = ref<any>(null);
const characters = ref<any[]>([]);
const recommendations = ref<any[]>([]);
const loading = ref(true);

onMounted(async () => {
    await fetchAnimeDetails();
});

const fetchAnimeDetails = async () => {
    loading.value = true;

    try {
        // Fetch anime details
        const animeData = await getAnimeById(parseInt(props.id));
        if (animeData) {
            anime.value = animeData;
        }

        // Fetch characters
        const charactersData = await getAnimeCharacters(parseInt(props.id));
        if (charactersData && Array.isArray(charactersData)) {
            characters.value = charactersData;
        }

        // Fetch recommendations
        const recommendationsData = await getAnimeRecommendations(parseInt(props.id));
        if (recommendationsData && Array.isArray(recommendationsData)) {
            recommendations.value = recommendationsData;
        }
    } catch (error) {
        console.error('Error fetching anime details:', error);
    } finally {
        loading.value = false;
    }
};

const viewAnimeDetail = (id: number) => {
    router.visit(`/anime/${id}`);
};

const addToWatchlist = () => {
    // TODO: Implement add to watchlist functionality
    alert('Added to watchlist! (Feature coming soon)');
};

const addToFavorites = () => {
    // TODO: Implement add to favorites functionality
    alert('Added to favorites! (Feature coming soon)');
};

const goBack = () => {
    window.history.back();
};
</script>

<style scoped>
.anime-show-bg {
    min-height: 100vh;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 1rem;
    color: #e6e7ee;
}

.show-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

.glassmorph-container {
    padding: 0;
    border-radius: 1.5rem;
    background: rgba(255, 255, 255, 0.1);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    backdrop-filter: blur(12px) saturate(180%);
    -webkit-backdrop-filter: blur(12px) saturate(180%);
    border: 1px solid rgba(255, 255, 255, 0.1);
    overflow: hidden;
}

/* Loading State */
.loading-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    padding: 3rem;
}

.spinner {
    width: 60px;
    height: 60px;
    border: 5px solid rgba(255, 255, 255, 0.1);
    border-top: 5px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 1rem;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.loading-state p {
    font-size: 1.2rem;
    font-weight: 500;
    color: #e6e7ee;
}

/* Error State */
.error-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    text-align: center;
}

.error-icon {
    font-size: 5rem;
    margin-bottom: 1rem;
}

.error-state h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.error-state p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    color: #cbd5e0;
}

.back-btn {
    padding: 0.8rem 2rem;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border: none;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.back-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

/* Detail Header */
.detail-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 300px;
    background-size: cover;
    background-position: center;
    filter: blur(8px);
    opacity: 0.4;
    z-index: 0;
}

.detail-header {
    position: relative;
    display: flex;
    padding: 2rem;
    z-index: 1;
    gap: 2.5rem;
    background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0) 100%);
}

.detail-poster-wrapper {
    flex-shrink: 0;
}

.detail-image {
    width: 230px;
    border-radius: 1rem;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    transition: transform 0.3s ease;
}

.detail-image:hover {
    transform: scale(1.03);
}

.detail-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.detail-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0;
    background: linear-gradient(45deg, #ffffff, #ced4da);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    line-height: 1.2;
}

.detail-title-english {
    font-size: 1.3rem;
    font-weight: 500;
    margin: -1rem 0 0 0;
    color: #cbd5e0;
    opacity: 0.9;
}

.detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 0.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.meta-icon {
    font-size: 1.5rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.meta-label {
    display: block;
    font-size: 0.85rem;
    color: #a0aec0;
    margin-bottom: 0.2rem;
}

.meta-value {
    font-weight: 600;
    font-size: 1.1rem;
}

.meta-value.score {
    color: #f6ad55;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
}

.action-btn.primary {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
}

.action-btn.primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.5);
}

.action-btn.secondary {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.action-btn.secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-3px);
}

.btn-icon {
    font-size: 1.2rem;
}

/* Sections */
.section {
    padding: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    color: #e6e7ee;
    position: relative;
    padding-left: 1rem;
}

.section-title::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 4px;
}

.synopsis-section {
    background: rgba(0, 0, 0, 0.2);
}

.synopsis {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #cbd5e0;
}

/* Additional Info */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-label {
    font-weight: 600;
    color: #a0aec0;
}

.info-value {
    font-size: 1.1rem;
}

.genre-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.genre-tag {
    padding: 0.4rem 1rem;
    background: rgba(102, 126, 234, 0.2);
    border-radius: 50px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.genre-tag:hover {
    background: rgba(102, 126, 234, 0.4);
    transform: translateY(-2px);
}

/* Characters Section */
.characters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.5rem;
}

.character-card {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.character-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    background: rgba(255, 255, 255, 0.15);
}

.character-image-container {
    height: 200px;
    overflow: hidden;
}

.character-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.character-card:hover .character-image {
    transform: scale(1.1);
}

.character-info {
    padding: 1rem;
}

.character-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 0.3rem 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.character-role {
    font-size: 0.9rem;
    color: #a0aec0;
    margin: 0;
}

/* Recommendations Section */
.recommendations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1.5rem;
}

.recommendation-card {
    cursor: pointer;
    border-radius: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    background: rgba(255, 255, 255, 0.1);
}

.recommendation-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
}

.recommendation-image-container {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.recommendation-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.recommendation-card:hover .recommendation-image {
    transform: scale(1.1);
}

.recommendation-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    padding: 0.5rem;
    background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7) 0%, transparent 100%);
    transition: all 0.3s ease;
}

.recommendation-votes {
    display: inline-block;
    padding: 0.3rem 0.8rem;
    background: rgba(102, 126, 234, 0.8);
    color: white;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
}

.recommendation-info {
    padding: 1rem;
}

.recommendation-title {
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Responsive Design */
@media (max-width: 992px) {
    .detail-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 2rem;
    }

    .detail-meta {
        justify-content: center;
    }

    .action-buttons {
        justify-content: center;
    }

    .section-title {
        text-align: center;
        padding-left: 0;
    }

    .section-title::before {
        left: 50%;
        top: auto;
        bottom: -10px;
        width: 100px;
        height: 4px;
        transform: translateX(-50%);
    }
}

@media (max-width: 768px) {
    .detail-image {
        width: 180px;
    }

    .detail-title {
        font-size: 2rem;
    }

    .meta-item {
        width: 45%;
    }

    .characters-grid,
    .recommendations-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .detail-header {
        padding: 1.5rem 1rem;
    }

    .section {
        padding: 1.5rem 1rem;
    }

    .detail-meta {
        gap: 1rem;
    }

    .meta-item {
        width: 100%;
    }

    .characters-grid,
    .recommendations-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .character-image-container {
        height: 180px;
    }
}
</style>
