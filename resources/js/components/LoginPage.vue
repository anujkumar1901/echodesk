<template>
  <div class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
      <div class="text-center mb-4">
        <h3 class="fw-bold">Welcome Back</h3>
        <p class="text-muted">Please sign in to your account</p>
      </div>

      <form @submit.prevent="login">
        <div class="mb-3">
          <label class="form-label">Email address</label>
          <input
            v-model="email"
            type="email"
            class="form-control"
            placeholder="Enter your email"
            required
          />
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input
            v-model="password"
            type="password"
            class="form-control"
            placeholder="Enter your password"
            required
          />
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Login
        </button>
      </form>

      <p v-if="error" class="text-danger mt-3">{{ error }}</p>

      <div class="text-center mt-3">
        <small>
          Don't have an account? 
          <a href="/register" class="text-decoration-none">Sign up</a>
        </small>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const email = ref('')
const password = ref('')
const error = ref('')

async function login() {
  try {
    await axios.post('/login', {
      email: email.value,
      password: password.value
    })
    window.location.href = '/home'
  } catch (err) {
    error.value = err.response?.data?.message || 'Login failed'
  }
}
</script>

<style scoped>
body {
  background: linear-gradient(135deg, #6a11cb, #2575fc);
}
.card {
  border-radius: 1rem;
}
.btn-primary {
  background: linear-gradient(135deg, #6a11cb, #2575fc);
  border: none;
}
.btn-primary:hover {
  background: linear-gradient(135deg, #5a0eb5, #1f65db);
}
</style>
