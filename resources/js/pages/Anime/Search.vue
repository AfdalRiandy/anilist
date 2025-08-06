<template>
    <div class="anime-search-bg">
        <div class="glassmorph-container">
            <h1 class="search-title">Search Anime</h1>

            <!-- Search Form -->
            <div class="search-form">
                <input v-model="searchQuery" type="text" placeholder="Search for anime..." class="search-input" @keyup.enter="performSearch" />
                <button @click="performSearch" class="search-btn">🔍 Search</button>
            </div>

            <!-- Filters -->
            <div class="filters">
                <select v-model="selectedGenre" @change="performSearch" class="filter-select">
                    <option value="">All Genres</option>
                    <option value="1">Action</option>
                    <option value="2">Adventure</option>
                    <option value="4">Comedy</option>
                    <option value="8">Drama</option>
                    <option value="10">Fantasy</option>
                    <option value="14">Horror</option>
                    <option value="22">Romance</option>
                    <option value="24">Sci-Fi</option>
                </select>

                <select v-model="selectedType" @change="performSearch" class="filter-select">
                    <option value="">All Types</option>
                    <option value="tv">TV</option>
                    <option value="movie">Movie</option>
                    <option value="ova">OVA</option>
                    <option value="special">Special</option>
                </select>

                <select v-model="selectedStatus" @change="performSearch" class="filter-select">
                    <option value="">All Status</option>
                    <option value="airing">Currently Airing</option>
                    <option value="complete">Completed</option>
                    <option value="upcoming">Upcoming</option>
                </select>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="loading-state">
                <div class="spinner"></div>
                <p>Searching for anime...</p>
            </div>

            <!-- Results -->
            <div v-else-if="searchResults.length > 0" class="results-section">
                <h2 class="results-title">Search Results ({{ totalResults }} found)</h2>
                <div class="results-grid">
                    <div v-for="anime in searchResults" :key="anime.mal_id" class="result-card" @click="viewAnimeDetail(anime.mal_id)">
                        <div class="result-image-wrapper">
                            <img :src="anime.images.jpg.image_url" :alt="anime.title" class="result-image" />
                            <div class="result-score-badge">★ {{ anime.score || 'N/A' }}</div>
                        </div>
                        <div class="result-info">
                            <h3 class="result-title">{{ anime.title }}</h3>
                            <p class="result-synopsis">{{ truncateText(anime.synopsis, 120) }}</p>
                            <div class="result-meta">
                                <span class="result-type">{{ anime.type }}</span>
                                <span class="result-year">{{ anime.year }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pagination" v-if="totalPages > 1">
                    <button :disabled="currentPage === 1" @click="changePage(currentPage - 1)" class="page-btn">← Previous</button>

                    <span class="page-info">Page {{ currentPage }} of {{ totalPages }}</span>

                    <button :disabled="currentPage === totalPages" @click="changePage(currentPage + 1)" class="page-btn">Next →</button>
                </div>
            </div>

            <!-- No Results -->
            <div v-else-if="hasSearched && !loading" class="no-results">
                <div class="no-results-icon">😔</div>
                <h3>No anime found</h3>
                <p>Try adjusting your search terms or filters</p>
            </div>

            <!-- Initial State -->
            <div v-else class="initial-state">
                <div class="initial-icon">🎌</div>
                <h3>Start your anime search</h3>
                <p>Enter a title or use filters to find your next favorite anime</p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useJikanApi } from '@/composables/useJikanApi';
import { router } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const { searchAnime } = useJikanApi();

const searchQuery = ref('');
const selectedGenre = ref('');
const selectedType = ref('');
const selectedStatus = ref('');

const searchResults = ref<any[]>([]);
const loading = ref(false);
const hasSearched = ref(false);
const currentPage = ref(1);
const totalPages = ref(0);
const totalResults = ref(0);

// Get URL parameters on mount
onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search);
    const query = urlParams.get('q');
    const type = urlParams.get('type');

    if (query) {
        searchQuery.value = query;
        performSearch();
    } else if (type) {
        // Handle predefined search types from home page
        handlePredefinedSearch(type);
    }
});

