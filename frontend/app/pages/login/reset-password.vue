<template>
  <div class="min-h-screen flex items-center justify-center bg-[#DFF7FF] px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-6">
      <h1 class="text-2xl font-bold text-gray-800 mb-2 text-center">
        Reset Password
      </h1>
      <p class="text-sm text-gray-600 mb-6 text-center">
        Masukkan password baru untuk akun Anda.
      </p>

      <form @submit.prevent="submit">
        <div class="mb-3">
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Email
          </label>
          <input v-model="email" type="email" readonly
            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-gray-100 cursor-not-allowed text-gray-600" />
        </div>

        <div class="mb-3">
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Password Baru
          </label>
          <input v-model="password" type="password" required
            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div class="mb-4">
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Konfirmasi Password Baru
          </label>
          <input v-model="passwordConfirmation" type="password" required
            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <p v-if="error" class="text-sm text-red-600 mb-3">
          {{ error }}
        </p>
        <p v-if="success" class="text-sm text-green-600 mb-3">
          {{ success }}
        </p>

        <button type="submit" :disabled="loading"
          class="w-full bg-[#0A1175] hover:bg-[#152490] text-white font-bold py-2.5 rounded-xl transition-all disabled:bg-gray-400">
          {{ loading ? 'Menyimpan...' : 'Simpan Password Baru' }}
        </button>
      </form>

      <button class="mt-4 w-full text-sm text-center text-blue-700 hover:underline" @click="navigateTo('/login/pilih')">
        Kembali ke Login
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const route = useRoute()

const email = ref('')
const token = ref('')
const password = ref('')
const passwordConfirmation = ref('')

const loading = ref(false)
const error = ref('')
const success = ref('')

onMounted(() => {
  // token & email dari URL: /reset-password?token=...&email=...
  token.value = route.query.token || ''
  email.value = route.query.email || ''

  if (!token.value || !email.value) {
    error.value = 'Link reset password tidak valid.'
  }
})

const submit = async () => {
  if (!token.value || !email.value) {
    error.value = 'Link reset password tidak valid.'
    return
  }

  if (password.value !== passwordConfirmation.value) {
    error.value = 'Konfirmasi password tidak sama.'
    return
  }

  loading.value = true
  error.value = ''
  success.value = ''

  try {
    const { data } = await axios.post(useRuntimeConfig().public.apiBase + '/reset-password', {
      token: token.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value
    })
    success.value = data.message || 'Password berhasil direset.'
  } catch (e) {
    if (e.response?.data?.message) {
      error.value = e.response.data.message
    } else {
      error.value = 'Terjadi kesalahan, coba lagi.'
    }
  } finally {
    loading.value = false
  }
}
</script>
