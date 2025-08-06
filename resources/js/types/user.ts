export interface UserAnimeList {
    id: number;
    user_id: number;
    mal_id: number;
    status: 'watching' | 'completed' | 'on_hold' | 'dropped' | 'plan_to_watch';
    score?: number;
    episodes_watched: number;
    start_date?: string;
    finish_date?: string;
    notes?: string;
    is_rewatching: boolean;
    times_rewatched: number;
    created_at: string;
    updated_at: string;
    // Anime data from API
    anime_data?: {
        title: string;
        title_english?: string;
        images: {
            jpg: {
                image_url: string;
                small_image_url: string;
            };
        };
        type: string;
        episodes: number;
        status: string;
        score: number;
    };
}

export interface UserFavorite {
    id: number;
    user_id: number;
    mal_id: number;
    type: 'anime' | 'character';
    created_at: string;
    updated_at: string;
    // Data from API
    item_data?: {
        title?: string;
        name?: string;
        images: {
            jpg: {
                image_url: string;
                small_image_url: string;
            };
        };
    };
}

export interface UserReview {
    id: number;
    user_id: number;
    mal_id: number;
    rating: number;
    review: string;
    is_spoiler: boolean;
    created_at: string;
    updated_at: string;
    user: {
        id: number;
        name: string;
        avatar?: string;
    };
    // Anime data from API
    anime_data?: {
        title: string;
        title_english?: string;
        images: {
            jpg: {
                image_url: string;
                small_image_url: string;
            };
        };
    };
}

export interface WatchlistStats {
    watching: number;
    completed: number;
    on_hold: number;
    dropped: number;
    plan_to_watch: number;
    total: number;
    mean_score: number;
    episodes_watched: number;
}

export interface UserStats {
    watchlist: WatchlistStats;
    favorites_count: number;
    reviews_count: number;
}
