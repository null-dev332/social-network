<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
const props = defineProps({ comment: Object });
const form = useForm({ content: props.comment.content });
function c() {
    form.put(route("admin.comments.update", props.comment.id));
}
</script>

<template>
<AdminLayout title="Edit comment">
  <form class="card max-w-xl space-y-4 p-6" @submit.prevent="c">
    <p v-if="comment.author" class="text-sm text-neutral-500">
       Written by 
      <span class="font-semibold text-neutral-900">{{ comment.author }}</span>
    </p>
    <div>
      <textarea class="input resize-none" rows="4" maxlength="500" v-model="form.content"></textarea>
      <InputError class="mt-1" :message="form.errors.content" />
    </div>
    <div class="flex items-center gap-4">
      <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
      <Link class="text-sm text-neutral-500 hover:text-neutral-900" :href="route(&quot;admin.comments.index&quot;)">Cancel</Link>
    </div>
  </form>
</AdminLayout>
</template>
