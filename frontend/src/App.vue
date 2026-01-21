
<template>
  <div style="max-width: 980px; margin: 0 auto; padding: 16px;">
    <header style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:16px;">
      <div style="font-weight:700;">Reservations Demo</div>

      <nav style="display:flex; gap:10px; align-items:center;">
        <RouterLink v-if="isAuthed" to="/">Dashboard</RouterLink>
        <RouterLink v-if="isAuthed" to="/reservations/new">New Reservation</RouterLink>
        <button v-if="isAuthed" @click="logout" style="cursor:pointer;">Logout</button>
      </nav>
    </header>

    <RouterView />
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useAuthStore } from "./stores/auth";

const auth = useAuthStore();
const isAuthed = computed(() => auth.isAuthed);

async function logout() {
  await auth.logout();
}
</script>

<style>
a { text-decoration: none; }
a.router-link-active { font-weight: 700; }
</style>
