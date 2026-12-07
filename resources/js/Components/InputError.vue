<script setup>
defineProps({ message: { type: String } });
</script>

<template>
<p class="text-xs text-red-500" v-show="message">{{ message }}</p>
</template>
