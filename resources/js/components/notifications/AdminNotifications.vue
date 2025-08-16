<template>
  <div class="card p-3">
    <!-- Filters -->
    <form class="row g-2 align-items-end mb-3" @submit.prevent="load(1)">
      <div class="col-sm-4">
        <label class="form-label">User</label>
        <div class="input-group">
          <input class="form-control" placeholder="Search user…" v-model="userQuery" @input="searchUsers" />
          <button class="btn btn-outline-secondary" type="button" @click="clearUser">Clear</button>
        </div>
        <div class="list-group position-absolute z-3" v-if="userResults.length">
          <button type="button" class="list-group-item list-group-item-action"
                  v-for="u in userResults" :key="u.id" @click="pickUser(u)">
            {{ u.name }} — {{ u.email }}
          </button>
        </div>
        <div class="form-text" v-if="filters.user_id">
          Selected: <strong>{{ selectedUser?.name }}</strong>
        </div>
      </div>

      <div class="col-sm-2">
        <label class="form-label">Type</label>
        <select class="form-select" v-model="filters.type">
          <option value="">All</option>
          <option value="marketing">Marketing</option>
          <option value="invoices">Invoices</option>
          <option value="system">System</option>
        </select>
      </div>

      <div class="col-sm-2">
        <label class="form-label">Status</label>
        <select class="form-select" v-model="filters.status">
          <option value="all">All</option>
          <option value="unread">Unread</option>
          <option value="read">Read</option>
        </select>
      </div>

      <div class="col-sm-3">
        <label class="form-label">Search text</label>
        <input class="form-control" placeholder="Text / name / email" v-model="filters.q" />
      </div>

      <div class="col-sm-1 form-check mt-4">
        <input id="hideExp" class="form-check-input" type="checkbox" v-model="filters.hide_expired" />
        <label for="hideExp" class="form-check-label">Hide expired</label>
      </div>

      <div class="col-12">
        <button class="btn btn-primary">Apply</button>
        <button class="btn btn-outline-secondary ms-2" type="button" @click="reset">Reset</button>
      </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Created</th>
            <th>User</th>
            <th>Type</th>
            <th>Text</th>
            <th>Expires</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="n in rows" :key="n.id">
            <td>{{ d(n.created_at) }}</td>
            <td>
              <div class="fw-medium">{{ n.user_name ?? '—' }}</div>
              <div class="text-muted small">{{ n.user_email ?? '' }}</div>
            </td>
            <td><span class="badge text-bg-secondary text-capitalize">{{ n.type ?? '—' }}</span></td>
            <td class="text-truncate" style="max-width: 420px">{{ n.text ?? '—' }}</td>
            <td>{{ n.expires_at ? d(n.expires_at) : '—' }}</td>
            <td>
              <span :class="n.read_at ? 'badge bg-success' : 'badge bg-danger'">
                {{ n.read_at ? 'Read' : 'Unread' }}
              </span>
              <div v-if="n.read_at" class="small text-muted">{{ d(n.read_at) }}</div>
            </td>
          </tr>
          <tr v-if="!loading && rows.length === 0">
            <td colspan="6" class="text-center text-muted py-4">No notifications</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center">
      <div class="text-muted small">
        Page {{ page }} / {{ lastPage }} • Total {{ total }}
      </div>
      <div>
        <button class="btn btn-outline-secondary btn-sm me-2" :disabled="page<=1" @click="load(page-1)">Prev</button>
        <button class="btn btn-outline-secondary btn-sm" :disabled="page>=lastPage" @click="load(page+1)">Next</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'

const rows = ref([])
const page = ref(1)
const lastPage = ref(1)
const total = ref(0)
const loading = ref(false)

const filters = reactive({
  user_id: null,
  type: '',
  status: 'all',
  q: '',
  hide_expired: true,
})

const userQuery = ref('')
const userResults = ref([])
const selectedUser = ref(null)

async function searchUsers() {
  if (!userQuery.value.trim()) { userResults.value = []; return }
  const { data } = await axios.get('/admin/users/search', { params: { q: userQuery.value } })
  userResults.value = data
}
function pickUser(u) {
  selectedUser.value = u
  filters.user_id = u.id
  userQuery.value = `${u.name} — ${u.email}`
  userResults.value = []
}
function clearUser() {
  selectedUser.value = null
  filters.user_id = null
  userQuery.value = ''
  userResults.value = []
}

async function load(p = 1) {
  loading.value = true
  const { data } = await axios.get('/admin/notifications/list', {
    params: { ...filters, page: p }
  })
  rows.value = data.data
  page.value = data.current_page
  lastPage.value = data.last_page
  total.value = data.total
  loading.value = false
}

function reset() {
  filters.user_id = null
  filters.type = ''
  filters.status = 'all'
  filters.q = ''
  filters.hide_expired = true
  clearUser()
  load(1)
}

function d(ts) { return new Date(ts).toLocaleString() }

onMounted(() => load(1))
</script>
