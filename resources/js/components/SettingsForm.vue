<template>
  <div class="card p-4">
    <form @submit.prevent="saveSettings">
      <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" v-model="form.notifications_enabled" id="notifSwitch">
        <label class="form-check-label" for="notifSwitch">Enable On-Screen Notifications</label>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" v-model="form.email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Phone Number</label>
        <input type="tel" v-model="form.phone" class="form-control" placeholder="+14155552671">
      </div>

      <button type="submit" class="btn btn-primary" :disabled="loading">
        Save
      </button>

      <div v-if="success" class="alert alert-success mt-3">{{ success }}</div>
      <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import axios from 'axios';

const form = reactive({
  notifications_enabled: false,
  email: '',
  phone: ''
})
const success = ref('')
const error = ref('')
const loading = ref(false)

onMounted(async () => {
  // Pre-fill from current user
  const { data } = await axios.get('/user') 
  form.notifications_enabled = data.notifications_enabled
  form.email = data.email
  form.phone = data.phone
})

async function saveSettings() {
  loading.value = true
  success.value = ''
  error.value = ''
  try {
    await axios.post('/settings', form)
    success.value = 'Settings updated successfully'
  } catch (e) {
    error.value = e.response?.data?.message || 'Error updating settings'
  } finally {
    loading.value = false
  }
}
</script>
