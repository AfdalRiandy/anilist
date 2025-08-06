<template>
    <div class="user-watchlist-bg">
        <div class="glassmorph-container">
            <h1 class="title">My Watchlist</h1>
            <UserWatchlist :watchlist="watchlist" />
        </div>
    </div>
</template>

<script setup lang="ts">
import UserWatchlist from '@/components/user/UserWatchlist.vue';
import { ref } from 'vue';

const watchlist = ref<any[]>([]); // TODO: fetch user watchlist
</script>

<style scoped>
.user-watchlist-bg {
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
.title {
    font-size: 2rem;
    font-weight: 700;
    color: #22223b;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
    text-align: center;
    text-shadow: 0 2px 8px rgba(31, 38, 135, 0.08);
}
</style>
