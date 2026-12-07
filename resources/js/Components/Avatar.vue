<script setup>
import { computed } from 'vue';
const props = defineProps({ user: { type: Object, required: true }, size: { type: Number, default: 32 } });
const r = ["bg-rose-200 text-rose-800", "bg-amber-200 text-amber-800", "bg-emerald-200 text-emerald-800", "bg-sky-200 text-sky-800", "bg-violet-200 text-violet-800", "bg-orange-200 text-orange-800", "bg-teal-200 text-teal-800"];
const a = computed(() => {
    const e = ((props.user.name || "?").trim()).split(/\s+/);
    const n = e[0]?.[0] || "";
    const i = e.length > 1 ? e[e.length - 1][0] : "";
    return (n + i).toUpperCase();
});
const l = computed(() => r[(props.user.id || 0) % r.length]);
</script>

<template>
<span class="inline-flex shrink-0 select-none items-center justify-center rounded-full font-semibold" :class="l" :style="{ width: size + &quot;px&quot;, height: size + &quot;px&quot;, fontSize: Math.round(size * 0.38) + &quot;px&quot; }">{{ a }}</span>
</template>
