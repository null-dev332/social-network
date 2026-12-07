<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
const props = defineProps({ message: Object });
const form = useForm({ content: props.message.content });
function d() {
    form.put(route("admin.messages.update", props.message.id));
}
</script>

<template>
<AdminLayout title="Edit message">
  <form class="card max-w-xl space-y-4 p-6" @submit.prevent="d">
    <p class="text-sm text-neutral-500">
      <span class="font-semibold text-neutral-900">{{ message.sender }}</span>
       → 
      <span class="font-semibold text-neutral-900">{{ message.receiver }}</span>
    </p>
    <div>
      <textarea class="input resize-none" rows="4" maxlength="1000" v-model="form.content"></textarea>
      <InputError class="mt-1" :message="form.errors.content" />
    </div>
    <div class="flex items-center gap-4">
      <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
      <Link class="text-sm text-neutral-500 hover:text-neutral-900" :href="route(&quot;admin.messages.index&quot;)">Cancel</Link>
    </div>
  </form>
</AdminLayout>
</template>
