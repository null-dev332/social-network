<script setup>
import { onMounted, ref } from 'vue';
const modelValue = defineModel({ type: String, required: true });
const input = ref(null);
onMounted(() => {
    input.value.hasAttribute("autofocus") && input.value.focus();
});
defineExpose({ focus: () => input.value.focus() });
</script>

<template>
<input class="input" ref="input" v-model="modelValue" />
</template>
