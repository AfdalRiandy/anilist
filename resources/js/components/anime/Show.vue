<template>
    <div class="anime-show-bg">
        <div class="show-container">
            <!-- Loading State -->
            <div v-if="loading" class="loading-state">
                <div class="spinner"></div>
                <p>Loading anime details...</p>
            </div>
            <!-- Anime Details -->
            <div v-else-if="anime" class="anime-detail">
                <!-- Header Section -->
                <div class="detail-header">
                    <img :src="anime.images?.jpg?.large_image_url || anime.images?.jpg?.image_url" :alt="anime.title" class="detail-image" />
                    <div class="detail-info">
                        <h1 class="detail-title">{{ anime.title }}</h1>
                        <h2 v-if="anime.title_english && anime.title_english !== anime.title" class="detail-title-english">
                            {{ anime.title_english }}
                        </h2>
                        ...
                    </div>
                </div>
                ...
            </div>
        </div>
    </div>
</template>

<style scoped>
.anime-show-bg {
    min-height: 100vh;
    background: linear-gradient(120deg, #f8fafc 0%, #e0e7ef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
}
.glassmorph-container {
    width: 100%;
    max-width: 900px;
    padding: 2.5rem 2rem;
    border-radius: 2rem;
    background: rgba(255, 255, 255, 0.18);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
    backdrop-filter: blur(16px) saturate(180%);
    -webkit-backdrop-filter: blur(16px) saturate(180%);
    border: 1.5px solid rgba(255, 255, 255, 0.28);
    display: flex;
    flex-direction: column;
    gap: 2rem;
}
/* ...more styles for responsiveness and modern look... */
</style>