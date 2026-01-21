<template>
  <div style="max-width:600px;">
    <h2>New Reservation</h2>

    <form @submit.prevent="submit" style="display:flex; flex-direction:column; gap:10px;">
      <label>
        Customer name
        <input v-model="form.customer_name" required style="width:100%; padding:8px;" />
      </label>

      <label>
        Email (optional)
        <input v-model="form.customer_email" type="email" style="width:100%; padding:8px;" />
      </label>

      <label>
        Phone (optional)
        <input v-model="form.customer_phone" style="width:100%; padding:8px;" />
      </label>

      <div style="display:flex; gap:10px;">
        <label style="flex:1;">
          Start
          <input v-model="form.start_at" type="datetime-local" required style="width:100%; padding:8px;" />
        </label>

        <label style="flex:1;">
          End
          <input v-model="form.end_at" type="datetime-local" required style="width:100%; padding:8px;" />
        </label>
      </div>

      <button :disabled="loading" style="padding:10px; cursor:pointer;">
        {{ loading ? "Creating..." : "Create reservation" }}
      </button>

      <p v-if="error" style="color:crimson;">{{ error }}</p>
      <p v-if="success" style="color:green;">Created! Reservation #{{ successId }}</p>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import http from "../api/http";

const loading = ref(false);
const error = ref(null);
const success = ref(false);
const successId = ref(null);

// datetime-local returns "YYYY-MM-DDTHH:mm"
function toMysqlDateTime(v) {
  if (!v) return null;
  return v.replace("T", " ") + ":00";
}

const form = reactive({
  customer_name: "",
  customer_email: "",
  customer_phone: "",
  start_at: "",
  end_at: "",
});

async function submit() {
  loading.value = true;
  error.value = null;
  success.value = false;

  try {
    const payload = {
      customer_name: form.customer_name,
      customer_email: form.customer_email || null,
      customer_phone: form.customer_phone || null,
      start_at: toMysqlDateTime(form.start_at),
      end_at: toMysqlDateTime(form.end_at),
    };

    const res = await http.post("/reservations", payload);
    success.value = true;
    successId.value = res.data.id;

    form.customer_name = "";
    form.customer_email = "";
    form.customer_phone = "";
    form.start_at = "";
    form.end_at = "";
  } catch (e) {
    // Laravel validation shape: { errors: { field: [...] } }
    const errors = e?.response?.data?.errors;
    if (errors) {
      const firstKey = Object.keys(errors)[0];
      error.value = errors[firstKey][0];
    } else {
      error.value = e?.response?.data?.message || "Create failed";
    }
  } finally {
    loading.value = false;
  }
}
</script>
