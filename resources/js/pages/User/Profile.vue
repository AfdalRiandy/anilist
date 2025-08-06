<template>
    <div class="user-profile-bg">
        <div class="glassmorph-container">
            <h1 class="title">My Profile</h1>
            <!-- Tambahkan komponen profil user di sini -->
            <div class="profile-content">
                <div class="avatar"></div>
                <div class="info">
                    <h2>User Name</h2>
                    <p>Email: user@email.com</p>
                    <p>Member since: 2025</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
// TODO: fetch user profile data
</script>

<style scoped>
.user-profile-bg {
    min-height: 100vh;
    background: linear-gradient(120deg, #f8fafc 0%, #e0e7ef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
}
.glassmorph-container {
    width: 100%;
    max-width: 700px;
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
.profile-content {
    display: flex;
    align-items: center;
    gap: 2rem;
    justify-content: center;
}
.avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f59e42 0%, #f8fafc 100%);
    box-shadow: 0 2px 12px rgba(31, 38, 135, 0.1);
}
.info h2 {
    margin: 0 0 0.5rem 0;
}
</style>
