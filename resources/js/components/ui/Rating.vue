
<template>
  <div class="rating">
    <span
      v-for="n in max"
      :key="n"
      :class="['star', { filled: n <= value } ]"
      @click="$emit('update:value', n)"
      >&#9733;</span>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{ value: number; max?: number }>()
const max = props.max ?? 10
</script>

<style scoped>
.rating {
  display: flex;
  gap: 0.1rem;
  font-size: 1.3rem;
  color: #f59e42;
}
.star {
  cursor: pointer;
  color: #ddd;
  transition: color 0.2s;
}
.star.filled {
  color: #f59e42;
}
</style>
