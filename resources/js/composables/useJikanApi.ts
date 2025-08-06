import { ref } from 'vue';

interface JikanResponse<T> {
    data: T;
    pagination?: {
        last_visible_page: number;
        has_next_page: boolean;
        current_page: number;
        items: {
            count: number;
            total: number;
            per_page: number;
        };
    };
}

export const useJikanApi = () => {
    const loading = ref(false);
    const error = ref<string | null>(null);

    const baseUrl = 'https://api.jikan.moe/v4';

    const makeRequest = async <T>(endpoint: string): Promise<T | null> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await fetch(`${baseUrl}${endpoint}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data: JikanResponse<T> = await response.json();
            return data.data;
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'An error occurred';
            console.error('Jikan API Error:', err);
            return null;
        } finally {
            loading.value = false;
        }
    };

    const makeFullRequest = async <T>(endpoint: string): Promise<JikanResponse<T> | null> => {
        loading.value = true;
        error.value = null;

        try {
            const response = await fetch(`${baseUrl}${endpoint}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data: JikanResponse<T> = await response.json();
            return data;
        } catch (err) {
            error.value = err instanceof Error ? err.message : 'An error occurred';
            console.error('Jikan API Error:', err);
            return null;
        } finally {
            loading.value = false;
        }
    };

    // Get top anime
    const getTopAnime = async (type: string = 'anime', limit: number = 10) => {
        return makeRequest(`/top/${type}?limit=${limit}`);
    };

    // Get current season anime
    const getCurrentSeasonAnime = async (limit: number = 10) => {
        const currentYear = new Date().getFullYear();
        const currentMonth = new Date().getMonth() + 1;

        let season = 'winter';
        if (currentMonth >= 3 && currentMonth <= 5) season = 'spring';
        else if (currentMonth >= 6 && currentMonth <= 8) season = 'summer';
        else if (currentMonth >= 9 && currentMonth <= 11) season = 'fall';

        return makeRequest(`/seasons/${currentYear}/${season}?limit=${limit}`);
    };

    // Search anime
    const searchAnime = async (params: any) => {
        const searchParams = new URLSearchParams();

        Object.keys(params).forEach((key) => {
            if (params[key] !== undefined && params[key] !== '') {
                searchParams.append(key, params[key].toString());
            }
        });

        return makeFullRequest(`/anime?${searchParams.toString()}`);
    };

    // Get anime by ID
    const getAnimeById = async (id: number) => {
        return makeRequest(`/anime/${id}`);
    };

    // Get anime characters
    const getAnimeCharacters = async (id: number) => {
        return makeRequest(`/anime/${id}/characters`);
    };

    // Get anime recommendations
    const getAnimeRecommendations = async (id: number) => {
        return makeRequest(`/anime/${id}/recommendations`);
    };

    // Get random anime
    const getRandomAnime = async () => {
        return makeRequest('/random/anime');
    };

    return {
        loading,
        error,
        getTopAnime,
        getCurrentSeasonAnime,
        searchAnime,
        getAnimeById,
        getAnimeCharacters,
        getAnimeRecommendations,
        getRandomAnime,
    };
};
