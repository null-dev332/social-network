<script setup>
import { Head } from '@inertiajs/vue3';
import AdminNav from '@/Components/AdminNav.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
defineProps({ title: { type: String, required: true } });
</script>

<template>
<Head :title="title + &quot; • Admin&quot;" />
<AuthenticatedLayout>
  <div class="mx-auto max-w-5xl px-4 py-6 md:py-10">
    <h1 class="text-2xl font-bold">{{ title }}</h1>
    <AdminNav />
    <p v-if="$page.props.errors.user" class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{{ $page.props.errors.user }}</p>
    <slot></slot>
  </div>
</AuthenticatedLayout>
</template>
