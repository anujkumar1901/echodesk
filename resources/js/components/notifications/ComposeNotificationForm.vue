<template>
  <div class="card p-4">
    <form @submit.prevent="submit">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Type</label>
          <select v-model="form.type" class="form-select" required>
            <option value="marketing">Marketing</option>
            <option value="invoices">Invoices</option>
            <option value="system">System</option>
          </select>
        </div>

        <div class="col-md-8">
          <label class="form-label">Short text</label>
          <input v-model="form.text" type="text" maxlength="255" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Expiration (optional)</label>
          <input v-model="form.expires_at" type="datetime-local" class="form-control">
        </div>

        <div class="col-md-8">
          <label class="form-label d-block">Destination</label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" id="destAll" value="all" v-model="form.destination">
            <label class="form-check-label" for="destAll">All users</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" id="destUser" value="user" v-model="form.destination">
            <label class="form-check-label" for="destUser">Specific user</label>
          </div>

          <div v-if="form.destination==='user'" class="mt-2">
            <input class="form-control" placeholder="Search by name or email" v-model="query" @input="search">
            <div class="list-group mt-1" v-if="results.length">
              <button type="button" class="list-group-item list-group-item-action"
                      v-for="u in results" :key="u.id" @click="pick(u)">
                {{ u.name }} — {{ u.email }}
              </button>
            </div>
            <div class="form-text" v-if="pickedUser">
              Selected: <strong>{{ pickedUser.name }}</strong> (id: {{ pickedUser.id }})
            </div>
          </div>
        </div>
      </div>

      <button class="btn btn-primary mt-3" :disabled="loading">Send</button>

      <div v-if="success" class="alert alert-success mt-3">{{ success }}</div>
      <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import axios from 'axios'

const form = reactive({
  type: 'marketing',
  text: '',
  expires_at: '',       // will be sent as local datetime string; backend normalizes
  destination: 'all',
  user_id: null,
})

const loading = ref(false)
const success = ref('')
const error = ref('')

const query = ref('')
const results = ref([])
const pickedUser = ref(null)

async function search() {
  if (!query.value) { results.value = []; return }
  const { data } = await axios.get('/users/search', { params: { q: query.value } })
  results.value = data
}
function pick(u) {
  pickedUser.value = u
  form.user_id = u.id
  results.value = []
  query.value = `${u.name} — ${u.email}`
}

async function submit() {
  success.value = ''; error.value = ''; loading.value = true
  try {
    const payload = { ...form }
    if (payload.destination === 'user' && !payload.user_id) {
      throw new Error('Please select a user')
    }
    await axios.post('/admin/notifications', payload)
    success.value = 'Notification(s) sent'
    // reset minimal
    form.text = ''
  } catch (e) {
    error.value = e.response?.data?.message || e.message || 'Failed to send'
  } finally {
    loading.value = false
  }
}
</script>
