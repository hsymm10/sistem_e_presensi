<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg"/>
          <h1 class="text-white text-2xl font-black text-center leading-tight">E-Presensi</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK Negeri 71 Jakarta</p>
        </div>
      </div>
      
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink 
          to="/walas/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Siswa</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink 
          to="/walas/statistik"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:bar-chart-3" class="w-6 h-6 flex-shrink-0" />
          <span>Statistik Kehadiran</span>
        </NuxtLink>
      </nav>
      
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
      <!-- Top Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Dashboard Wali Kelas</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">{{ userObj?.name || 'Wali Kelas' }}</p>
            <p class="text-xs text-blue-600 font-bold">Wali Kelas {{ statistikData.kelasInfo }}</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/walas.png" alt="Wali Kelas" class="w-full h-full object-cover"/>
          </div>
        </div>
      </nav>

      <!-- Mobile Sidebar -->
      <div v-if="mobileMenuOpen" @click="closeMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
      <aside :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
        <div>
          <div class="pt-8 pb-4 px-5 border-b border-blue-800">
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col items-start flex-1">
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg"/>
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
              </div>
              <button @click="closeMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>
          
          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink 
              to="/walas/dashboard" 
              @click="closeMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
              </svg>
              <span>Dashboard</span>
            </NuxtLink>
            
            <NuxtLink 
              to="/walas/absensi-siswa" 
              @click="closeMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
              </svg>
              <span>Absensi Siswa</span>
            </NuxtLink>
            
            <NuxtLink 
              to="/walas/laporan" 
              @click="closeMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
              </svg>
              <span>Laporan</span>
            </NuxtLink>

            <NuxtLink to="/walas/statistik" @click="closeMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 8v8m-4-5v5m-4-2v2M3 20h18"/></svg>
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

      <!-- Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Selamat Datang di Dashboard</h2>
            <p class="text-sm lg:text-base text-gray-600">Absensi SMK NEGERI 71 JAKARTA</p>
          </div>

          <!-- Statistik Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Card Hadir -->
            <div @click="navigateTo('/walas/absensi-siswa')" class="bg-white rounded-2xl p-6 shadow-md border border-emerald-100 hover:border-emerald-300 transition-all cursor-pointer hover:scale-105 group">
              <div class="text-center">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-tight mb-2">Siswa Hadir</p>
                <p class="text-5xl font-black text-emerald-600">{{ statistikData.totalHadir }}</p>
                <p class="text-base font-bold text-emerald-500 mt-2">{{ chartData.hadir.toFixed(1) }}%</p>
                <div class="text-4xl mt-3 text-emerald-500 group-hover:scale-110 transition-transform">
                  <Icon name="lucide:check-circle" />
                </div>
                <p class="text-xs text-blue-600 font-bold mt-2">Lihat Rincian ➔</p>
              </div>
            </div>

            <!-- Card Sakit -->
            <div @click="navigateTo('/walas/absensi-siswa')" class="bg-white rounded-2xl p-6 shadow-md border border-amber-100 hover:border-amber-300 transition-all cursor-pointer hover:scale-105 group">
              <div class="text-center">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-tight mb-2">Siswa Sakit</p>
                <p class="text-5xl font-black text-amber-600">{{ statistikData.totalSakit }}</p>
                <p class="text-base font-bold text-amber-500 mt-2">{{ chartData.sakit.toFixed(1) }}%</p>
                <div class="text-4xl mt-3 text-amber-500 group-hover:scale-110 transition-transform">
                  <Icon name="lucide:hospital" />
                </div>
                <p class="text-xs text-blue-600 font-bold mt-2">Lihat Rincian ➔</p>
              </div>
            </div>

            <!-- Card Izin -->
            <div @click="navigateTo('/walas/absensi-siswa')" class="bg-white rounded-2xl p-6 shadow-md border border-blue-100 hover:border-blue-300 transition-all cursor-pointer hover:scale-105 group">
              <div class="text-center">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-tight mb-2">Siswa Izin</p>
                <p class="text-5xl font-black text-blue-600">{{ statistikData.totalIzin }}</p>
                <p class="text-base font-bold text-blue-500 mt-2">{{ chartData.izin.toFixed(1) }}%</p>
                <div class="text-4xl mt-3 text-blue-500 group-hover:scale-110 transition-transform">
                  <Icon name="lucide:file-text" />
                </div>
                <p class="text-xs text-blue-600 font-bold mt-2">Lihat Rincian ➔</p>
              </div>
            </div>

            <!-- Card Alpa -->
            <div @click="navigateTo('/walas/absensi-siswa')" class="bg-white rounded-2xl p-6 shadow-md border border-red-100 hover:border-red-300 transition-all cursor-pointer hover:scale-105 group">
              <div class="text-center">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-tight mb-2">Siswa Alpa</p>
                <p class="text-5xl font-black text-red-600">{{ statistikData.totalAlpha }}</p>
                <p class="text-base font-bold text-red-500 mt-2">{{ chartData.alpha.toFixed(1) }}%</p>
                <div class="text-4xl mt-3 text-red-500 group-hover:scale-110 transition-transform">
                  <Icon name="lucide:x-circle" />
                </div>
                <p class="text-xs text-blue-600 font-bold mt-2">Lihat Rincian ➔</p>
              </div>
            </div>
          </div>

          <!-- Total Siswa & Chart -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Total Siswa Card -->
            <div class="lg:col-span-1 bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
              <h3 class="text-lg font-bold text-gray-800 mb-6">Total Siswa</h3>
              <div class="flex flex-col items-center">
                <div class="w-32 h-32 rounded-full bg-blue-700 flex items-center justify-center shadow-lg border-4 border-white">
                  <div class="text-center">
                    <p class="text-4xl font-black text-white">{{ statistikData.total }}</p>
                    <p class="text-sm text-blue-100 mt-1 font-bold">Siswa</p>
                  </div>
                </div>
                <div class="mt-6 w-full space-y-3">
                  <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Hadir</span>
                    <span class="text-sm font-bold text-green-700">{{ chartData.hadir.toFixed(1) }}%</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Sakit</span>
                    <span class="text-sm font-bold text-yellow-700">{{ chartData.sakit.toFixed(1) }}%</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Izin</span>
                    <span class="text-sm font-bold text-blue-700">{{ chartData.izin.toFixed(1) }}%</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Alpa</span>
                    <span class="text-sm font-bold text-red-700">{{ chartData.alpha.toFixed(1) }}%</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Chart -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
              <h3 class="text-lg font-bold text-gray-800 mb-6">Statistik Kehadiran Siswa {{ statistikData.kelasInfo }}</h3>
              <div class="flex items-end justify-around h-64 gap-4">
                <!-- Bar Hadir -->
                <div class="flex flex-col items-center flex-1">
                  <div class="relative w-full flex items-end justify-center h-48">
                    <div class="w-12 bg-green-500 rounded-t-lg shadow-lg" :style="{ height: Math.max(chartData.hadir, 5) + '%' }"></div>
                  </div>
                  <p class="text-sm font-bold text-green-700 mt-3">Hadir</p>
                  <p class="text-xs text-gray-600">{{ chartData.hadir.toFixed(1) }}%</p>
                </div>

                <!-- Bar Sakit -->
                <div class="flex flex-col items-center flex-1">
                  <div class="relative w-full flex items-end justify-center h-48">
                    <div class="w-12 bg-yellow-500 rounded-t-lg shadow-lg" :style="{ height: Math.max(chartData.sakit, 5) + '%' }"></div>
                  </div>
                  <p class="text-sm font-bold text-yellow-700 mt-3">Sakit</p>
                  <p class="text-xs text-gray-600">{{ chartData.sakit.toFixed(1) }}%</p>
                </div>

                <!-- Bar Izin -->
                <div class="flex flex-col items-center flex-1">
                  <div class="relative w-full flex items-end justify-center h-48">
                    <div class="w-12 bg-blue-500 rounded-t-lg shadow-lg" :style="{ height: Math.max(chartData.izin, 5) + '%' }"></div>
                  </div>
                  <p class="text-sm font-bold text-blue-700 mt-3">Izin</p>
                  <p class="text-xs text-gray-600">{{ chartData.izin.toFixed(1) }}%</p>
                </div>

                <!-- Bar Alpha -->
                <div class="flex flex-col items-center flex-1">
                  <div class="relative w-full flex items-end justify-center h-48">
                    <div class="w-12 bg-red-500 rounded-t-lg shadow-lg" :style="{ height: Math.max(chartData.alpha, 5) + '%' }"></div>
                  </div>
                  <p class="text-sm font-bold text-red-700 mt-3">Alpa</p>
                  <p class="text-xs text-gray-600">{{ chartData.alpha.toFixed(1) }}%</p>
                </div>
              </div>
              <!-- Y-axis labels -->
              <div class="flex justify-between text-xs text-gray-500 mt-4 px-4">
                <span>0%</span>
                <span>20%</span>
                <span>40%</span>
                <span>60%</span>
                <span>80%</span>
                <span>100%</span>
              </div>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <NuxtLink to="/walas/absensi-siswa" class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200 hover:shadow-xl hover:border-blue-300 transition-all cursor-pointer group">
              <div class="flex items-center gap-4">
                <div class="bg-blue-100 p-4 rounded-xl group-hover:bg-blue-200 transition-all">
                  <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M11 5a2 2 0 11-4 0 2 2 0 014 0zM18 9a2 2 0 11-4 0 2 2 0 014 0zM14 15a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm text-gray-600">Input Absensi</p>
                  <p class="text-lg font-bold text-gray-800">Siswa Hari Ini</p>
                </div>
              </div>
            </NuxtLink>

            <NuxtLink to="/walas/laporan" class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200 hover:shadow-xl hover:border-green-300 transition-all cursor-pointer group">
              <div class="flex items-center gap-4">
                <div class="bg-green-100 p-4 rounded-xl group-hover:bg-green-200 transition-all">
                  <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm text-gray-600">Lihat Laporan</p>
                  <p class="text-lg font-bold text-gray-800">Absensi Bulanan</p>
                </div>
              </div>
            </NuxtLink>

            <a href="#" class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200 hover:shadow-xl hover:border-red-300 transition-all cursor-pointer group">
              <div class="flex items-center gap-4">
                <div class="bg-red-100 p-4 rounded-xl group-hover:bg-red-200 transition-all">
                  <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                  </svg>
                </div>
                <div>
                  <p class="text-sm text-gray-600">Pengaturan</p>
                  <p class="text-lg font-bold text-gray-800">Sistem E-Presensi</p>
                </div>
              </div>
            </a>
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
const myKelas = ref('')
const userObj = ref(null)
const stats = ref({
  hadir: 0,
  telat: 0,
  sakit: 0,
  izin: 0,
  alpha: 0,
  total_siswa: 0
})

