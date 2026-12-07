<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
const passwordInput = ref(null);
const currentPasswordInput = ref(null);
const form = useForm({ current_password: "", password: "", password_confirmation: "" });
const f = () => {
    form.put(route("password.update"), { preserveScroll: true, onSuccess: () => form.reset(), onError: () => {
        form.errors.password && (form.reset("password", "password_confirmation"), passwordInput.value.focus());
        form.errors.current_password && (form.reset("current_password"), currentPasswordInput.value.focus());
    } });
};
</script>

<template>
<section>
  <h2 class="text-base font-bold">Change password</h2>
  <p class="mt-1 text-sm text-neutral-500">Enter your current password first, then the new one.</p>
  <form class="mt-5 space-y-5" @submit.prevent="f">
    <div>
      <InputLabel for="current_password" value="Current password" />
      <TextInput id="current_password" ref="currentPasswordInput" type="password" autocomplete="current-password" v-model="form.current_password" />
      <InputError class="mt-1" :message="form.errors.current_password" />
    </div>
    <div>
      <InputLabel for="password" value="New password" />
      <TextInput id="password" ref="passwordInput" type="password" autocomplete="new-password" v-model="form.password" />
      <InputError class="mt-1" :message="form.errors.password" />
    </div>
    <div>
      <InputLabel for="password_confirmation" value="Confirm new password" />
      <TextInput id="password_confirmation" type="password" autocomplete="new-password" v-model="form.password_confirmation" />
      <InputError class="mt-1" :message="form.errors.password_confirmation" />
    </div>
    <div class="flex items-center gap-4">
      <PrimaryButton :disabled="form.processing">Change password</PrimaryButton>
      <Transition leave-active-class="transition" leave-to-class="opacity-0">
        <p v-if="form.recentlySuccessful" class="text-sm text-neutral-500">Saved.</p>
      </Transition>
    </div>
  </form>
</section>
</template>
