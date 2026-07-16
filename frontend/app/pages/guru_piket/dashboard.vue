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
          to="/guru_piket/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Siswa</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:qr-code" class="w-6 h-6 flex-shrink-0" />
          <span>Generate QR Code</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/izin-keluar"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:log-out" class="w-6 h-6 flex-shrink-0 rotate-180" />
          <span>Izin Keluar</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/mode-telat"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:zap" class="w-6 h-6 flex-shrink-0" />
          <span>Mode Telat</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/statistik"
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

    <!-- Main Content (DENGAN MARGIN LEFT) -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar dengan Profil -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <Icon name="lucide:menu" class="w-6 h-6" />
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Dashboard</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Guru Piket</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/guru-piket.png" alt="Guru Piket" class="w-full h-full object-cover"/>
          </div>
        </div>
      </nav>

      <!-- Mobile Sidebar -->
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
            <NuxtLink 
              to="/guru_piket/dashboard" 
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <Icon name="lucide:layout-dashboard" class="w-5 h-5 flex-shrink-0" />
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/absensi-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:calendar" class="w-5 h-5 flex-shrink-0" />
              <span>Absensi Siswa</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/izin-keluar" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:log-out" class="w-5 h-5 flex-shrink-0 rotate-180" />
              <span>Izin Keluar</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/mode-telat" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:zap" class="w-5 h-5 flex-shrink-0" />
              <span>Mode Telat</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/statistik" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:bar-chart-3" class="w-5 h-5 flex-shrink-0" />
              <span>Statistik Kehadiran</span>
            </NuxtLink>
          </nav>
        </div>

        <div class="px-4 pb-6">
          <button 
            @click="handleLogout"
            class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
            </svg>
            Logout
          </button>
        </div>
      </aside>

      <!-- Dashboard Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Welcome Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800">Selamat Datang di Dashboard</h2>
            <p class="text-sm lg:text-base text-gray-600">Absensi SMK Negeri 71 Jakarta</p>
          </div>

          <!-- Stats Cards (5 Cards dengan warna sesuai) -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 lg:gap-4 mb-6">
            <!-- Siswa Hadir (HIJAU) -->
            <div @click="navigateTo('/guru_piket/absensi-siswa')" class="bg-emerald-600 rounded-2xl p-4 lg:p-5 text-white shadow-md cursor-pointer hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1 font-bold uppercase tracking-tight">Jumlah Kehadiran</p>
                  <h3 class="text-3xl lg:text-4xl font-black">{{ stats.hadir }}</h3>
                </div>
                <div class="bg-white/10 p-2 rounded-xl">
                  <Icon name="lucide:check-circle" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs font-bold text-emerald-100 flex items-center justify-between mt-1">Siswa Hadir <span>➔</span></p>
            </div>

            <!-- Siswa Sakit (KUNING) -->
            <div @click="navigateTo('/guru_piket/absensi-siswa')" class="bg-amber-500 rounded-2xl p-4 lg:p-5 text-white shadow-md cursor-pointer hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1 font-bold uppercase tracking-tight">Terlambat</p>
                  <h3 class="text-3xl lg:text-4xl font-black">{{ stats.telat }}</h3>
                </div>
                <div class="bg-white/10 p-2 rounded-xl">
                  <Icon name="lucide:clock" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs font-bold text-amber-100 flex items-center justify-between mt-1">Siswa Telat <span>➔</span></p>
            </div>

            <!-- Siswa Izin (BIRU) -->
            <div @click="navigateTo('/guru_piket/absensi-siswa')" class="bg-blue-600 rounded-2xl p-4 lg:p-5 text-white shadow-md cursor-pointer hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1 font-bold uppercase tracking-tight">Izin / Sakit</p>
                  <h3 class="text-3xl lg:text-4xl font-black">{{ stats.izin_sakit }}</h3>
                </div>
                <div class="bg-white/10 p-2 rounded-xl">
                  <Icon name="lucide:clipboard-list" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs font-bold text-blue-100 flex items-center justify-between mt-1">Izin / Sakit <span>➔</span></p>
            </div>

            <!-- Siswa Alpha (MERAH) -->
            <div @click="navigateTo('/guru_piket/absensi-siswa')" class="bg-red-600 rounded-2xl p-4 lg:p-5 text-white shadow-md cursor-pointer hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1 font-bold uppercase tracking-tight">Alpha</p>
                  <h3 class="text-3xl lg:text-4xl font-black">{{ stats.alpha }}</h3>
                </div>
                <div class="bg-white/10 p-2 rounded-xl">
                  <Icon name="lucide:user-x" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs font-bold text-red-100 flex items-center justify-between mt-1">Tidak Hadir <span>➔</span></p>
            </div>

            <!-- Total Siswa (UNGU/PURPLE) -->
            <div @click="navigateTo('/guru_piket/absensi-siswa')" class="bg-indigo-600 rounded-2xl p-4 lg:p-5 text-white shadow-md cursor-pointer hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1 font-bold uppercase tracking-tight">Total Siswa</p>
                  <h3 class="text-3xl lg:text-4xl font-black">{{ stats.total_siswa }}</h3>
                </div>
                <div class="bg-white/10 p-2 rounded-xl">
                  <Icon name="lucide:users" class="w-7 h-7 lg:w-9 lg:h-9" />
                </div>
              </div>
              <p class="text-xs font-bold text-indigo-100 flex items-center justify-between mt-1">Seluruh Siswa <span>➔</span></p>
            </div>
          </div>

          <!-- Fitur Utama Quick Actions (3 Cards Baru) -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8 no-print">
            <NuxtLink to="/guru_piket/mode-telat" class="bg-amber-500 text-white p-6 rounded-2xl shadow-md hover:bg-amber-600 transition-all flex flex-col items-center gap-3 group">
              <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <Icon name="lucide:zap" class="w-10 h-10" />
              </div>
              <div class="text-center">
                <p class="font-black text-xl">Mode Telat</p>
                <p class="text-xs opacity-80 font-bold uppercase tracking-widest mt-1">Input Cepat Gerbang</p>
              </div>
            </NuxtLink>
            <NuxtLink to="/guru_piket/izin-keluar" class="bg-blue-600 text-white p-6 rounded-2xl shadow-md hover:bg-blue-700 transition-all flex flex-col items-center gap-3 group">
              <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <Icon name="lucide:log-out" class="w-10 h-10 rotate-180" />
              </div>
              <div class="text-center">
                <p class="font-black text-xl">Izin Keluar</p>
                <p class="text-xs opacity-80 font-bold uppercase tracking-widest mt-1">Dispensasi Digital</p>
              </div>
            </NuxtLink>
            <NuxtLink to="/guru_piket/statistik" class="bg-indigo-600 text-white p-6 rounded-2xl shadow-md hover:bg-indigo-700 transition-all flex flex-col items-center gap-3 group">
              <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <Icon name="lucide:bar-chart-3" class="w-10 h-10" />
              </div>
              <div class="text-center">
                <p class="font-black text-xl">Statistik</p>
                <p class="text-xs opacity-80 font-bold uppercase tracking-widest mt-1">Ranking & Laporan</p>
              </div>
            </NuxtLink>
          </div>

          <!-- Quick Navigation Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 mb-8">
            <NuxtLink to="/guru_piket/absensi-siswa" class="flex-1 bg-white text-[#0A1175] py-4 px-6 rounded-2xl font-black text-lg shadow-md hover:shadow-lg hover:bg-blue-50 transition-all flex items-center justify-center gap-3 border-2 border-blue-100">
              <Icon name="lucide:calendar-check" class="w-6 h-6" />
              Cek Absensi Siswa
            </NuxtLink>
            <NuxtLink to="/guru_piket/generate-qr" class="flex-1 bg-white text-[#0A1175] py-4 px-6 rounded-2xl font-black text-lg shadow-md hover:shadow-lg hover:bg-blue-50 transition-all flex items-center justify-center gap-3 border-2 border-blue-100">
              <Icon name="lucide:qr-code" class="w-6 h-6" />
              Generate QR Code
            </NuxtLink>
          </div>

          <!-- Chart & Table Section -->
          <div class="grid lg:grid-cols-2 gap-6">
            <!-- Perbandingan Absensi Chart -->
            <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
              <h3 class="text-lg font-bold text-gray-800 mb-4">Perbandingan Absensi Tiap Jurusan</h3>
              <div class="text-center text-sm text-gray-600 mb-4">100%</div>
              <div class="space-y-4 mb-4">
                <div>
                  <div class="flex justify-between text-xs mb-1">
                    <span class="font-bold">RPL</span>
                    <span>{{ rplPercent }}%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-8">
                    <div class="bg-blue-500 h-8 rounded-full" :style="{ width: rplPercent + '%' }"></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1">
                    <span class="font-bold">Animasi</span>
                    <span>{{ animasiPercent }}%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-8">
                    <div class="bg-red-500 h-8 rounded-full" :style="{ width: animasiPercent + '%' }"></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1">
                    <span class="font-bold">DKV</span>
                    <span>{{ dkvPercent }}%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-8">
                    <div class="bg-yellow-500 h-8 rounded-full" :style="{ width: dkvPercent + '%' }"></div>
                  </div>
                </div>
              </div>
              <div class="flex justify-center gap-6 text-xs">
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                  <span>RPL</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                  <span>Animasi</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                  <span>DKV</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import axios from 'axios'

const mobileMenuOpen = ref(false)
const stats = ref({
  hadir: 0,
  telat: 0,
  izin_sakit: 0,
  alpha: 0,
  total_siswa: 0,
  rpl: 0,
  animasi: 0,
  dkv: 0,
  rpl_hadir: 0,
  anm_hadir: 0,
  dkv_hadir: 0
})

const fetchStats = async () => {
  try {
    const response = await axios.get(useRuntimeConfig().public.apiBase + '/operator/stats', {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    if (response.data.success) {
      stats.value = response.data.stats
    }
  } catch (error) {
    console.error('Error fetching stats:', error)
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

const rplPercent = computed(() => stats.value.rpl > 0 ? (stats.value.rpl_hadir / stats.value.rpl * 100).toFixed(1) : 0)
const animasiPercent = computed(() => stats.value.animasi > 0 ? (stats.value.anm_hadir / stats.value.animasi * 100).toFixed(1) : 0)
const dkvPercent = computed(() => stats.value.dkv > 0 ? (stats.value.dkv_hadir / stats.value.dkv * 100).toFixed(1) : 0)

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    // Clear session/token
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    // Redirect to login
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
