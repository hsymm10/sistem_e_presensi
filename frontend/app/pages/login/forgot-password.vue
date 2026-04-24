<template>
  <div class="min-h-screen flex items-center justify-center bg-[#DFF7FF] px-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-6">
      <h1 class="text-2xl font-bold text-gray-800 mb-2 text-center">
        Lupa Password
      </h1>
      <p class="text-sm text-gray-600 mb-6 text-center">
        Masukkan email akun Anda. Link reset password akan dikirim ke email tersebut.
      </p>

      <form @submit.prevent="submit">
        <div class="mb-4">
          <label class="block text-sm font-semibold text-gray-700 mb-1">
            Email
          </label>
          <input v-model="email" type="email" required placeholder="nama@example.com"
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
          {{ loading ? 'Mengirim...' : 'Kirim Link Reset' }}
        </button>
      </form>

      <button class="mt-4 w-full text-sm text-center text-blue-700 hover:underline" @click="navigateTo('/login/pilih')">
        Kembali ke Login
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const email = ref('')
const loading = ref(false)
const error = ref('')
const success = ref('')

const submit = async () => {
  loading.value = true
  error.value = ''
  success.value = ''

  try {
    const { data } = await axios.post(useRuntimeConfig().public.apiBase + '/forgot-password', {
      email: email.value
    })
    success.value = data.message || 'Link reset password telah dikirim ke email Anda.'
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