const truncateText = (text: string, length: number) => {
    if (!text) return 'No synopsis available.';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const viewAnimeDetail = (id: number) => {
    router.visit(`/anime/${id}`);
};

const performSearch = async () => {
    if (!searchQuery.value.trim() && !selectedGenre.value && !selectedType.value && !selectedStatus.value) {
        return;
    }

    loading.value = true;
    hasSearched.value = true;
    currentPage.value = 1;

    try {
        const params: any = {
            page: currentPage.value,
            limit: 12,
        };

        if (searchQuery.value.trim()) {
            params.q = searchQuery.value.trim();
        }
        if (selectedGenre.value) {
            params.genres = selectedGenre.value;
        }
        if (selectedType.value) {
            params.type = selectedType.value;
        }
        if (selectedStatus.value) {
            params.status = selectedStatus.value;
        }

        const data = await searchAnime(params);

        if (data && data.data) {
            searchResults.value = data.data;
            totalResults.value = data.pagination?.items?.total || data.data.length;
            totalPages.value = Math.ceil(totalResults.value / 12);
        }
    } catch (error) {
        console.error('Search error:', error);
        searchResults.value = [];
        totalResults.value = 0;
        totalPages.value = 0;
    } finally {
        loading.value = false;
    }
};

const changePage = (page: number) => {
    currentPage.value = page;
    performSearch();
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const handlePredefinedSearch = async (type: string) => {
    loading.value = true;
    hasSearched.value = true;

    try {
        let data;
        switch (type) {
            case 'trending':
                data = await searchAnime({ order_by: 'popularity', sort: 'asc', limit: 12 });
                break;
            case 'top':
                data = await searchAnime({ order_by: 'score', sort: 'desc', limit: 12 });
                break;
            case 'seasonal':
                data = await searchAnime({ status: 'airing', limit: 12 });
                break;
            case 'recent':
                data = await searchAnime({ order_by: 'start_date', sort: 'desc', limit: 12 });
                break;
            default:
                data = await searchAnime({ limit: 12 });
        }

        if (data && data.data) {
            searchResults.value = data.data;
            totalResults.value = data.pagination?.items?.total || data.data.length;
            totalPages.value = Math.ceil(totalResults.value / 12);
        }
    } catch (error) {
        console.error('Predefined search error:', error);
        searchResults.value = [];
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.anime-search-bg {
    min-height: 100vh;
    background: linear-gradient(120deg, #f8fafc 0%, #e0e7ef 100%);
    padding: 2rem 0;
    display: flex;
    align-items: flex-start;
    justify-content: center;
}

.glassmorph-container {
    width: 100%;
    max-width: 950px;
    padding: 2.5rem 2rem 3rem 2rem;
    border-radius: 2rem;
    background: rgba(255, 255, 255, 0.18);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
    backdrop-filter: blur(16px) saturate(180%);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    border: 1.5px solid rgba(255, 255, 255, 0.28);
    display: flex;
    flex-direction: column;
    gap: 2rem;
    margin: 2rem 1rem;
}

.search-title {
    font-size: 2.5rem;
    font-weight: 800;
    text-align: center;
    margin-bottom: 1.5rem;
    background: linear-gradient(45deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 1px;
}

.search-form {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    justify-content: center;
    align-items: center;
}

.search-input {
    flex: 1;
    max-width: 500px;
    padding: 1rem 1.5rem;
    border: 2px solid rgba(102, 126, 234, 0.15);
    border-radius: 50px;
    font-size: 1.1rem;
    outline: none;
    background: rgba(255, 255, 255, 0.7);
    transition: all 0.3s;
    box-shadow: 0 2px 12px rgba(102, 126, 234, 0.04);
}

.search-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.13);
    background: rgba(255, 255, 255, 0.95);
}

.search-btn {
    padding: 1rem 2rem;
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.13);
}

.search-btn:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.18);
    opacity: 0.95;
}

.filters {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    justify-content: center;
    flex-wrap: wrap;
}

.filter-select {
    padding: 0.75rem 1.2rem;
    border: 2px solid rgba(102, 126, 234, 0.13);
    border-radius: 50px;
    background: rgba(255, 255, 255, 0.85);
    font-size: 1rem;
    outline: none;
    transition: all 0.3s;
    cursor: pointer;
    min-width: 140px;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.04);
}

