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
              alt="SMK Negeri 71 Jakarta"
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
            E-Presensi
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

  <!-- Modal Pilih Dashboard (untuk guru multi-role) -->
  <div v-if="showRoleModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8 text-center">
      <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
      </div>
      <h3 class="text-xl font-bold text-gray-800 mb-2">Pilih Dashboard</h3>
      <p class="text-sm text-gray-500 mb-6">Anda memiliki beberapa role. Pilih dashboard yang ingin dituju:</p>
      <div class="space-y-3">
        <button v-if="userRoles.includes('walas')" @click="$router.push('/walas/dashboard')"
          class="w-full py-3 px-5 rounded-xl bg-green-600 hover:bg-green-700 text-white font-bold transition-all flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h4v-6h6v6h4V10"/>
          </svg>
          Dashboard Wali Kelas
        </button>
        <button v-if="userRoles.includes('guru')" @click="$router.push('/guru/dashboard')"
          class="w-full py-3 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition-all flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
          </svg>
          Dashboard Guru Mapel
        </button>
        <button v-if="userRoles.includes('guru_piket')" @click="$router.push('/guru_piket/dashboard')"
          class="w-full py-3 px-5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold transition-all flex items-center justify-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          Dashboard Guru Piket
        </button>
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
const showPassword = ref(false)
const showRoleModal = ref(false)
const userRoles = ref([])

// Navigasi ke dashboard yang tepat berdasarkan role
const redirectByRoles = (roles) => {
  const hasWalas = roles.includes('walas')
  const hasGuru = roles.includes('guru')
  const hasGuruPiket = roles.includes('guru_piket')

  // Jika punya lebih dari 1 role yang punya dashboard sendiri, tampilkan pilihan
  const dashboardRoles = [hasWalas, hasGuru, hasGuruPiket].filter(Boolean)
  if (dashboardRoles.length > 1) {
    userRoles.value = roles
    showRoleModal.value = true
  } else if (hasWalas) {
    router.push('/walas/dashboard')
  } else if (hasGuru) {
    router.push('/guru/dashboard')
  } else if (hasGuruPiket) {
    router.push('/guru_piket/dashboard')
  } else {
    router.push('/walas/dashboard')
  }
}

const login = async () => {
  if (username.value && password.value) {
    try {
      const response = await $fetch(useRuntimeConfig().public.apiBase + '/login/walas', {
        method: 'POST',
        body: { email: username.value, password: password.value }
      })
      localStorage.setItem('token', response.token)
      localStorage.setItem('user', JSON.stringify(response.user))
      const roles = Array.isArray(response.user.roles)
        ? response.user.roles
        : JSON.parse(response.user.roles || '[]')
      redirectByRoles(roles)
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
