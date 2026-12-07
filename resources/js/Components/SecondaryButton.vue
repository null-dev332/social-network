<script setup>
defineProps({ type: { type: String, default: "button" } });
</script>

<template>
<button class="btn-secondary" :type="type">
  <slot></slot>
</button>
</template>
