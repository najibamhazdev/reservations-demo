<template>
  <div>
    <h2>Reservations</h2>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin:12px 0;">
      <input v-model="filters.search" placeholder="Search name/email/phone" style="padding:8px; min-width:240px;" />
      <select v-model="filters.status" style="padding:8px;">
        <option value="">All statuses</option>
        <option value="confirmed">confirmed</option>
        <option value="pending">pending</option>
        <option value="cancelled">cancelled</option>
      </select>
      <input v-model="filters.from" type="date" style="padding:8px;" />
      <input v-model="filters.to" type="date" style="padding:8px;" />
      <button @click="load(1)" style="padding:8px; cursor:pointer;">Apply</button>
    </div>

    <div v-if="loading">Loading...</div>
    <div v-if="error" style="color:crimson;">{{ error }}</div>

    <table v-if="items.length" border="1" cellpadding="8" style="border-collapse:collapse; width:100%;">
      <thead>
        <tr>
          <th>ID</th>
          <th>Venue</th>
          <th>Customer</th>
          <th>Start</th>
          <th>End</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="r in items" :key="r.id">
          <td>{{ r.id }}</td>
          <td>{{ r.venue?.name || r.venue_id }}</td>
          <td>
            <div><b>{{ r.customer_name }}</b></div>
            <div style="font-size:12px; opacity:.8;">{{ r.customer_email }} {{ r.customer_phone }}</div>
          </td>
          <td>{{ formatDT(r.start_at) }}</td>
          <td>{{ formatDT(r.end_at) }}</td>
          <td>{{ r.status }}</td>
          <td>
            <button
              v-if="r.status !== 'cancelled'"
              @click="cancelReservation(r)"
              style="cursor:pointer;"
            >
              Cancel
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="meta" style="display:flex; gap:8px; margin-top:12px; align-items:center;">
      <button :disabled="meta.current_page <= 1" @click="load(meta.current_page - 1)">Prev</button>
      <div>Page {{ meta.current_page }} / {{ meta.last_page }}</div>
      <button :disabled="meta.current_page >= meta.last_page" @click="load(meta.current_page + 1)">Next</button>
    </div>

    <div v-if="!items.length && !loading" style="opacity:.8; margin-top:12px;">
      No reservations yet.
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import http from "../api/http";

const loading = ref(false);
const error = ref(null);

const items = ref([]);
const meta = ref(null);

const filters = reactive({
  search: "",
  status: "",
  from: "",
  to: "",
});

function formatDT(s) {
  try {
    return new Date(s).toLocaleString();
  } catch {
    return s;
  }
}

async function load(page = 1) {
  loading.value = true;
  error.value = null;

  try {
    const params = { page };
    if (filters.search) params.search = filters.search;
    if (filters.status) params.status = filters.status;
    if (filters.from) params.from = filters.from;
    if (filters.to) params.to = filters.to;

    const res = await http.get("/reservations", { params });
    items.value = res.data.data;
    meta.value = {
      current_page: res.data.current_page,
      last_page: res.data.last_page,
    };
  } catch (e) {
    error.value = e?.response?.data?.message || "Failed to load reservations";
  } finally {
    loading.value = false;
  }
}

async function cancelReservation(r) {
  if (!confirm(`Cancel reservation #${r.id}?`)) return;

  try {
    await http.post(`/reservations/${r.id}/cancel`);
    await load(meta.value?.current_page || 1);
  } catch (e) {
    alert(e?.response?.data?.message || "Cancel failed");
  }
}

onMounted(() => load(1));
</script>
