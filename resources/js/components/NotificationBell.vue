<!-- resources/js/components/NotificationBell.vue -->
<template>
  <div class="dropdown">
    <button class="btn btn-link dropdown-toggle position-relative" type="button" data-bs-auto-close="outside" data-bs-toggle="dropdown">
      <i class="bi bi-bell fs-4"></i>
      <span v-if="unreadCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        {{ unreadCount }}
      </span>
    </button>

    <div class="dropdown-menu dropdown-menu-end p-0" style="min-width: 380px;">
      <!-- Header -->
      <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom bg-light">
        <div class="nav nav-pills gap-2">
          <button class="btn btn-sm" :class="tab==='unread' ? 'btn-primary' : 'btn-outline-primary'" @click="tab='unread'">
            Unread <span class="badge bg-danger ms-1">{{ unreadCount }}</span>
          </button>
          <button class="btn btn-sm" :class="tab==='all' ? 'btn-primary' : 'btn-outline-primary'" @click="tab='all'; if(!all.length) loadAll()">
            All
          </button>
        </div>
        <div class="d-flex gap-2">
          <button v-if="unreadCount" class="btn btn-sm btn-outline-secondary" @click.stop="markAll">Mark all</button>
          <button class="btn btn-sm btn-outline-secondary" @click="refresh" :disabled="loading">
            <i class="bi bi-arrow-clockwise"></i>
          </button>
        </div>
      </div>

      <!-- Body -->
      <div class="p-0" style="max-height: 420px; overflow:auto;">
        <div v-if="loading" class="p-3">
          <div v-for="i in 4" :key="i" class="placeholder-wave mb-2">
            <div class="placeholder col-12" style="height: 56px;"></div>
          </div>
        </div>

        <!-- Unread tab -->
        <ul v-else-if="tab==='unread'" class="list-group list-group-flush">
          <li v-if="!unread.length" class="list-group-item text-center text-muted py-4">
            <i class="bi bi-inbox mb-2 d-block fs-3"></i> You’re all caught up
          </li>

          <button
            v-for="n in unread"
            :key="n.id"
            type="button"
            class="list-group-item list-group-item-action text-start"
            @click="markRead(n.id)"
          >
            <div class="d-flex">
              <div class="me-3 d-flex align-items-start">
                <span class="badge rounded-pill" :class="typeBadge(n.data?.type)">
                  <i :class="typeIcon(n.data?.type)"></i>
                </span>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between">
                  <strong class="text-capitalize">{{ n.data?.type ?? 'notification' }}</strong>
                  <small class="text-muted" :title="fmtAbs(n.created_at)">{{ fmtRel(n.created_at) }}</small>
                </div>
                <div class="text-muted small">{{ n.data?.text ?? '' }}</div>
                <div class="small" :class="isExpired(n) ? 'text-danger' : 'text-muted'">
                  {{ expiryLabel(n) }}
                </div>
              </div>
            </div>
          </button>
        </ul>

        <!-- All tab -->
        <ul v-else class="list-group list-group-flush">
          <li v-if="!all.length" class="list-group-item text-center text-muted py-4">
            <i class="bi bi-card-text mb-2 d-block fs-3"></i> No notifications yet
          </li>

          <li v-for="n in all" :key="n.id" class="list-group-item">
            <div class="d-flex">
              <div class="me-3 d-flex align-items-start">
                <span class="badge rounded-pill" :class="typeBadge(n.data?.type)">
                  <i :class="typeIcon(n.data?.type)"></i>
                </span>
              </div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between">
                  <div>
                    <strong class="text-capitalize">{{ n.data?.type ?? 'notification' }}</strong>
                    <span v-if="!n.read_at" class="badge bg-danger ms-2 align-middle">●</span>
                  </div>
                  <small class="text-muted" :title="fmtAbs(n.created_at)">{{ fmtRel(n.created_at) }}</small>
                </div>
                <div class="text-muted small mb-1">{{ n.data?.text ?? '' }}</div>
                <div class="small mb-2" :class="isExpired(n) ? 'text-danger' : 'text-muted'">
                  {{ expiryLabel(n) }}
                </div>

                <div class="d-flex gap-2">
                  <button v-if="!n.read_at" class="btn btn-sm btn-outline-primary" @click="markRead(n.id)">
                    Mark as read
                  </button>
                  <span v-else class="text-success small">Read {{ fmtRel(n.read_at) }}</span>
                </div>
              </div>
            </div>
          </li>

          <li v-if="hasMore" class="list-group-item text-center">
            <button class="btn btn-sm btn-outline-secondary" @click="loadMore" :disabled="loadingMore">
              <span v-if="!loadingMore">Load more</span>
              <span v-else class="spinner-border spinner-border-sm"></span>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted,computed } from 'vue'
import axios from 'axios'

const tab = ref('unread')
const unreadCount = ref(0)
const unread = ref([])
const all = ref([])
const loading = ref(false)
const loadingMore = ref(false)
const nextPageUrl = ref(null)

function typeIcon(type) {
  switch ((type || '').toLowerCase()) {
    case 'marketing': return 'bi bi-megaphone'
    case 'invoices':  return 'bi bi-receipt'
    case 'system':    return 'bi bi-gear'
    default:          return 'bi bi-bell'
  }
}
function typeBadge(type) {
  switch ((type || '').toLowerCase()) {
    case 'marketing': return 'text-bg-info'
    case 'invoices':  return 'text-bg-warning'
    case 'system':    return 'text-bg-secondary'
    default:          return 'text-bg-primary'
  }
}

function isExpired(n) {
  const e = n.data?.expires_at
  return e ? new Date(e) < new Date() : false
}
function expiryLabel(n) {
  const e = n.data?.expires_at
  if (!e) return 'No expiry'
  const d = new Date(e)
  return (d < new Date()) ? `Expired ${fmtRel(e)}` : `Expires ${fmtRel(e)}`
}

function fmtRel(ts) { return new Date(ts).toLocaleString() }
function fmtAbs(ts)  { return new Date(ts).toString() }

async function loadUnread() {
  const { data } = await axios.get('/notifications')
  unreadCount.value = data.unread_count
  unread.value = data.unread
}
async function loadAll(url = '/notifications?scope=all') {
  const res = await axios.get(url)
  const payload = res.data
  if (url.includes('scope=all') && !url.includes('page=')) {
    all.value = payload.data || []
  } else {
    all.value = all.value.concat(payload.data || [])
  }
  nextPageUrl.value = payload.next_page_url
}
async function loadMore() {
  if (!nextPageUrl.value) return
  loadingMore.value = true
  try { await loadAll(nextPageUrl.value) } finally { loadingMore.value = false }
}
async function refresh() {
  loading.value = true
  try {
    await loadUnread()
    if (tab.value === 'all') await loadAll()
  } finally {
    loading.value = false
  }
}
async function markRead(id) {
  await axios.post(`/notifications/${id}/read`)
  unread.value = unread.value.filter(n => n.id !== id)
  unreadCount.value = Math.max(0, unreadCount.value - 1)
  const idx = all.value.findIndex(n => n.id === id)
  if (idx >= 0) all.value[idx] = { ...all.value[idx], read_at: new Date().toISOString() }
}
async function markAll() {
  await axios.post('/notifications/read-all')
  unread.value = []
  unreadCount.value = 0
  all.value = all.value.map(n => ({ ...n, read_at: n.read_at ?? new Date().toISOString() }))
}

onMounted(async () => {
  loading.value = true
  try { await loadUnread() } finally { loading.value = false }
})

const hasMore = computed(() => !!nextPageUrl.value)
</script>
