<script setup>
import { ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Avatar from '@/Components/Avatar.vue';
import Icon from '@/Components/Icon.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import { showPhotoPreview } from '@/photo-preview.js';
defineProps({ show: Boolean });
const emit = defineEmits(["close"]);
const w = (usePage()).props.auth.user;
const fileInput = ref(null);
const i = ref(null);
const form = useForm({ content: "", image: null });
function x(a) {
    const e = a.target.files[0];
    if (e) {
        if (e.size > 50 * 1024 * 1024) {
            form.setError("image", "The image can be at most 50 MB.");
            form.image = null;
            i.value = null;
            a.target.value = "";
            return;
        }
        form.clearErrors("image");
        form.image = e;
        showPhotoPreview(e, form, i);
    }
}
function v() {
    if (i.value) {
        URL.revokeObjectURL(i.value);
    }
    form.image = null;
    i.value = null;
    fileInput.value && (fileInput.value.value = "");
}
function k() {
    form.reset();
    form.clearErrors();
    v();
    emit("close");
}
function _() {
    if (!form.content.trim()) {
        form.setError("content", "Write something first.");
        return;
    }
    form.post(route("posts.store"), { forceFormData: true, preserveScroll: true, onSuccess: () => k() });
}
</script>

<template>
<Modal :show="show" max-width="xl" @close="k">
  <form @submit.prevent="_">
    <div class="flex items-center justify-between border-b border-neutral-200 px-4 py-2.5">
      <button class="text-sm" type="button" @click="k">Cancel</button>
      <h2 class="font-semibold">Create new post</h2>
      <button class="text-sm font-semibold text-primary hover:text-primary-dark disabled:opacity-50" type="submit" :disabled="form.processing"> Share </button>
    </div>
    <div v-if="i" class="relative bg-neutral-100">
      <img class="max-h-[420px] w-full object-contain" :src="i" alt="" />
      <button class="absolute right-3 top-3 rounded-full bg-black/60 p-1.5 text-white hover:bg-black/80" type="button" title="Remove photo" @click="v">
        <Icon class="h-4 w-4" name="close" />
      </button>
    </div>
    <div v-else class="flex flex-col items-center justify-center gap-3 border-b border-neutral-200 py-10">
      <Icon class="h-14 w-14 text-neutral-800" name="photo" />
      <p class="text-neutral-600">Add a photo to your post (optional)</p>
      <button class="btn-primary" type="button" @click="fileInput.click()"> Select from computer </button>
    </div>
    <input class="hidden" ref="fileInput" type="file" accept="image/*,.heic,.heif" @change="x" />
    <InputError class="px-4 pt-2" :message="form.errors.image" />
    <div class="p-4">
      <div class="mb-2 flex items-center gap-2">
        <Avatar :user="w" :size="28" />
        <span class="text-sm font-semibold">{{ w.name }}</span>
      </div>
      <textarea class="block w-full resize-none border-0 p-0 text-sm focus:ring-0" rows="4" maxlength="2000" placeholder="Write a caption..." v-model="form.content"></textarea>
      <div class="mt-1 flex justify-between">
        <InputError :message="form.errors.content" />
        <span class="ms-auto text-xs text-neutral-400">{{ form.content.length }}/2000 </span>
      </div>
    </div>
  </form>
</Modal>
</template>
