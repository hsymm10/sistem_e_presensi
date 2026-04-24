<template>
  <div
    class="min-h-screen flex items-center justify-center p-4"
    style="background: linear-gradient(135deg, #e0f2fe 0%, #bfdbfe 100%);"
  >
    <!-- Kartu utama login -->
    <div
      class="bg-white/40 backdrop-blur-md rounded-[2.5rem] shadow-2xl max-w-4xl w-full border border-white/50 overflow-hidden"
    >
      <div class="flex flex-col md:flex-row items-stretch">
        <!-- Bagian kiri - gambar background -->
        <div class="md:w-1/2">
          <div class="relative h-full min-h-[500px]">
            <img
              src="/baground.png"
              alt="SMK N 71 Jakarta"
              class="w-full h-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-blue-600/30 to-transparent"></div>
          </div>
        </div>

        <!-- Bagian kanan - form login -->
        <div
          class="md:w-1/2 flex flex-col items-center justify-center text-center px-8 py-12 bg-gradient-to-br from-blue-50/50 to-white/50"
        >
          <!-- Logo sekolah -->
          <div class="mb-6">
            <div
              class="w-20 h-20 rounded-2xl flex items-center justify-center mb-4 mx-auto overflow-hidden"
            >
              <img
                src="/logo-badge.png"
                alt="Logo SMK 71"
                class="w-full h-full object-contain"
              />
            </div>
          </div>

          <h2 class="text-3xl font-bold text-blue-600 mb-2">
            E- Absensi Siswa
          </h2>
          <h3 class="text-xl font-semibold text-blue-800 mb-10">
            Login Wali Kelas
          </h3>

          <!-- Form login -->
          <div class="w-full max-w-sm space-y-5">
            <!-- Email -->
            <div class="relative">
              <input
                v-model="username"
                type="email"
                placeholder="Masukkan Email"
                class="w-full px-5 py-3.5 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent bg-white shadow-sm text-gray-700 placeholder:text-gray-400"
              />
            </div>

            <!-- Password + toggle eye -->
            <div class="relative">
              <input
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="Masukkan Password"
                class="w-full px-5 py-3.5 pr-12 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent bg-white shadow-sm text-gray-700 placeholder:text-gray-400"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 transition-colors"
              >
                <svg
                  v-if="!showPassword"
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                  />
                </svg>
                <svg
                  v-else
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                  />
                </svg>
              </button>
            </div>

            <!-- Link Lupa Password -->
            <div class="flex justify-end -mt-2">
              <NuxtLink
                to="/login/forgot-password"
                class="text-xs font-medium text-blue-600 hover:text-blue-800"
              >
                Lupa password?
              </NuxtLink>
            </div>

            <!-- Tombol Login -->
            <button
              @click="login"
              class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 px-6 rounded-full shadow-lg transition-all duration-300 hover:shadow-xl hover:scale-[1.02] mt-4"
            >
              Login
            </button>
          </div>

          <!-- Tombol Kembali -->
          <div class="mt-6">
            <NuxtLink
              to="/login/pilih"
              class="text-sm text-blue-600 hover:text-blue-800 font-medium"
            >
              ← Kembali ke Pilihan Login
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const username = ref('')
const password = ref('')
const roles = ref('walas')
const showPassword = ref(false)

const login = async () => {
  if (username.value && password.value) {
    try {
      const response = await $fetch(useRuntimeConfig().public.apiBase + '/login/walas', {
        method: 'POST',
        body: {
          email: username.value,
          password: password.value,
          roles: roles.value
        }
      })
      console.log('Login response:', response)
      alert(response.message)
      router.push('/walas/laporan')
    } catch (error) {
      console.error('Login error:', error)
      alert(error?.data?.message || 'Login gagal')
    }
  } else {
    alert('Harap isi Email dan Password terlebih dahulu.')
  }
}
</script>

<style scoped>
.backdrop-blur-md {
  backdrop-filter: blur(12px);
}
</style>
