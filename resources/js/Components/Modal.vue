<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
const props = defineProps({ show: { type: Boolean, default: false }, maxWidth: { type: String, default: "2xl" }, closeable: { type: Boolean, default: true } });
const emit = defineEmits(["close"]);
const dialog = ref();
const l = ref(props.show);
watch(() => props.show, () => {
    props.show ? (document.body.style.overflow = "hidden", l.value = true, dialog.value?.showModal()) : (document.body.style.overflow = "", setTimeout(() => {
        dialog.value?.close();
        l.value = false;
    }, 200));
});
const n = () => {
    props.closeable && emit("close");
};
const r = (s) => {
    s.key === "Escape" && (s.preventDefault(), props.show && n());
};
onMounted(() => document.addEventListener("keydown", r));
onUnmounted(() => {
    document.removeEventListener("keydown", r);
    document.body.style.overflow = "";
});
const p = computed(() => ({ sm: "sm:max-w-sm", md: "sm:max-w-md", lg: "sm:max-w-lg", xl: "sm:max-w-xl", "2xl": "sm:max-w-2xl" })[props.maxWidth]);
</script>

<template>
<dialog class="z-50 m-0 min-h-full min-w-full overflow-y-auto bg-transparent backdrop:bg-transparent" ref="dialog">
  <div class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0" scroll-region="">
    <Transition enter-active-class="ease-out duration-300" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="ease-in duration-200" leave-from-class="opacity-100" leave-to-class="opacity-0" persisted="">
      <div class="fixed inset-0 transform transition-all" @click="n" v-show="show">
        <div class="absolute inset-0 bg-black/60"></div>
      </div>
    </Transition>
    <Transition enter-active-class="ease-out duration-300" enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to-class="opacity-100 translate-y-0 sm:scale-100" leave-active-class="ease-in duration-200" leave-from-class="opacity-100 translate-y-0 sm:scale-100" leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" persisted="">
      <div class="mb-6 transform overflow-hidden rounded-xl bg-white shadow-xl transition-all sm:mx-auto sm:mt-16 sm:w-full" :class="p" v-show="show">
        <slot v-if="l"></slot>
      </div>
    </Transition>
  </div>
</dialog>
</template>
