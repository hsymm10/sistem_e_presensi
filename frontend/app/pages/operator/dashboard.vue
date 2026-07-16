<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside
      class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <!-- Header -->
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg" />
          <h1 class="text-white text-2xl font-black text-center leading-tight">E-Presensi</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK Negeri 71 Jakarta</p>
        </div>
      </div>

      <!-- Navigation (6 MENU dengan Data Guru aktif) -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <!-- 1. Dashboard -->
        <NuxtLink to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <!-- 2. Absensi Kelas -->
        <NuxtLink to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Kelas</span>
        </NuxtLink>

        <!-- 3. Generate QR Code -->
        <NuxtLink to="/operator/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:qr-code" class="w-6 h-6 flex-shrink-0" />
          <span>Generate QR Code</span>
        </NuxtLink>

        <!-- 4. Data Siswa -->
        <NuxtLink to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:users" class="w-6 h-6 flex-shrink-0" />
          <span>Data Siswa</span>
        </NuxtLink>

        <!-- 5. Laporan -->
        <NuxtLink to="/operator/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <!-- 6. Data Guru -->
        <NuxtLink to="/operator/data-guru"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:graduation-cap" class="w-6 h-6 flex-shrink-0" />
          <span>Data Guru</span>
        </NuxtLink>

        <!-- 7. Statistik -->
        <NuxtLink to="/operator/statistik"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:bar-chart-3" class="w-6 h-6 flex-shrink-0" />
          <span>Statistik Kehadiran</span>
        </NuxtLink>
      </nav>

      <!-- Logout -->
      <div class="px-5 pb-7">
        <button @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg">
          <Icon name="lucide:log-out" class="w-6 h-6" />
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar dengan Profil -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Dashboard</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Operator</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/operator.png" alt="Operator" class="w-full h-full object-cover" />
          </div>
        </div>
      </nav>

      <!-- Mobile Sidebar -->
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
      <aside :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
        <!-- Mobile menu content sama persis seperti dashboard -->
        <div>
          <div class="pt-8 pb-4 px-5 border-b border-blue-800">
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col items-start flex-1">
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg" />
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/operator/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/operator/absensi-kelas" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <path d="M16 2v4M8 2v4M3 10h18" />
              </svg>
              <span>Absensi Kelas</span>
            </NuxtLink>

            <NuxtLink to="/operator/generate-qr" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" />
                <rect x="14" y="3" width="7" height="7" />
                <rect x="14" y="14" width="7" height="7" />
                <rect x="3" y="14" width="7" height="7" />
              </svg>
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink to="/operator/data-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              <span>Data Siswa</span>
            </NuxtLink>

            <NuxtLink to="/operator/laporan" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z" />
              </svg>
              <span>Laporan</span>
            </NuxtLink>

            <!-- Mobile Data Guru -->
            <NuxtLink to="/operator/data-guru" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 14l9-5-9-5-9 5 9 5z" /><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
              </svg>
              <span>Data Guru</span>
            </NuxtLink>

            <NuxtLink to="/operator/statistik" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 8v8m-4-5v5m-4-2v2M3 20h18"/></svg>
              <span>Statistik Kehadiran</span>
            </NuxtLink>
          </nav>
        </div>

        <div class="px-4 pb-6">
          <button @click="handleLogout"
            class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
            </svg>
            Logout
          </button>
        </div>
      </aside>

      <!-- Dashboard Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Dashboard Utama</h2>
            <p class="text-sm lg:text-base text-gray-600">Ringkasan presensi SMK Negeri 71 Jakarta hari ini</p>
          </div>

          <!-- Stats Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Hadir -->
            <div @click="navigateTo('/operator/absensi-kelas')" class="bg-white rounded-[2rem] p-6 shadow-xl border-b-8 border-green-500 hover:scale-105 transition-all cursor-pointer">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-600 rounded-2xl flex items-center justify-center text-white">
                  <Icon name="lucide:check-circle" class="w-7 h-7" />
                </div>
              </div>
              <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Hadir Hari Ini</p>
              <h3 class="text-3xl font-black text-gray-800 mt-1">{{ stats.hadir }}</h3>
              <p class="text-xs text-blue-600 font-bold mt-2">Klik untuk rincian kelas ➔</p>
            </div>

            <!-- Terlambat -->
            <div @click="navigateTo('/operator/absensi-kelas')" class="bg-white rounded-[2rem] p-6 shadow-xl border-b-8 border-yellow-500 hover:scale-105 transition-all cursor-pointer">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-500 rounded-2xl flex items-center justify-center text-white">
                  <Icon name="lucide:clock" class="w-7 h-7" />
                </div>
              </div>
              <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Terlambat</p>
              <h3 class="text-3xl font-black text-gray-800 mt-1">{{ stats.telat }}</h3>
              <p class="text-xs text-blue-600 font-bold mt-2">Klik untuk rincian kelas ➔</p>
            </div>

            <!-- Izin/Sakit -->
            <div @click="navigateTo('/operator/absensi-kelas')" class="bg-white rounded-[2rem] p-6 shadow-xl border-b-8 border-blue-500 hover:scale-105 transition-all cursor-pointer">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white">
                  <Icon name="lucide:clipboard-list" class="w-7 h-7" />
                </div>
              </div>
              <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Izin / Sakit</p>
              <h3 class="text-3xl font-black text-gray-800 mt-1">{{ stats.izin_sakit }}</h3>
              <p class="text-xs text-blue-600 font-bold mt-2">Klik untuk rincian kelas ➔</p>
            </div>

            <!-- Alpha -->
            <div @click="navigateTo('/operator/absensi-kelas')" class="bg-white rounded-[2rem] p-6 shadow-xl border-b-8 border-red-500 hover:scale-105 transition-all cursor-pointer">
              <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-white">
                  <Icon name="lucide:user-x" class="w-7 h-7" />
                </div>
              </div>
              <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Tanpa Keterangan</p>
              <h3 class="text-3xl font-black text-gray-800 mt-1">{{ stats.alpha }}</h3>
              <p class="text-xs text-blue-600 font-bold mt-2">Klik untuk rincian kelas ➔</p>
            </div>
          </div>

          <!-- Main Layout Grid -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Activity Log -->
            <div class="lg:col-span-2 bg-white rounded-[2.5rem] shadow-2xl overflow-hidden">
              <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-xl font-black text-[#0A1175]">Aktivitas Terkini</h3>
                <NuxtLink to="/operator/absensi-kelas" class="text-sm font-bold text-blue-600 hover:underline">Lihat Semua</NuxtLink>
              </div>
              <div class="divide-y divide-gray-50">
                <div v-if="recentActivity.length === 0" class="p-8 text-center text-gray-400 font-bold">
                  Belum ada aktivitas hari ini
                </div>
                <div v-for="(activity, index) in recentActivity" :key="index" class="p-5 hover:bg-blue-50 transition-colors flex items-center gap-4">
                  <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center text-xl text-gray-500">
                    <Icon name="lucide:user" class="w-6 h-6" />
                  </div>
                  <div class="flex-1">
                    <p class="text-sm font-black text-gray-800">{{ activity.nama }}</p>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-tight">{{ activity.kelas }} — {{ activity.waktu }} WIB</p>
                  </div>
                  <span 
                    :class="[
                      'px-3 py-1 text-[10px] font-black rounded-full uppercase',
                      activity.status === 'Hadir' ? 'bg-green-100 text-green-700' : 
                      activity.status === 'Telat' ? 'bg-yellow-100 text-yellow-700' : 
                      'bg-red-100 text-red-700'
                    ]"
                  >
                    {{ activity.status }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Quick Info / Calendar -->
            <div class="space-y-6">
              <div class="bg-[#0A1175] rounded-[2rem] p-8 text-white shadow-xl">
                <h4 class="text-lg font-black mb-4">Informasi Sistem</h4>
                <div class="space-y-4">
                  <div class="flex justify-between items-center pb-4 border-b border-white/10">
                    <span class="text-blue-200 text-sm">Status Server</span>
                    <span class="flex items-center gap-2"><span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> <span class="font-bold">Online</span></span>
                  </div>
                  <div class="flex justify-between items-center pb-4 border-b border-white/10">
                    <span class="text-blue-200 text-sm">Total Siswa</span>
                    <span class="font-bold">{{ stats.total_siswa }} Siswa</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-blue-200 text-sm">Database</span>
                    <span class="font-bold">MySQL Stable</span>
                  </div>
                </div>
                <button class="w-full mt-8 bg-white/5 hover:bg-white/10 py-3 rounded-2xl font-bold transition-all border border-white/10">
                  Buka Pengaturan
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const mobileMenuOpen = ref(false)
const stats = ref({
  hadir: 0,
  telat: 0,
  izin_sakit: 0,
  alpha: 0,
  total_siswa: 0
})
const recentActivity = ref([])

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const fetchStats = async () => {
  try {
    const response = await axios.get(useRuntimeConfig().public.apiBase + '/operator/stats', {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    if (response.data.success) {
      stats.value = response.data.stats
      recentActivity.value = response.data.recent_activity
    }
  } catch (error) {
    console.error('Error fetching dashboard stats:', error)
  }
}

let timer = null
onMounted(() => {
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
