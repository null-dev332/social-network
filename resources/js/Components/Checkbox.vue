<script setup>
import { computed } from 'vue';
const props = defineProps({ checked: { type: [Array, Boolean], required: true }, value: { default: null } });
const emit = defineEmits(["update:checked"]);
const proxyChecked = computed({ get() {
    return props.checked;
}, set(r) {
    emit("update:checked", r);
} });
</script>

<template>
<input class="rounded border-neutral-300 text-primary focus:ring-primary" type="checkbox" :value="value" v-model="proxyChecked" />
</template>
