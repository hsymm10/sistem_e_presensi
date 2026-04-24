<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg"/>
          <h1 class="text-white text-2xl font-extrabold text-center leading-tight">E-Absensi Siswa</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK N 71 Jakarta</p>
        </div>
      </div>
      
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink 
          to="/walas/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
          </svg>
          <span>Dashboard</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/absensi-siswa"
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
          to="/walas/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
          </svg>
          <span>Laporan</span>
        </NuxtLink>
      </nav>
      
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
      <!-- Top Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="text-lg lg:text-2xl font-bold text-gray-800">Laporan Absensi</h1>
        <div class="flex items-center gap-3">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Wali Kelas</p>
            <p class="text-xs text-gray-500">XI RPL 2</p>
          </div>
          <div class="w-10 lg:w-12 h-10 lg:h-12 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600 flex-shrink-0">
            <img src="/walas.png" alt="Walas" class="w-full h-full object-cover"/>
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
                <h1 class="text-white text-xl font-extrabold">E-Absensi Siswa</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK N 71 Jakarta</p>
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
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
              </svg>
              <span>Dashboard</span>
            </NuxtLink>
            
            <NuxtLink 
              to="/walas/absensi-siswa" 
              @click="closeMobileMenu"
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
              to="/walas/laporan" 
              @click="closeMobileMenu"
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

      <!-- Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Filter Section -->
          <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 mb-6 border-l-4 border-[#0A1175]">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Filter Data</h2>
            <div class="flex flex-col sm:flex-row items-end gap-4">
              <div class="flex-1 w-full sm:max-w-xs">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Bulan</label>
                <select v-model="selectedBulan" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#0A1175] transition-all text-gray-700">
                  <option v-for="bulan in bulanList" :key="bulan.value" :value="bulan.value">
                    {{ bulan.label }}
                  </option>
                </select>
              </div>
              <div class="flex gap-3 w-full sm:w-auto">
                <button @click="downloadPDF" class="flex-1 sm:flex-none flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg transition-all">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/>
                  </svg>
                  PDF
                </button>
                <button @click="downloadExcel" class="flex-1 sm:flex-none flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-3 rounded-lg transition-all">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
                  </svg>
                  Excel
                </button>
              </div>
            </div>
          </div>

          <!-- Statistik Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Card Hadir -->
            <div class="bg-gradient-to-b from-green-100 to-green-50 rounded-2xl p-6 shadow-md border-2 border-green-200 hover:shadow-lg transition-all">
              <div class="text-center">
                <p class="text-sm font-semibold text-gray-700 mb-2">Siswa Hadir</p>
                <p class="text-5xl font-bold text-green-700">{{ statistikData.totalHadir }}</p>
                <p class="text-base font-semibold text-green-600 mt-2">{{ chartData.hadir.toFixed(1) }}%</p>
                <div class="text-4xl mt-3">✓</div>
              </div>
            </div>

            <!-- Card Sakit -->
            <div class="bg-gradient-to-b from-yellow-100 to-yellow-50 rounded-2xl p-6 shadow-md border-2 border-yellow-200 hover:shadow-lg transition-all">
              <div class="text-center">
                <p class="text-sm font-semibold text-gray-700 mb-2">Siswa Sakit</p>
                <p class="text-5xl font-bold text-yellow-700">{{ statistikData.totalSakit }}</p>
                <p class="text-base font-semibold text-yellow-600 mt-2">{{ chartData.sakit.toFixed(1) }}%</p>
                <div class="text-4xl mt-3">🏥</div>
              </div>
            </div>

            <!-- Card Izin -->
            <div class="bg-gradient-to-b from-blue-100 to-blue-50 rounded-2xl p-6 shadow-md border-2 border-blue-200 hover:shadow-lg transition-all">
              <div class="text-center">
                <p class="text-sm font-semibold text-gray-700 mb-2">Siswa Izin</p>
                <p class="text-5xl font-bold text-blue-700">{{ statistikData.totalIzin }}</p>
                <p class="text-base font-semibold text-blue-600 mt-2">{{ chartData.izin.toFixed(1) }}%</p>
                <div class="text-4xl mt-3">📝</div>
              </div>
            </div>

            <!-- Card Alpa -->
            <div class="bg-gradient-to-b from-red-100 to-red-50 rounded-2xl p-6 shadow-md border-2 border-red-200 hover:shadow-lg transition-all">
              <div class="text-center">
                <p class="text-sm font-semibold text-gray-700 mb-2">Siswa Alpa</p>
                <p class="text-5xl font-bold text-red-700">{{ statistikData.totalAlpha }}</p>
                <p class="text-base font-semibold text-red-600 mt-2">{{ chartData.alpha.toFixed(1) }}%</p>
                <div class="text-4xl mt-3">✕</div>
              </div>
            </div>
          </div>

          <!-- Data Table -->
          <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead class="bg-[#0A1175] text-white">
                  <tr>
                    <th class="px-4 lg:px-6 py-4 text-left text-sm font-bold">No</th>
                    <th class="px-4 lg:px-6 py-4 text-left text-sm font-bold">NIS</th>
                    <th class="px-4 lg:px-6 py-4 text-left text-sm font-bold">Nama Siswa</th>
                    <th class="px-4 lg:px-6 py-4 text-left text-sm font-bold">Status</th>
                    <th class="px-4 lg:px-6 py-4 text-left text-sm font-bold">Keterangan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr v-for="(siswa, index) in filteredSiswa" :key="siswa.nis" class="hover:bg-gray-50 transition-all">
                    <td class="px-4 lg:px-6 py-4 text-sm font-semibold text-gray-700">{{ index + 1 }}</td>
                    <td class="px-4 lg:px-6 py-4 text-sm text-gray-700">{{ siswa.nis }}</td>
                    <td class="px-4 lg:px-6 py-4 text-sm text-gray-700">{{ siswa.nama }}</td>
                    <td class="px-4 lg:px-6 py-4 text-sm">
                      <span :class="['px-3 py-1 rounded-full text-xs font-bold', statusColor(siswa.status)]">
                        {{ siswa.status }}
                      </span>
                    </td>
                    <td class="px-4 lg:px-6 py-4 text-sm text-gray-600">{{ siswa.keterangan || '-' }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="bg-gray-50 px-4 lg:px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-2">
              <p class="text-sm text-gray-600">Total Siswa: <span class="font-bold text-gray-800 text-lg">{{ statistikData.total }}</span></p>
              <p class="text-xs text-gray-500">Data untuk bulan: <span class="font-semibold">{{ bulanList.find(b => b.value === selectedBulan)?.label }}</span></p>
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
const selectedBulan = ref('11')

// Data siswa dari Absensi Siswa
const siswaList = ref([
  { nis: '001', nama: 'Ade Citra Hasnaning Sutrisno', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '002', nama: 'Aditya Bayu Pratama', status: 'Hadir', jamMasuk: '07:05', jamKeluar: '14:00', keterangan: '' },
  { nis: '003', nama: 'Ahmad Ari Santosa', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '004', nama: 'Alfira Dwi Putri', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '005', nama: 'Aliya Azzahra', status: 'Sakit', jamMasuk: '', jamKeluar: '', keterangan: 'Pilek' },
  { nis: '006', nama: 'Andika Pratama', status: 'Izin', jamMasuk: '', jamKeluar: '', keterangan: 'Acara Keluarga' },
  { nis: '007', nama: 'Anggela Meike Saputri', status: 'Hadir', jamMasuk: '07:30', jamKeluar: '14:00', keterangan: 'Terlambat Masuk' },
  { nis: '008', nama: 'Anita Rahmadani', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '009', nama: 'Budi Santoso', status: 'Alpha', jamMasuk: '', jamKeluar: '', keterangan: '' },
  { nis: '010', nama: 'Citra Dewi', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '011', nama: 'Diana Putri', status: 'Sakit', jamMasuk: '', jamKeluar: '', keterangan: 'Demam' },
  { nis: '012', nama: 'Eka Prasetya', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
])

// Daftar bulan
const bulanList = [
  { value: '01', label: 'Januari' },
  { value: '02', label: 'Februari' },
  { value: '03', label: 'Maret' },
  { value: '04', label: 'April' },
  { value: '05', label: 'Mei' },
  { value: '06', label: 'Juni' },
  { value: '07', label: 'Juli' },
  { value: '08', label: 'Agustus' },
  { value: '09', label: 'September' },
  { value: '10', label: 'Oktober' },
  { value: '11', label: 'November' },
  { value: '12', label: 'Desember' },
]

// Filter data berdasarkan bulan
const filteredSiswa = computed(() => {
  return siswaList.value
})

// Hitung statistik
const statistikData = computed(() => {
  const hadir = filteredSiswa.value.filter(s => s.status === 'Hadir' || s.status === 'Terlambat').length
  const sakit = filteredSiswa.value.filter(s => s.status === 'Sakit').length
  const izin = filteredSiswa.value.filter(s => s.status === 'Izin').length
  const alpha = filteredSiswa.value.filter(s => s.status === 'Alpha').length
  const total = filteredSiswa.value.length

  return {
    totalHadir: hadir,
    totalSakit: sakit,
    totalIzin: izin,
    totalAlpha: alpha,
    total: total,
  }
})

// Hitung persentase
const chartData = computed(() => {
  const total = statistikData.value.total
  return {
    hadir: (statistikData.value.totalHadir / total) * 100,
    sakit: (statistikData.value.totalSakit / total) * 100,
    izin: (statistikData.value.totalIzin / total) * 100,
    alpha: (statistikData.value.totalAlpha / total) * 100
  }
})

// Status color mapping
const statusColor = (status) => {
  switch(status) {
    case 'Hadir':
    case 'Terlambat':
      return 'bg-green-100 text-green-800 border-l-4 border-green-500'
    case 'Sakit':
      return 'bg-yellow-100 text-yellow-800 border-l-4 border-yellow-500'
    case 'Izin':
      return 'bg-blue-100 text-blue-800 border-l-4 border-blue-500'
    case 'Alpha':
      return 'bg-red-100 text-red-800 border-l-4 border-red-500'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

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

// Download functions (temporary alert for demo)
const downloadPDF = () => {
  const bulanName = bulanList.find(b => b.value === selectedBulan.value)?.label
  alert(`Download PDF untuk bulan ${bulanName} - Fitur akan diintegrasikan dengan backend`)
}

const downloadExcel = () => {
  const bulanName = bulanList.find(b => b.value === selectedBulan.value)?.label
  alert(`Download Excel untuk bulan ${bulanName} - Fitur akan diintegrasikan dengan backend`)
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
