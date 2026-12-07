<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { showPhotoPreview } from '@/photo-preview.js';
const props = defineProps({ post: Object });
const preview = ref(null);
const form = useForm({ content: props.post.content, image: null, remove_image: false, _method: "put" });
function x(n) {
    form.image = n.target.files[0] || null;
    form.remove_image = false;
    showPhotoPreview(form.image, form, preview);
}
function b() {
    form.post(route("admin.posts.update", props.post.id), { forceFormData: true });
}
</script>

<template>
<AdminLayout title="Edit post">
  <form class="card max-w-xl space-y-4 p-6" @submit.prevent="b">
    <p v-if="post.author" class="text-sm text-neutral-500">
       Posted by 
      <span class="font-semibold text-neutral-900">{{ post.author }}</span>
    </p>
    <div>
      <textarea class="input resize-none" rows="5" maxlength="2000" v-model="form.content"></textarea>
      <InputError class="mt-1" :message="form.errors.content" />
    </div>
    <img v-if="(preview || post.image) &amp;&amp; !form.remove_image" class="max-h-64 rounded-lg" :src="preview || &quot;/storage/&quot; + post.image" alt="" />
    <label v-if="post.image" class="flex items-center gap-2 text-sm">
      <input class="rounded border-neutral-300 text-primary focus:ring-primary" type="checkbox" v-model="form.remove_image" />
       Remove photo 
    </label>
    <div>
      <input class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-neutral-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold" type="file" accept="image/*,.heic,.heif" @change="x" />
      <InputError class="mt-1" :message="form.errors.image" />
    </div>
    <div class="flex items-center gap-4">
      <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
      <Link class="text-sm text-neutral-500 hover:text-neutral-900" :href="route(&quot;admin.posts.index&quot;)">Cancel</Link>
    </div>
  </form>
</AdminLayout>
</template>
