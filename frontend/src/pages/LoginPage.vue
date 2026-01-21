<template>
  <div style="max-width:420px; margin:40px auto;">
    <h2>Login</h2>

    <form @submit.prevent="onSubmit" style="display:flex; flex-direction:column; gap:10px;">
      <label>
        Email
        <input v-model="email" type="email" required style="width:100%; padding:8px;" />
      </label>

      <label>
        Password
        <input v-model="password" type="password" required style="width:100%; padding:8px;" />
      </label>

      <button :disabled="auth.loading" style="padding:10px; cursor:pointer;">
        {{ auth.loading ? "Logging in..." : "Login" }}
      </button>

      <p v-if="auth.error" style="color:crimson;">{{ auth.error }}</p>

      <div style="font-size: 12px; opacity:.8; margin-top:8px;">
        Demo users:
        <div><b>admin@demo.test</b> / password</div>
        <div><b>manager@demo.test</b> / password</div>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const router = useRouter();
const auth = useAuthStore();

const email = ref("admin@demo.test");
const password = ref("password");

async function onSubmit() {
  const ok = await auth.login({ email: email.value, password: password.value });
  if (ok) router.push("/");
}
</script>
