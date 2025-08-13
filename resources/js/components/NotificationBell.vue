<template>
  <div class="dropdown">
    <button class="btn btn-link dropdown-toggle position-relative" type="button" data-bs-toggle="dropdown">
      <i class="bi bi-bell fs-4"></i>
      <span v-if="unreadCount"
            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        {{ unreadCount }}
      </span>
    </button>

    <ul class="dropdown-menu dropdown-menu-end p-0" style="min-width: 320px;">
      <li v-if="unread.length" class="list-group list-group-flush">
        <button v-for="n in unread" :key="n.id"
                class="list-group-item list-group-item-action text-start"
                @click="markRead(n.id)">
          <div class="d-flex justify-content-between">
            <strong>{{ n.data?.title ?? 'Notification' }}</strong>
            <small class="text-muted">{{ new Date(n.created_at).toLocaleString() }}</small>
          </div>
          <div class="text-muted">{{ n.data?.body ?? '' }}</div>
        </button>
      </li>
      <li v-else class="p-3 text-center text-muted">No unread notifications</li>
      <li class="border-top p-2 text-end">
        <button class="btn btn-sm btn-outline-secondary" @click="markAll">Mark all read</button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const unreadCount = ref(0)
const unread = ref([])

async function load() {
  const { data } = await axios.get('/notifications')
  unreadCount.value = data.unread_count
  unread.value = data.unread
}
async function markRead(id) {
  await axios.post(`/notifications/${id}/read`)
  await load()
}
async function markAll() {
  await axios.post('/notifications/read-all')
  await load()
}
onMounted(load)
</script>
