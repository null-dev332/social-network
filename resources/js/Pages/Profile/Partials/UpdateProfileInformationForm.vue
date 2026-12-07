<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3';
import Avatar from '@/Components/Avatar.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
defineProps({ mustVerifyEmail: { type: Boolean }, status: { type: String } });
const l = (usePage()).props.auth.user;
const form = useForm({ name: l.name, email: l.email, bio: l.bio || "" });
</script>

<template>
<section>
  <h2 class="mb-4 text-base font-bold">Edit profile</h2>
  <div class="mb-6 flex items-center gap-4 rounded-2xl bg-neutral-100 p-4">
    <Avatar :user="l" :size="56" />
    <div class="min-w-0">
      <p class="truncate font-bold">{{ l.name }}</p>
      <p class="truncate text-sm text-neutral-500">{{ l.email }}</p>
    </div>
  </div>
  <form class="space-y-5" @submit.prevent="form.patch(route(&quot;profile.update&quot;))">
    <div>
      <InputLabel for="name" value="Name" />
      <TextInput id="name" type="text" required="" autocomplete="name" v-model="form.name" />
      <InputError class="mt-1" :message="form.errors.name" />
    </div>
    <div>
      <InputLabel for="email" value="Email" />
      <TextInput id="email" type="email" required="" autocomplete="username" v-model="form.email" />
      <InputError class="mt-1" :message="form.errors.email" />
    </div>
    <div>
      <InputLabel for="bio" value="Bio" />
      <textarea class="input resize-none" id="bio" rows="3" maxlength="500" placeholder="Tell people a bit about yourself" v-model="form.bio"></textarea>
      <div class="mt-1 flex">
        <InputError :message="form.errors.bio" />
        <span class="ms-auto text-xs text-neutral-400">{{ form.bio.length }}/500</span>
      </div>
    </div>
    <div v-if="mustVerifyEmail &amp;&amp; l.email_verified_at === null" class="text-sm">
      <p>
         Your email isn't verified yet. 
        <Link class="font-semibold text-primary hover:text-primary-dark" :href="route(&quot;verification.send&quot;)" method="post" as="button"> Send the link again </Link>
      </p>
      <p class="mt-2 text-green-600" v-show="status === &quot;verification-link-sent&quot;"> A new verification link has been sent. </p>
    </div>
    <div class="flex items-center gap-4">
      <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
      <Transition leave-active-class="transition" leave-to-class="opacity-0">
        <p v-if="form.recentlySuccessful" class="text-sm text-neutral-500">Saved.</p>
      </Transition>
    </div>
  </form>
</section>
</template>
