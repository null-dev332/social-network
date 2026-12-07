<script setup>
import { nextTick, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
const o = ref(false);
const passwordInput = ref(null);
const form = useForm({ password: "" });
const y = () => {
    o.value = true;
    nextTick(() => passwordInput.value.focus());
};
const m = () => {
    form.delete(route("profile.destroy"), { preserveScroll: true, onSuccess: () => d(), onError: () => passwordInput.value.focus(), onFinish: () => form.reset() });
};
const d = () => {
    o.value = false;
    form.clearErrors();
    form.reset();
};
</script>

<template>
<section>
  <h2 class="text-base font-bold">Delete account</h2>
  <p class="mt-1 text-sm text-neutral-500"> This deletes your account together with your posts, comments and messages. It can't be undone. </p>
  <button class="mt-4 text-sm font-semibold text-red-500 hover:text-red-600" type="button" @click="y"> Delete my account </button>
  <Modal :show="o" max-width="md" @close="d">
    <div class="p-6">
      <h2 class="text-lg font-semibold">Delete your account?</h2>
      <p class="mt-1 text-sm text-neutral-500">Enter your password to confirm.</p>
      <div class="mt-5">
        <InputLabel class="sr-only" for="password" value="Password" />
        <TextInput id="password" ref="passwordInput" type="password" placeholder="Password" v-model="form.password" @keyup.enter="m" />
        <InputError class="mt-1" :message="form.errors.password" />
      </div>
      <div class="mt-6 flex justify-end gap-2">
        <SecondaryButton @click="d">Cancel</SecondaryButton>
        <DangerButton :disabled="form.processing" @click="m">Delete account</DangerButton>
      </div>
    </div>
  </Modal>
</section>
</template>
