<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <!-- Header -->
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg"/>
          <h1 class="text-white text-2xl font-extrabold text-center leading-tight">E-Absensi Siswa</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK N 71 Jakarta</p>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink 
          to="/guru_piket/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
          </svg>
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
          </svg>
          <span>Absensi Siswa</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7"/>
            <rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/>
            <rect x="3" y="14" width="7" height="7"/>
          </svg>
          <span>Generate QR Code</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
          </svg>
          <span>Laporan</span>
        </NuxtLink>
      </nav>

      <!-- Logout -->
      <div class="px-5 pb-7">
        <button 
          @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
          </svg>
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content (DENGAN MARGIN LEFT) -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar dengan Profil -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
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
                <h1 class="text-white text-xl font-extrabold">E-Absensi Siswa</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK N 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>

          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink 
              to="/guru_piket/dashboard" 
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink 
              to="/guru_piket/absensi-siswa" 
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
              </svg>
              <span>Absensi Siswa</span>
            </NuxtLink>

            <NuxtLink 
              to="/guru_piket/generate-qr" 
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
              </svg>
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink 
              to="/guru_piket/laporan" 
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
              </svg>
              <span>Laporan</span>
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
            <p class="text-sm lg:text-base text-gray-600">Absensi SMK N 71 - JAKARTA</p>
          </div>

          <!-- Stats Cards (5 Cards dengan warna sesuai) -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 lg:gap-4 mb-6">
            <!-- Siswa Hadir (HIJAU) -->
            <div class="bg-green-500 rounded-2xl p-4 lg:p-5 text-white shadow-lg">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1">Jumlah Kehadiran</p>
                  <h3 class="text-2xl lg:text-3xl font-bold">387</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-lg">
                  <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
              </div>
              <p class="text-xs opacity-75">Siswa Hadir</p>
            </div>

            <!-- Siswa Sakit (KUNING) -->
            <div class="bg-yellow-400 rounded-2xl p-4 lg:p-5 text-white shadow-lg">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1">Siswa</p>
                  <h3 class="text-2xl lg:text-3xl font-bold">21</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-lg">
                  <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                </div>
              </div>
              <p class="text-xs opacity-75">Siswa Sakit</p>
            </div>

            <!-- Siswa Izin (BIRU) -->
            <div class="bg-blue-500 rounded-2xl p-4 lg:p-5 text-white shadow-lg">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1">Izin</p>
                  <h3 class="text-2xl lg:text-3xl font-bold">12</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-lg">
                  <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                  </svg>
                </div>
              </div>
              <p class="text-xs opacity-75">Siswa Izin</p>
            </div>

            <!-- Siswa Alpha (MERAH) -->
            <div class="bg-red-500 rounded-2xl p-4 lg:p-5 text-white shadow-lg">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1">Alpha</p>
                  <h3 class="text-2xl lg:text-3xl font-bold">12</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-lg">
                  <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                  </svg>
                </div>
              </div>
              <p class="text-xs opacity-75">Tidak Hadir</p>
            </div>

            <!-- Total Siswa (UNGU/PURPLE) -->
            <div class="bg-purple-500 rounded-2xl p-4 lg:p-5 text-white shadow-lg">
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <p class="text-xs lg:text-sm opacity-90 mb-1">Total Siswa</p>
                  <h3 class="text-2xl lg:text-3xl font-bold">432</h3>
                </div>
                <div class="bg-white/20 p-2 rounded-lg">
                  <svg class="w-6 h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                </div>
              </div>
              <p class="text-xs opacity-75">Seluruh Siswa</p>
            </div>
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
                    <span class="font-medium">RPL</span>
                    <span>80%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-8">
                    <div class="bg-blue-500 h-8 rounded-full" style="width: 80%"></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium">Animasi</span>
                    <span>75%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-8">
                    <div class="bg-red-500 h-8 rounded-full" style="width: 75%"></div>
                  </div>
                </div>
                <div>
                  <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium">DKV</span>
                    <span>70%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-8">
                    <div class="bg-yellow-500 h-8 rounded-full" style="width: 70%"></div>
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

            <!-- Ranking Kehadiran Table -->
            <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
              <h3 class="text-lg font-bold text-gray-800 mb-4">Ranking Kehadiran Per Kelas</h3>
              <div class="overflow-auto">
                <table class="w-full text-sm">
                  <thead>
                    <tr class="border-b">
                      <th class="text-left py-2 font-semibold">Kelas</th>
                      <th class="text-right py-2 font-semibold">Persentase</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="border-b">
                      <td class="py-3">12 RPL</td>
                      <td class="text-right">92.5%</td>
                    </tr>
                    <tr class="border-b">
                      <td class="py-3">11 RPL</td>
                      <td class="text-right">90.0%</td>
                    </tr>
                    <tr class="border-b">
                      <td class="py-3">12 RPL</td>
                      <td class="text-right">89.0%</td>
                    </tr>
                    <tr class="border-b">
                      <td class="py-3">11 RPL</td>
                      <td class="text-right">87.5%</td>
                    </tr>
                    <tr>
                      <td class="py-3">10 RPL</td>
                      <td class="text-right">85.0%</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Statistik Bulanan Chart -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6 mt-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Statistik Bulanan</h3>
            <div class="h-64 flex items-end justify-around border-b border-l border-gray-300">
              <div class="text-center">
                <div class="w-12 bg-blue-500 rounded-t" style="height: 150px"></div>
                <p class="text-xs mt-2">Jan</p>
              </div>
              <div class="text-center">
                <div class="w-12 bg-blue-500 rounded-t" style="height: 180px"></div>
                <p class="text-xs mt-2">Feb</p>
              </div>
              <div class="text-center">
                <div class="w-12 bg-blue-500 rounded-t" style="height: 160px"></div>
                <p class="text-xs mt-2">Mar</p>
              </div>
              <div class="text-center">
                <div class="w-12 bg-blue-500 rounded-t" style="height: 200px"></div>
                <p class="text-xs mt-2">Apr</p>
              </div>
              <div class="text-center">
                <div class="w-12 bg-blue-500 rounded-t" style="height: 170px"></div>
                <p class="text-xs mt-2">Mei</p>
              </div>
            </div>
            <div class="flex justify-center gap-6 text-xs mt-4">
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                <span>Hadir</span>
              </div>
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                <span>Alpha</span>
              </div>
              <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                <span>Izin</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const mobileMenuOpen = ref(false)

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
