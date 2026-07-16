<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <!-- Header -->
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg"/>
          <h1 class="text-white text-2xl font-black text-center leading-tight">E-Presensi</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK Negeri 71 Jakarta</p>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink
          to="/guru/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink
          to="/guru/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Siswa</span>
        </NuxtLink>

        <NuxtLink
          to="/guru/statistik"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:bar-chart-3" class="w-6 h-6 flex-shrink-0" />
          <span>Statistik Kehadiran</span>
        </NuxtLink>
      </nav>

      <!-- Logout -->
      <div class="px-5 pb-7">
        <button
          @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg"
        >
          <Icon name="lucide:log-out" class="w-6 h-6" />
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Top Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <Icon name="lucide:menu" class="w-6 h-6" />
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Dashboard Guru Mapel</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">{{ userObj?.name || 'Khairul Arifin' }}</p>
            <p class="text-xs text-blue-600 font-bold">Guru Mapel {{ userObj?.mapel || 'Mulok' }} ({{ userObj?.kelas || 'XI RPL 2' }})</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <Icon name="lucide:user-circle" class="w-7 h-7 text-gray-500" />
          </div>
        </div>
      </nav>

      <!-- Mobile Sidebar Overlay -->
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
      <aside :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
        <div>
          <div class="pt-8 pb-4 px-5 border-b border-blue-800">
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col items-start flex-1">
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg"/>
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <Icon name="lucide:x" class="w-6 h-6" />
              </button>
            </div>
          </div>
          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/guru/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:layout-dashboard" class="w-5 h-5 flex-shrink-0" />
              <span>Dashboard</span>
            </NuxtLink>
            <NuxtLink to="/guru/absensi-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:calendar" class="w-5 h-5 flex-shrink-0" />
              <span>Absensi Siswa</span>
            </NuxtLink>
            <NuxtLink to="/guru/statistik" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:bar-chart-3" class="w-5 h-5 flex-shrink-0" />
              <span>Statistik Kehadiran</span>
            </NuxtLink>
          </nav>
        </div>
        <div class="px-4 pb-6">
          <button @click="handleLogout"
            class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
            <Icon name="lucide:log-out" class="w-5 h-5" />
            Logout
          </button>
        </div>
      </aside>

      <!-- Dashboard Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800">Selamat Datang, {{ guruNama || 'Guru Mapel' }}</h2>
            <p class="text-sm lg:text-base text-gray-600 mt-1">Absensi SMK Negeri 71 Jakarta — Update otomatis setiap 5 detik</p>
            <!-- Live Indicator -->
            <div class="flex items-center gap-2 mt-2">
              <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse inline-block"></span>
              <span class="text-xs text-green-600 font-semibold">Live — Data hari ini, {{ todayFormatted }}</span>
            </div>
          </div>

          <!-- Stats Cards -->
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5 mb-8">
            <!-- Hadir -->
            <div @click="navigateTo('/guru/absensi-siswa')" class="bg-emerald-600 rounded-2xl p-4 lg:p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer group">
              <div class="flex items-start justify-between mb-3">
                <div>
                  <p class="text-xs lg:text-sm opacity-80 font-semibold uppercase tracking-wider">Hadir</p>
                  <h3 class="text-4xl lg:text-5xl font-black mt-1">{{ stats.hadir }}</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-xl group-hover:scale-110 transition-transform">
                  <Icon name="lucide:check-circle" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs opacity-90 flex items-center justify-between font-bold mt-1">Siswa hadir hari ini <span>➔</span></p>
            </div>

            <!-- Telat -->
            <div @click="navigateTo('/guru/absensi-siswa')" class="bg-amber-500 rounded-2xl p-4 lg:p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer group">
              <div class="flex items-start justify-between mb-3">
                <div>
                  <p class="text-xs lg:text-sm opacity-80 font-semibold uppercase tracking-wider">Terlambat</p>
                  <h3 class="text-4xl lg:text-5xl font-black mt-1">{{ stats.telat }}</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-xl group-hover:scale-110 transition-transform">
                  <Icon name="lucide:clock" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs opacity-90 flex items-center justify-between font-bold mt-1">Siswa terlambat <span>➔</span></p>
            </div>

            <!-- Izin/Sakit -->
            <div @click="navigateTo('/guru/absensi-siswa')" class="bg-blue-600 rounded-2xl p-4 lg:p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer group">
              <div class="flex items-start justify-between mb-3">
                <div>
                  <p class="text-xs lg:text-sm opacity-80 font-semibold uppercase tracking-wider">Izin / Sakit</p>
                  <h3 class="text-4xl lg:text-5xl font-black mt-1">{{ stats.izin_sakit }}</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-xl group-hover:scale-110 transition-transform">
                  <Icon name="lucide:clipboard-list" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs opacity-90 flex items-center justify-between font-bold mt-1">Izin & Sakit <span>➔</span></p>
            </div>

            <!-- Alpha -->
            <div @click="navigateTo('/guru/absensi-siswa')" class="bg-red-600 rounded-2xl p-4 lg:p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer group">
              <div class="flex items-start justify-between mb-3">
                <div>
                  <p class="text-xs lg:text-sm opacity-80 font-semibold uppercase tracking-wider">Alpha</p>
                  <h3 class="text-4xl lg:text-5xl font-black mt-1">{{ stats.alpha }}</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-xl group-hover:scale-110 transition-transform">
                  <Icon name="lucide:user-x" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs opacity-90 flex items-center justify-between font-bold mt-1">Tanpa keterangan <span>➔</span></p>
            </div>
          </div>

          <!-- Total & Activity Section -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Total Siswa Card -->
            <div class="bg-[#0A1175] rounded-2xl p-6 text-white shadow-xl flex flex-col justify-between">
              <div>
                <h3 class="text-lg font-bold opacity-80 mb-4">Total Siswa Terdaftar</h3>
                <div class="text-center my-4">
                  <p class="text-7xl font-black">{{ stats.total_siswa }}</p>
                  <p class="text-blue-200 text-sm mt-2 font-semibold">Seluruh Siswa</p>
                </div>
              </div>
              <div class="space-y-2 mt-4">
                <div class="flex justify-between items-center text-sm">
                  <span class="text-blue-200">Sudah Absen</span>
                  <span class="font-bold">{{ sudahAbsen }}</span>
                </div>
                <div class="w-full bg-white/10 rounded-full h-2">
                  <div class="bg-green-400 h-2 rounded-full transition-all duration-500" :style="{ width: pctAbsen + '%' }"></div>
                </div>
                <p class="text-right text-xs text-blue-200">{{ pctAbsen.toFixed(1) }}% absen</p>
              </div>
              <NuxtLink to="/guru/absensi-siswa" class="mt-5 block text-center bg-white/10 hover:bg-white/20 transition py-3 rounded-xl font-bold text-sm">
                Lihat Detail Absensi →
              </NuxtLink>
            </div>

            <!-- Aktivitas Terkini -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl overflow-hidden">
              <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-black text-[#0A1175]">Aktivitas Absensi Terkini</h3>
                <NuxtLink to="/guru/absensi-siswa" class="text-sm font-bold text-blue-600 hover:underline">Lihat Semua</NuxtLink>
              </div>
              <div class="divide-y divide-gray-50">
                <div v-if="recentActivity.length === 0" class="p-8 text-center text-gray-400">
                  <Icon name="lucide:inbox" class="w-10 h-10 mx-auto mb-2 opacity-40" />
                  <p class="font-bold">Belum ada aktivitas absensi hari ini</p>
                  <p class="text-xs mt-1">Data akan muncul otomatis saat siswa scan QR</p>
                </div>
                <div v-for="(activity, index) in recentActivity" :key="index"
                  class="p-4 hover:bg-blue-50 transition-colors flex items-center gap-4">
                  <div class="w-11 h-11 bg-gray-100 rounded-2xl flex items-center justify-center text-gray-500">
                    <Icon name="lucide:user" class="w-5 h-5" />
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-sm font-black text-gray-800 truncate">{{ activity.nama }}</p>
                    <p class="text-xs text-gray-500 font-medium">{{ activity.kelas }} — {{ activity.waktu }} WIB</p>
                  </div>
                  <span :class="[
                    'px-3 py-1 text-[10px] font-black rounded-full uppercase whitespace-nowrap',
                    activity.status === 'Hadir' || activity.status === 'hadir' ? 'bg-green-100 text-green-700' :
                    activity.status === 'Telat' || activity.status === 'telat' ? 'bg-yellow-100 text-yellow-700' :
                    activity.status === 'Sakit' || activity.status === 'sakit' ? 'bg-orange-100 text-orange-700' :
                    activity.status === 'Izin'  || activity.status === 'izin'  ? 'bg-blue-100 text-blue-700' :
                    'bg-red-100 text-red-700'
                  ]">
                    {{ activity.status }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
            <NuxtLink to="/guru/absensi-siswa"
              class="bg-white rounded-2xl p-5 shadow-md border-2 border-blue-100 hover:border-blue-400 hover:shadow-lg transition-all flex items-center gap-4 group">
              <div class="bg-blue-100 p-4 rounded-xl group-hover:bg-blue-200 transition-all">
                <Icon name="lucide:calendar-check" class="w-8 h-8 text-blue-600" />
              </div>
              <div>
                <p class="text-xs text-gray-500 font-medium">Cek & Input</p>
                <p class="text-lg font-black text-gray-800">Absensi Siswa</p>
              </div>
            </NuxtLink>
            <NuxtLink to="/guru/statistik"
              class="bg-white rounded-2xl p-5 shadow-md border-2 border-purple-100 hover:border-purple-400 hover:shadow-lg transition-all flex items-center gap-4 group">
              <div class="bg-purple-100 p-4 rounded-xl group-hover:bg-purple-200 transition-all">
                <Icon name="lucide:bar-chart-3" class="w-8 h-8 text-purple-600" />
              </div>
              <div>
                <p class="text-xs text-gray-500 font-medium">Analisis</p>
                <p class="text-lg font-black text-gray-800">Statistik Kehadiran</p>
              </div>
            </NuxtLink>
          </div>

        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const mobileMenuOpen = ref(false)
const guruNama = ref('')
const userObj = ref(null)
const stats = ref({
  hadir: 0,
  telat: 0,
  sakit: 0,
  izin: 0,
  izin_sakit: 0,
  alpha: 0,
  total_siswa: 0
})
const recentActivity = ref([])

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const todayFormatted = computed(() => {
  return new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
})

const sudahAbsen = computed(() => stats.value.hadir + stats.value.telat + stats.value.izin_sakit)
const pctAbsen = computed(() => stats.value.total_siswa > 0 ? (sudahAbsen.value / stats.value.total_siswa * 100) : 0)

const fetchStats = async () => {
  try {
    const response = await axios.get(useRuntimeConfig().public.apiBase + '/operator/stats', {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    if (response.data.success) {
      stats.value = response.data.stats
      recentActivity.value = response.data.recent_activity || []
    }
  } catch (error) {
    console.error('Error fetching stats:', error)
  }
}

let timer = null
onMounted(() => {
  const token = localStorage.getItem('token')
  const storedUser = JSON.parse(localStorage.getItem('user') || '{}')
  const userRoles = typeof storedUser.roles === 'string' ? storedUser.roles : JSON.stringify(storedUser.roles || [])
  if (!token || !userRoles.includes('guru')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login/pilih')
    return
  }
  userObj.value = storedUser
  guruNama.value = storedUser.name || storedUser.nama || 'Khairul Arifin'
  fetchStats()
  timer = setInterval(fetchStats, 5000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})

const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login')
  }
}
</script>

<style scoped>
@media (min-width: 1024px) {
  .menu-active {
    position: relative;
  }
  .menu-active::before,
  .menu-active::after {
    content: '';
    position: absolute;
    right: 0;
    width: 30px;
    height: 30px;
    background: transparent;
    z-index: 15;
  }
  .menu-active::before {
    top: -30px;
    box-shadow: 15px 15px 0 15px #DFF7FF;
    border-bottom-right-radius: 30px;
  }
  .menu-active::after {
    bottom: -30px;
    box-shadow: 15px -15px 0 15px #DFF7FF;
    border-top-right-radius: 30px;
  }
}
</style>