.filter-select:focus {
    border-color: #667eea;
    background: rgba(255, 255, 255, 1);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.loading-state {
    text-align: center;
    padding: 4rem 2rem;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #e2e8f0;
    border-top: 4px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 1rem;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.results-section {
    margin-top: 1rem;
}

.results-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 1.2rem;
    color: #334155;
    text-align: left;
    letter-spacing: 0.5px;
}

.results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 2rem;
    margin-bottom: 2.5rem;
}

.result-card {
    background: rgba(255, 255, 255, 0.92);
    border-radius: 1.2rem;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(102, 126, 234, 0.09);
    transition: all 0.25s;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    border: 1.5px solid rgba(102, 126, 234, 0.07);
    position: relative;
    min-height: 390px;
}

.result-card:hover {
    transform: translateY(-8px) scale(1.025);
    box-shadow: 0 12px 32px rgba(102, 126, 234, 0.16);
    border-color: #667eea33;
}

.result-image-wrapper {
    position: relative;
    width: 100%;
    height: 220px;
    overflow: hidden;
    background: #e0e7ef;
}

.result-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
    border-bottom: 1px solid #e0e7ef;
}

.result-card:hover .result-image {
    transform: scale(1.07);
}

.result-score-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: linear-gradient(45deg, #ffd700, #ffb347);
    color: #2d3748;
    font-weight: 700;
    font-size: 1rem;
    padding: 0.35rem 0.9rem;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(255, 215, 0, 0.13);
    z-index: 2;
}

.result-info {
    padding: 1.1rem 1.2rem 1.2rem 1.2rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.result-title {
    font-size: 1.08rem;
    font-weight: 700;
    margin-bottom: 0.4rem;
    color: #1e293b;
    line-height: 1.3;
    letter-spacing: 0.2px;
}

.result-synopsis {
    color: #64748b;
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 1rem;
    flex: 1;
}

.result-meta {
    display: flex;
    gap: 1.2rem;
    font-size: 0.93rem;
    font-weight: 600;
    align-items: center;
    margin-top: auto;
}

.result-type {
    color: #667eea;
    background: #eef2ff;
    padding: 0.25rem 0.8rem;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 600;
}

.result-year {
    color: #64748b;
    background: #f1f5f9;
    padding: 0.25rem 0.8rem;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 600;
}

.pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2rem;
    margin-top: 2rem;
}

.page-btn {
    padding: 0.75rem 1.5rem;
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.page-btn:hover:not(:disabled) {
    transform: translateY(-2px) scale(1.04);
    box-shadow: 0 6px 25px rgba(102, 126, 234, 0.18);
}

.page-btn:disabled {
    background: #e2e8f0;
    color: #94a3b8;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.page-info {
    font-weight: 600;
    color: #64748b;
}

.no-results {
    text-align: center;
    padding: 4rem 2rem;
}

.no-results-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.no-results h3 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #334155;
}

.no-results p {
    color: #64748b;
}

.initial-state {
    text-align: center;
    padding: 4rem 2rem;
}

.initial-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.initial-state h3 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #334155;
}

.initial-state p {
    color: #64748b;
}

/* Responsive */
@media (max-width: 1024px) {
    .glassmorph-container {
        max-width: 99vw;
        padding: 1.5rem 0.5rem 2rem 0.5rem;
    }
    .results-grid {
        gap: 1.2rem;
    }
}

@media (max-width: 768px) {
    .search-title {
        font-size: 1.7rem;
    }
    .glassmorph-container {
        padding: 1.2rem 0.2rem 1.5rem 0.2rem;
        border-radius: 1.2rem;
    }
    .search-form {
        flex-direction: column;
        gap: 0.7rem;
    }
    .filters {
        flex-direction: column;
        align-items: stretch;
        gap: 0.7rem;
    }
    .filter-select {
        width: 100%;
        min-width: 0;
    }
    .results-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    .result-card {
        min-height: 340px;
    }
    .result-image-wrapper {
        height: 170px;
    }
}

@media (max-width: 480px) {
    .glassmorph-container {
        padding: 0.7rem 0.1rem 1rem 0.1rem;
    }
    .search-title {
        font-size: 1.1rem;
    }
    .result-image-wrapper {
        height: 120px;
    }
}
</style>
