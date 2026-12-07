<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import { showPhotoPreview } from '@/photo-preview.js';
const props = defineProps({ post: Object });
const i = ref(null);
const form = useForm({ content: props.post.content, image: null, remove_image: false, _method: "put" });
function b(l) {
    const e = l.target.files[0] || null;
    if (e && e.size > 50 * 1024 * 1024) {
        form.setError("image", "The image can be at most 50 MB.");
        form.image = null;
        i.value = null;
        l.target.value = "";
        return;
    }
    form.clearErrors("image");
    form.image = e;
    form.remove_image = false;
    showPhotoPreview(e, form, i);
}
function h() {
    if (!form.content.trim()) {
        form.setError("content", "Write something first.");
        return;
    }
    form.post(route("posts.update", props.post.id), { forceFormData: true });
}
</script>

<template>
<Head title="Edit post" />
<AuthenticatedLayout>
  <div class="mx-auto max-w-xl px-4 py-6 md:py-10">
    <form class="card overflow-hidden" @submit.prevent="h">
      <div class="flex items-center justify-between border-b border-neutral-200 px-4 py-2.5">
        <Link class="text-sm" :href="route(&quot;posts.show&quot;, post.id)">Cancel</Link>
        <h1 class="font-semibold">Edit post</h1>
        <button class="text-sm font-semibold text-primary hover:text-primary-dark disabled:opacity-50" type="submit" :disabled="form.processing"> Done </button>
      </div>
      <img v-if="i" class="max-h-[420px] w-full bg-neutral-100 object-contain" :src="i" alt="" />
      <img v-else-if="post.image &amp;&amp; !form.remove_image" class="max-h-[420px] w-full bg-neutral-100 object-contain" :src="&quot;/storage/&quot; + post.image" alt="" />
      <div class="space-y-4 p-4">
        <div>
          <textarea class="input resize-none" rows="5" maxlength="2000" placeholder="Write a caption..." v-model="form.content"></textarea>
          <InputError class="mt-1" :message="form.errors.content" />
        </div>
        <div class="flex flex-wrap items-center gap-4 text-sm">
          <label class="btn-secondary cursor-pointer">
            {{ post.image ? "Change photo" : "Add photo" }}
             
            <input class="hidden" type="file" accept="image/*,.heic,.heif" @change="b" />
          </label>
          <label v-if="post.image &amp;&amp; !i" class="flex items-center gap-2 text-neutral-700">
            <input class="rounded border-neutral-300 text-primary focus:ring-primary" type="checkbox" v-model="form.remove_image" />
             Remove photo 
          </label>
        </div>
        <InputError :message="form.errors.image" />
      </div>
    </form>
  </div>
</AuthenticatedLayout>
</template>
