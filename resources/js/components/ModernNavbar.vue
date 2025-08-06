<template>
    <nav class="modern-navbar">
        <div class="navbar-content">
            <!-- Logo section -->
            <div class="navbar-left">
                <Link :href="homeUrl" class="logo-section">
                    <div class="logo-icon">
                        <component :is="logoIcon" v-if="logoIcon" />
                        <span v-else>🎬</span>
                    </div>
                    <span class="logo-text">{{ appName }}</span>
                </Link>
            </div>

            <!-- Navigation links -->
            <div class="navbar-center">
                <Link v-for="item in navItems" :key="item.title" :href="item.href" class="nav-link" :class="{ active: isActiveRoute(item.href) }">
                    <component :is="item.icon" v-if="item.icon" class="nav-icon" />
                    <span v-else-if="item.emoji">{{ item.emoji }}</span>
                    <span>{{ item.title }}</span>
                </Link>
            </div>

            <!-- Right section with search and user menu -->
            <div class="navbar-right">
                <button class="search-toggle" @click="toggleSearch" v-if="enableSearch">
                    <Search class="icon-search" />
                </button>
                <slot name="navbar-right">
                    <div class="user-menu" v-if="showUserMenu">
                        <DropdownMenu>
                            <DropdownMenuTrigger as-child>
                                <button class="user-avatar-btn">
                                    <Avatar v-if="user" class="user-avatar">
                                        <AvatarImage v-if="user.avatar" :src="user.avatar" :alt="user.name" />
                                        <AvatarFallback>{{ getInitials(user.name) }}</AvatarFallback>
                                    </Avatar>
                                    <div v-else class="user-avatar-placeholder">👤</div>
                                </button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" class="w-56">
                                <slot name="user-menu">
                                    <UserMenuContent v-if="user" :user="user" />
                                </slot>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </div>
                </slot>
            </div>
        </div>

        <!-- Search Bar (expandable) -->
        <div class="search-bar" :class="{ active: showSearch }">
            <div class="search-container">
                <Search class="search-icon" />
                <input
                    v-model="searchQuery"
                    type="text"
                    :placeholder="searchPlaceholder"
                    @keyup.enter="handleSearch"
                    class="search-input"
                    ref="searchInput"
                />
                <button @click="handleSearch" class="search-btn">Search</button>
            </div>
        </div>
    </nav>
</template>

<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { DropdownMenu, DropdownMenuContent, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import { ref } from 'vue';

interface NavItem {
    title: string;
    href: string;
    icon?: any;
    emoji?: string;
}

interface Props {
    appName?: string;
    homeUrl?: string;
    logoIcon?: any;
    navItems: NavItem[];
    enableSearch?: boolean;
    searchPlaceholder?: string;
    showUserMenu?: boolean;
    user?: any;
}

const props = withDefaults(defineProps<Props>(), {
    appName: 'AnimeStream',
    homeUrl: '/',
    enableSearch: true,
    searchPlaceholder: 'Search...',
    showUserMenu: true,
});

const emit = defineEmits(['search']);

const page = usePage();
const showSearch = ref(false);
const searchQuery = ref('');
const searchInput = ref<HTMLInputElement | null>(null);

const isActiveRoute = (url: string) => {
    return page.url === url || (url !== '/' && page.url.startsWith(url)) || (url === '/' && page.url === '/');
};

const toggleSearch = () => {
    showSearch.value = !showSearch.value;
    if (showSearch.value) {
        setTimeout(() => {
            searchInput.value?.focus();
        }, 100);
    }
};

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        emit('search', searchQuery.value);
    }
};

const getInitials = (name: string): string => {
    if (!name) return '';
    return name
        .split(' ')
        .map((part) => part.charAt(0))
        .join('')
        .toUpperCase()
        .substring(0, 2);
};
</script>

<style scoped>
.modern-navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.navbar-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 70px;
}

.navbar-left {
    display: flex;
    align-items: center;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.25rem;
    color: #667eea;
    transition: transform 0.2s ease;
}

.logo-section:hover {
    transform: scale(1.02);
}

.logo-icon {
    font-size: 1.5rem;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 10px;
    padding: 0.5rem;
    color: white;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}

.logo-text {
    background: linear-gradient(45deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.navbar-center {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    text-decoration: none;
    color: #64748b;
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.2s ease;
}

.nav-link:hover {
    background: rgba(102, 126, 234, 0.08);
    color: #667eea;
}

.nav-link.active {
    background: linear-gradient(45deg, #667eea15, #764ba215);
    color: #667eea;
    font-weight: 600;
}

.nav-icon {
    width: 18px;
    height: 18px;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.search-toggle {
    padding: 0.5rem;
    border: none;
    background: rgba(102, 126, 234, 0.08);
    border-radius: 8px;
    color: #667eea;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-toggle:hover {
    background: rgba(102, 126, 234, 0.15);
}

.icon-search {
    width: 18px;
    height: 18px;
}

.user-menu {
    position: relative;
}

.user-avatar-btn {
    border: none;
    background: transparent;
    cursor: pointer;
    padding: 0;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    transition:
        transform 0.2s ease,
        opacity 0.2s ease;
}

.user-avatar:hover {
    opacity: 0.9;
}

.user-avatar-placeholder {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    transition: transform 0.2s ease;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}

.user-avatar-placeholder:hover {
    transform: scale(1.05);
}

.search-bar {
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.98);
    border-top: 1px solid rgba(102, 126, 234, 0.1);
}

.search-bar.active {
    max-height: 80px;
    padding: 0.75rem 0;
}

.search-container {
    max-width: 700px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    padding: 0 1.5rem;
}

.search-icon {
    color: #a0aec0;
    width: 18px;
    height: 18px;
    margin-right: 0.75rem;
}

.search-input {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 1px solid rgba(102, 126, 234, 0.2);
    border-radius: 8px;
    font-size: 0.95rem;
    outline: none;
    transition: all 0.2s ease;
    background: rgba(255, 255, 255, 0.9);
}

.search-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-btn {
    margin-left: 0.75rem;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.search-btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .navbar-center {
        display: none;
    }

    .navbar-content {
        padding: 0 1rem;
    }

    .search-container {
        padding: 0 1rem;
    }

    .search-btn {
        padding: 0.75rem 1rem;
    }
}
</style>
