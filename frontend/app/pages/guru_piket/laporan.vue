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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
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
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>

          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/guru_piket/dashboard" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold" active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/absensi-siswa" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold" active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
              </svg>
              <span>Absensi Siswa</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/generate-qr" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold" active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
              </svg>
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/laporan" @click="toggleMobileMenu" class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold" active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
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
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-bold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                >
                  <span>{{ selectedJurusan || 'Semua' }}</span>
                  <Icon name="lucide:chevron-down" class="w-5 h-5 transition-transform" :class="jurusanDropdownOpen ? 'rotate-180' : ''" />
                </button>
                <div
                  v-if="jurusanDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden"
                >
                  <button
                    @click="selectJurusan('Semua')"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b"
                  >
                    Semua Jurusan
                  </button>
                  <button
                    v-for="jurusan in jurusanList"
                    :key="jurusan"
                    @click="selectJurusan(jurusan)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b last:border-b-0"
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
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-bold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                  :class="{ 'opacity-50 cursor-not-allowed': selectedJurusan && selectedJurusan !== 'Semua' && !filteredKelasList.length }"
                >
                  <span>{{ selectedKelas || 'Semua' }}</span>
                  <Icon name="lucide:chevron-down" class="w-5 h-5 transition-transform" :class="kelasDropdownOpen ? 'rotate-180' : ''" />
                </button>
                <div
                  v-if="kelasDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto"
                >
                  <button
                    @click="selectKelas('Semua')"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b"
                  >
                    Semua Kelas
                  </button>
                  <button
                    v-for="kelas in filteredKelasList"
                    :key="kelas"
                    @click="selectKelas(kelas)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b last:border-b-0"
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
                class="bg-[#0A1175] hover:bg-[#152490] text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md flex items-center justify-center gap-2"
              >
                <Icon name="lucide:search" class="w-5 h-5" />
                Tampilkan Laporan
              </button>
              <button
                @click="exportPDF"
                :disabled="!isLoaded"
                class="bg-red-600 hover:bg-red-700 disabled:bg-gray-400 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md disabled:cursor-not-allowed flex items-center justify-center gap-2"
              >
                <Icon name="lucide:file-down" class="w-5 h-5" />
                Export PDF
              </button>
            </div>
          </div>

          <!-- Summary Stats -->
          <div v-if="isLoaded" class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-emerald-600 rounded-2xl p-6 text-white shadow-md">
              <p class="text-xs font-black uppercase opacity-80 mb-1">Total Hadir</p>
              <h3 class="text-4xl font-black">{{ summary.hadir }}</h3>
            </div>
            <div class="bg-amber-500 rounded-2xl p-6 text-white shadow-md">
              <p class="text-xs font-black uppercase opacity-80 mb-1">Total Sakit</p>
              <h3 class="text-4xl font-black">{{ summary.sakit }}</h3>
            </div>
            <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-md">
              <p class="text-xs font-black uppercase opacity-80 mb-1">Total Izin</p>
              <h3 class="text-4xl font-black">{{ summary.izin }}</h3>
            </div>
            <div class="bg-red-600 rounded-2xl p-6 text-white shadow-md">
              <p class="text-xs font-black uppercase opacity-80 mb-1">Total Alpha</p>
              <h3 class="text-4xl font-black">{{ summary.alpha }}</h3>
            </div>
          </div>

          <!-- Table Section -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Data Laporan Absensi</h3>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-[#0A1175] text-white">
                    <th class="text-left py-4 px-4 font-black uppercase text-xs rounded-tl-xl">No</th>
                    <th class="text-left py-4 px-4 font-black uppercase text-xs">NIS</th>
                    <th class="text-left py-4 px-4 font-black uppercase text-xs">Nama Siswa</th>
                    <th class="text-left py-4 px-4 font-black uppercase text-xs">Kelas</th>
                    <th class="text-left py-4 px-4 font-black uppercase text-xs">Jurusan</th>
                    <th class="text-center py-4 px-4 font-black uppercase text-xs">Hadir</th>
                    <th class="text-center py-4 px-4 font-black uppercase text-xs">Sakit</th>
                    <th class="text-center py-4 px-4 font-black uppercase text-xs">Izin</th>
                    <th class="text-center py-4 px-4 font-black uppercase text-xs">Alpha</th>
                    <th class="text-center py-4 px-4 font-black uppercase text-xs rounded-tr-xl">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="!isLoaded" class="border-b">
                    <td colspan="10" class="text-center py-8 text-gray-500">
                      <Icon name="lucide:file-search" class="w-16 h-16 mx-auto mb-3 text-gray-200" />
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
                    <td class="py-3 px-4 font-bold">{{ item.nama }}</td>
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

const loadLaporan = async () => {
  if (!startDate.value || !endDate.value) {
    alert('Harap pilih tanggal mulai dan tanggal akhir!')
    return
  }
  
  isLoaded.value = false
  laporanData.value = []

  try {
    const params = new URLSearchParams({
      jurusan: selectedJurusan.value === 'Semua' ? '' : selectedJurusan.value,
      kelas: selectedKelas.value === 'Semua' ? '' : selectedKelas.value,
      tanggal_awal: startDate.value,
      tanggal_akhir: endDate.value
    }).toString()

    const response = await $fetch(`/api/presensi?${params}`, {
        headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
    })
    
    if (response.success) {
      laporanData.value = response.data
      isLoaded.value = true
    }
  } catch (error) {
    console.error('Error loading laporan:', error)
    alert('Gagal memuat data laporan.')
  }
}

const exportPDF = () => {
  if (!isLoaded.value) return
  
  const params = new URLSearchParams({
    kelas: selectedKelas.value === 'Semua' ? '' : selectedKelas.value,
    tanggal_awal: startDate.value,
    tanggal_akhir: endDate.value
  }).toString()

  const url = `${useRuntimeConfig().public.apiBase}/presensi/export-pdf?${params}`
  window.open(url, '_blank')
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
