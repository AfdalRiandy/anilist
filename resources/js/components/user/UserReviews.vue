<template>
    <div class="user-reviews">
        <h2>My Reviews</h2>
        <div v-if="!reviews.length">You haven't written any reviews yet.</div>
        <div v-else>
            <div v-for="review in reviews" :key="review.id" class="review-item">
                <h3>{{ review.anime_title }}</h3>
                <p>{{ review.content }}</p>
                <div class="review-rating">Rating: {{ review.rating }}/10</div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{ reviews: any[] }>();
</script>

<style scoped>
.user-reviews {
    max-width: 900px;
    margin: 0 auto;
}
.review-item {
    border-bottom: 1px solid #eee;
    padding: 1rem 0;
}
.review-rating {
    color: #f59e42;
    font-weight: bold;
}
</style>
