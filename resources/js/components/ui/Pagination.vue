
<template>
  <nav class="pagination" v-if="totalPages > 1">
    <button :disabled="currentPage === 1" @click="$emit('change', currentPage - 1)">&laquo;</button>
    <button
      v-for="page in pages"
      :key="page"
      :class="{ active: page === currentPage }"
      @click="$emit('change', page)"
    >
      {{ page }}
    </button>
    <button :disabled="currentPage === totalPages" @click="$emit('change', currentPage + 1)">&raquo;</button>
  </nav>
</template>

<script setup lang="ts">
import { computed } from 'vue';
const props = defineProps<{ currentPage: number; totalPages: number }>();
const pages = computed(() => {
  const arr = [];
  for (let i = 1; i <= props.totalPages; i++) arr.push(i);
  return arr;
});
</script>

<style scoped>
.pagination {
  display: flex;
  gap: 0.5rem;
  justify-content: center;
  margin: 1.5rem 0;
}
.pagination button {
  padding: 0.4rem 0.9rem;
  border: 1px solid #ddd;
  background: #fff;
  border-radius: 4px;
  cursor: pointer;
}
.pagination button.active {
  background: #f59e42;
  color: #fff;
  border-color: #f59e42;
}
.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>
