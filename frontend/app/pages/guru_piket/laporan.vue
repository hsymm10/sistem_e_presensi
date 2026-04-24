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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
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

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Laporan</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Guru Piket</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/guru-piket.png" alt="Operator" class="w-full h-full object-cover"/>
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
            <NuxtLink to="/guru_piket/dashboard" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium" active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/absensi-siswa" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium" active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
              </svg>
              <span>Absensi Siswa</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/generate-qr" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium" active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
              </svg>
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/laporan" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium" active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
              </svg>
              <span>Laporan</span>
            </NuxtLink>
          </nav>
        </div>

        <div class="px-4 pb-6">
          <button @click="handleLogout" class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
            </svg>
            Logout
          </button>
        </div>
      </aside>

      <!-- Content Area -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Laporan Absensi</h2>
            <p class="text-sm lg:text-base text-gray-600">Lihat dan export laporan absensi siswa</p>
          </div>

          <!-- Filter Section -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Filter Laporan</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
              <!-- Jurusan -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jurusan</label>
                <button
                  @click="toggleJurusanDropdown"
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                >
                  <span>{{ selectedJurusan || 'Semua' }}</span>
                  <svg
                    class="w-5 h-5 transition-transform"
                    :class="jurusanDropdownOpen ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
                <div
                  v-if="jurusanDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden"
                >
                  <button
                    @click="selectJurusan('Semua')"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-medium border-b"
                  >
                    Semua Jurusan
                  </button>
                  <button
                    v-for="jurusan in jurusanList"
                    :key="jurusan"
                    @click="selectJurusan(jurusan)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-medium border-b last:border-b-0"
                  >
                    {{ jurusan }}
                  </button>
                </div>
              </div>

              <!-- Kelas (tergantung jurusan) -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                <button
                  @click="toggleKelasDropdown"
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                  :class="{ 'opacity-50 cursor-not-allowed': selectedJurusan && selectedJurusan !== 'Semua' && !filteredKelasList.length }"
                >
                  <span>{{ selectedKelas || 'Semua' }}</span>
                  <svg
                    class="w-5 h-5 transition-transform"
                    :class="kelasDropdownOpen ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
                <div
                  v-if="kelasDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto"
                >
                  <button
                    @click="selectKelas('Semua')"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-medium border-b"
                  >
                    Semua Kelas
                  </button>
                  <button
                    v-for="kelas in filteredKelasList"
                    :key="kelas"
                    @click="selectKelas(kelas)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-medium border-b last:border-b-0"
                  >
                    {{ kelas }}
                  </button>
                  <p
                    v-if="selectedJurusan !== 'Semua' && !filteredKelasList.length"
                    class="px-4 py-3 text-xs text-gray-400"
                  >
                    Tidak ada kelas untuk jurusan ini
                  </p>
                </div>
              </div>

              <!-- Tanggal Mulai -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai</label>
                <input
                  v-model="startDate"
                  type="date"
                  class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                />
              </div>

              <!-- Tanggal Akhir -->
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Akhir</label>
                <input
                  v-model="endDate"
                  type="date"
                  class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                />
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-end">
              <button
                @click="loadLaporan"
                class="bg-[#0A1175] hover:bg-[#152490] text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg flex items-center justify-center gap-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Tampilkan Laporan
              </button>
              <button
                @click="exportExcel"
                :disabled="!isLoaded"
                class="bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg disabled:cursor-not-allowed flex items-center justify-center gap-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
              </button>
            </div>
          </div>

          <!-- Summary Stats -->
          <div v-if="isLoaded" class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-green-500 rounded-2xl p-4 text-white shadow-lg">
              <p class="text-sm opacity-90 mb-1">Total Hadir</p>
              <h3 class="text-3xl font-bold">{{ summary.hadir }}</h3>
            </div>
            <div class="bg-yellow-400 rounded-2xl p-4 text-white shadow-lg">
              <p class="text-sm opacity-90 mb-1">Total Sakit</p>
              <h3 class="text-3xl font-bold">{{ summary.sakit }}</h3>
            </div>
            <div class="bg-blue-500 rounded-2xl p-4 text-white shadow-lg">
              <p class="text-sm opacity-90 mb-1">Total Izin</p>
              <h3 class="text-3xl font-bold">{{ summary.izin }}</h3>
            </div>
            <div class="bg-red-500 rounded-2xl p-4 text-white shadow-lg">
              <p class="text-sm opacity-90 mb-1">Total Alpha</p>
              <h3 class="text-3xl font-bold">{{ summary.alpha }}</h3>
            </div>
          </div>

          <!-- Table Section -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Data Laporan Absensi</h3>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="border-b-2 border-gray-300">
                    <th class="text-left py-3 px-4 font-bold text-gray-700">No</th>
                    <th class="text-left py-3 px-4 font-bold text-gray-700">NIS</th>
                    <th class="text-left py-3 px-4 font-bold text-gray-700">Nama Siswa</th>
                    <th class="text-left py-3 px-4 font-bold text-gray-700">Kelas</th>
                    <th class="text-left py-3 px-4 font-bold text-gray-700">Jurusan</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-700">Hadir</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-700">Sakit</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-700">Izin</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-700">Alpha</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-700">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="!isLoaded" class="border-b">
                    <td colspan="10" class="text-center py-8 text-gray-500">
                      <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                        <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
                      </svg>
                      <p class="text-lg font-semibold">Belum ada data laporan</p>
                      <p class="text-sm">Silahkan pilih filter dan klik "Tampilkan Laporan"</p>
                    </td>
                  </tr>
                  <tr
                    v-for="(item, index) in laporanData"
                    :key="index"
                    class="border-b hover:bg-gray-50 transition-all"
                  >
                    <td class="py-3 px-4">{{ index + 1 }}</td>
                    <td class="py-3 px-4">{{ item.nis }}</td>
                    <td class="py-3 px-4 font-medium">{{ item.nama }}</td>
                    <td class="py-3 px-4">{{ item.kelas }}</td>
                    <td class="py-3 px-4">{{ item.jurusan }}</td>
                    <td class="py-3 px-4 text-center">
                      <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">{{ item.hadir }}</span>
                    </td>
                    <td class="py-3 px-4 text-center">
                      <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">{{ item.sakit }}</span>
                    </td>
                    <td class="py-3 px-4 text-center">
                      <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">{{ item.izin }}</span>
                    </td>
                    <td class="py-3 px-4 text-center">
                      <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">{{ item.alpha }}</span>
                    </td>
                    <td class="py-3 px-4 text-center font-bold">{{ item.total }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const mobileMenuOpen = ref(false)
const jurusanDropdownOpen = ref(false)
const kelasDropdownOpen = ref(false)

const selectedJurusan = ref('Semua')
const selectedKelas = ref('Semua')
const startDate = ref('')
const endDate = ref('')
const isLoaded = ref(false)

const jurusanList = ['Animasi', 'DKV', 'RPL']

// mapping kelas per jurusan untuk filter
const kelasMap = {
  RPL: ['XII RPL 1', 'XII RPL 2', 'XI RPL 1', 'XI RPL 2', 'X RPL 1', 'X RPL 2'],
  Animasi: ['XII ANIM 1', 'XII ANIM 2', 'XI ANIM 1', 'XI ANIM 2', 'X ANIM 1', 'X ANIM 2'],
  DKV: ['XII DKV 1', 'XII DKV 2', 'XI DKV 1', 'XI DKV 2', 'X DKV 1', 'X DKV 2']
}

// jika jurusan "Semua" tampilkan semua kelas gabungan
const allKelas = computed(() => {
  const all = new Set()
  Object.values(kelasMap).forEach(arr => arr.forEach(k => all.add(k)))
  return Array.from(all)
})

// kelas yang ditampilkan di dropdown tergantung jurusan
const filteredKelasList = computed(() => {
  if (selectedJurusan.value === 'Semua' || !selectedJurusan.value) {
    return allKelas.value
  }
  return kelasMap[selectedJurusan.value] || []
})

const laporanData = ref([])

const summary = computed(() => {
  if (!isLoaded.value) return { hadir: 0, sakit: 0, izin: 0, alpha: 0 }
  return {
    hadir: laporanData.value.reduce((sum, item) => sum + item.hadir, 0),
    sakit: laporanData.value.reduce((sum, item) => sum + item.sakit, 0),
    izin: laporanData.value.reduce((sum, item) => sum + item.izin, 0),
    alpha: laporanData.value.reduce((sum, item) => sum + item.alpha, 0)
  }
})

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const toggleJurusanDropdown = () => {
  jurusanDropdownOpen.value = !jurusanDropdownOpen.value
  kelasDropdownOpen.value = false
}

const toggleKelasDropdown = () => {
  // kalau jurusan sudah dipilih spesifik tapi tidak ada kelas, jangan buka
  if (selectedJurusan.value && selectedJurusan.value !== 'Semua' && !filteredKelasList.value.length) {
    alert('Tidak ada kelas untuk jurusan ini')
    return
  }
  kelasDropdownOpen.value = !kelasDropdownOpen.value
  jurusanDropdownOpen.value = false
}

const selectJurusan = (jurusan) => {
  selectedJurusan.value = jurusan
  // reset kelas setiap kali jurusan berubah supaya tidak nyangkut
  selectedKelas.value = 'Semua'
  jurusanDropdownOpen.value = false
}

const selectKelas = (kelas) => {
  selectedKelas.value = kelas
  kelasDropdownOpen.value = false
}

const loadLaporan = () => {
  if (!startDate.value || !endDate.value) {
    alert('Harap pilih tanggal mulai dan tanggal akhir!')
    return
  }
  // contoh data statis; nanti ganti dengan fetch dari API
  isLoaded.value = true
  laporanData.value = [
    { nis: '2021001', nama: 'Ahmad Fauzi',  kelas: 'XII RPL 1', jurusan: 'RPL', hadir: 18, sakit: 1, izin: 0, alpha: 1, total: 20 },
    { nis: '2021002', nama: 'Siti Nurhaliza', kelas: 'XII RPL 1', jurusan: 'RPL', hadir: 20, sakit: 0, izin: 0, alpha: 0, total: 20 },
    { nis: '2021003', nama: 'Budi Santoso',  kelas: 'XII RPL 1', jurusan: 'RPL', hadir: 17, sakit: 2, izin: 1, alpha: 0, total: 20 },
    { nis: '2021004', nama: 'Dewi Lestari', kelas: 'XII RPL 2', jurusan: 'RPL', hadir: 19, sakit: 0, izin: 1, alpha: 0, total: 20 },
    { nis: '2021005', nama: 'Eko Prasetyo', kelas: 'XII ANIM 1', jurusan: 'Animasi', hadir: 16, sakit: 1, izin: 0, alpha: 3, total: 20 },
    { nis: '2021006', nama: 'Fitria Rahmawati', kelas: 'XII DKV 1', jurusan: 'DKV', hadir: 20, sakit: 0, izin: 0, alpha: 0, total: 20 }
  ]
}

const exportExcel = () => {
  if (!isLoaded.value) return
  alert('Export ke Excel akan segera tersedia!')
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