const fetchStats = async () => {
  if (!myKelas.value) return
  try {
    const response = await axios.get(useRuntimeConfig().public.apiBase + `/operator/stats?kelas=${encodeURIComponent(myKelas.value)}`, {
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

// Hitung statistik
const statistikData = computed(() => {
  return {
    totalHadir: stats.value.hadir + stats.value.telat,
    totalSakit: stats.value.sakit || stats.value.izin_sakit || 0,
    totalIzin: stats.value.izin || 0,
    totalAlpha: stats.value.alpha,
    total: stats.value.total_siswa,
    kelasInfo: myKelas.value || 'Belum Ditugaskan'
  }
})

// Hitung persentase
const chartData = computed(() => {
  const total = statistikData.value.total || 1
  return {
    hadir: (statistikData.value.totalHadir / total) * 100,
    sakit: (statistikData.value.totalSakit / total) * 100,
    izin: (statistikData.value.totalIzin / total) * 100,
    alpha: (statistikData.value.totalAlpha / total) * 100
  }
})

let timer = null
onMounted(() => {
  const storedUser = JSON.parse(localStorage.getItem('user') || '{}')
  const userRoles = typeof storedUser.roles === 'string' ? storedUser.roles : JSON.stringify(storedUser.roles || [])
  if (!localStorage.getItem('token') || !userRoles.includes('walas')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login/pilih')
    return
  }
  userObj.value = storedUser
  myKelas.value = storedUser.kelas || 'Belum Ditugaskan'
  fetchStats()
  timer = setInterval(fetchStats, 5000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const closeMobileMenu = () => {
  mobileMenuOpen.value = false
}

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
