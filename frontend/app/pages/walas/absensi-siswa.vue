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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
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
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Absensi Siswa</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Wali Kelas</p>
            <p class="text-xs text-gray-500">X RPL 2</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/walas.png" alt="Wali Kelas" class="w-full h-full object-cover"/>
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
              to="/walas/dashboard" 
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
              to="/walas/absensi-siswa" 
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
              to="/walas/laporan" 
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

      <!-- Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Absensi Siswa</h2>
            <p class="text-sm lg:text-base text-gray-600">Input dan kelola absensi siswa kelas Anda</p>
          </div>

          <!-- Filter & Search Section -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6 mb-6">
            <div class="flex flex-col lg:flex-row gap-4 items-end">
              <!-- Pilih Tanggal -->
              <div class="relative flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                <button @click="toggleCalendar" class="w-full bg-white border border-gray-400 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all hover:bg-gray-50">
                  <span class="text-sm">{{ selectedDate || 'Hari/Bulan/Tahun' }}</span>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                  </svg>
                </button>
                <!-- Calendar Modal -->
                <div v-if="calendarOpen" class="absolute z-50 mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-4 w-80">
                  <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth" class="p-2 hover:bg-gray-100 rounded-lg">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7"/>
                      </svg>
                    </button>
                    <span class="font-bold text-gray-800">{{ currentMonthYear }}</span>
                    <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded-lg">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7"/>
                      </svg>
                    </button>
                  </div>
                  <div class="grid grid-cols-7 gap-1 text-center text-sm mb-4">
                    <div v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']" :key="day" class="font-semibold text-gray-600 py-2 text-xs">
                      {{ day }}
                    </div>
                    <button v-for="date in calendarDates" :key="date.full"
                      @click="selectDate(date)"
                      :class="['py-2 rounded-lg hover:bg-blue-100 transition-all text-xs', date.isToday ? 'bg-blue-500 text-white hover:bg-blue-600' : 'text-gray-700', !date.isCurrentMonth ? 'text-gray-300' : '']">
                      {{ date.day }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Search Input -->
              <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cari</label>
                <input v-model="searchQuery" type="text" placeholder="Cari NIS/Nama Siswa..." class="w-full bg-white border border-gray-400 text-gray-700 font-semibold py-3 px-4 rounded-xl focus:outline-none focus:border-blue-500 transition-all text-sm"/>
              </div>

              <!-- Filter Button -->
              <button @click="applyFilter" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-xl transition-all">
                Filter
              </button>
            </div>

            <!-- Download Buttons -->
            <div class="flex gap-3 mt-4 flex-wrap">
              <button @click="downloadPDF" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"/>
                </svg>
                Download PDF
              </button>
              <button @click="downloadExcel" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"/>
                </svg>
                Download Excel
              </button>
            </div>
          </div>

          <!-- Attendance Table -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-bold text-gray-800">Daftar Siswa</h3>
              <div class="text-sm text-gray-600">
                Total: <span class="font-bold text-[#0A1175]">{{ filteredSiswaList.length }}</span> Siswa
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-[#0A1175] text-white">
                    <th class="text-center py-3 px-3 font-bold rounded-tl-xl">No</th>
                    <th class="text-left py-3 px-3 font-bold">NIS</th>
                    <th class="text-left py-3 px-3 font-bold">Nama Siswa</th>
                    <th class="text-center py-3 px-3 font-bold">Status</th>
                    <th class="text-center py-3 px-3 font-bold">Jam Masuk</th>
                    <th class="text-center py-3 px-3 font-bold">Jam Keluar</th>
                    <th class="text-center py-3 px-3 font-bold">Keterangan</th>
                    <th class="text-center py-3 px-3 font-bold rounded-tr-xl">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(siswa, index) in filteredSiswaList" :key="index" class="border-b hover:bg-gray-50">
                    <td class="py-3 px-3 text-center">{{ index + 1 }}</td>
                    <td class="py-3 px-3 font-medium">{{ siswa.nis }}</td>
                    <td class="py-3 px-3">{{ siswa.nama }}</td>
                    <td class="py-3 px-3 text-center">
                      <select v-model="siswa.status" :class="['text-xs font-bold py-2 px-3 rounded-lg border-0 cursor-pointer', getStatusColor(siswa.status)]">
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                        <option value="Terlambat">Terlambat</option>
                        <option value="Alpha">Alpha</option>
                      </select>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <input v-model="siswa.jamMasuk" type="time" class="w-20 border border-gray-300 rounded px-2 py-1 text-xs text-center"/>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <input v-model="siswa.jamKeluar" type="time" class="w-20 border border-gray-300 rounded px-2 py-1 text-xs text-center"/>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="text-xs text-gray-600">{{ siswa.keterangan || '-' }}</span>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <button @click="openModal(index)" class="p-2 hover:bg-blue-100 rounded text-blue-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Save Button -->
            <div class="mt-6 flex justify-end gap-3">
              <button @click="saveLaporanAbsensi" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Absensi
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Modal Isi Keterangan -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-3xl shadow-2xl p-6 w-full max-w-md max-h-[90vh] overflow-y-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Isi Keterangan</h2>

        <!-- Form Fields -->
        <div class="space-y-4">
          <!-- NIS -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">NIS:</label>
            <input type="text" v-model="editingSiswa.nis" disabled class="w-full bg-gray-100 border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-medium"/>
          </div>

          <!-- Nama Siswa -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Siswa:</label>
            <input type="text" v-model="editingSiswa.nama" disabled class="w-full bg-gray-100 border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-medium"/>
          </div>

          <!-- Jenis Keterangan -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Keterangan:</label>
            <div class="relative">
              <button @click="toggleStatusDropdown" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-semibold text-left flex items-center justify-between">
                <span>{{ editingSiswa.status }}</span>
                <svg class="w-5 h-5 transition-transform" :class="statusDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <div v-if="statusDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-lg border border-gray-300 overflow-hidden">
                <button @click="selectStatus('Hadir')" class="w-full text-left px-4 py-3 hover:bg-green-50 text-gray-700 font-medium border-b text-sm">Hadir</button>
                <button @click="selectStatus('Sakit')" class="w-full text-left px-4 py-3 hover:bg-yellow-50 text-gray-700 font-medium border-b text-sm">Sakit</button>
                <button @click="selectStatus('Izin')" class="w-full text-left px-4 py-3 hover:bg-blue-50 text-gray-700 font-medium border-b text-sm">Izin</button>
                <button @click="selectStatus('Terlambat')" class="w-full text-left px-4 py-3 hover:bg-gray-50 text-gray-700 font-medium border-b text-sm">Terlambat</button>
                <button @click="selectStatus('Alpha')" class="w-full text-left px-4 py-3 hover:bg-red-50 text-gray-700 font-medium text-sm">Alpha</button>
              </div>
            </div>
          </div>

          <!-- Jam Masuk (untuk Hadir dan Terlambat) -->
          <div v-if="editingSiswa.status === 'Hadir' || editingSiswa.status === 'Terlambat'">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Masuk:</label>
            <input v-model="editingSiswa.jamMasuk" type="time" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-medium focus:outline-none focus:border-blue-500"/>
          </div>

          <!-- Jam Keluar (untuk Hadir dan Terlambat) -->
          <div v-if="editingSiswa.status === 'Hadir' || editingSiswa.status === 'Terlambat'">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Keluar:</label>
            <input v-model="editingSiswa.jamKeluar" type="time" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-medium focus:outline-none focus:border-blue-500"/>
          </div>

          <!-- Keterangan -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan:</label>
            <textarea v-model="editingSiswa.keterangan" placeholder="Masukan Keterangan Disini" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-medium h-24 resize-none focus:outline-none focus:border-blue-500"/>
          </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 mt-6">
          <button @click="closeModal" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
            Kembali
          </button>
          <button @click="submitModal" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all">
            Submit
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const mobileMenuOpen = ref(false)
const calendarOpen = ref(false)
const selectedDate = ref('')
const searchQuery = ref('')
const showModal = ref(false)
const statusDropdownOpen = ref(false)
const currentEditIndex = ref(null)

const currentMonth = ref(new Date().getMonth())
const currentYear = ref(new Date().getFullYear())

const editingSiswa = ref({
  nis: '',
  nama: '',
  status: 'Hadir',
  jamMasuk: '07:00',
  jamKeluar: '14:00',
  keterangan: ''
})

const siswaList = ref([
  { nis: '001', nama: 'Ade Citra Hasnaning Sutrisno', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '002', nama: 'Aditya Bayu Pratama', status: 'Hadir', jamMasuk: '07:05', jamKeluar: '14:00', keterangan: '' },
  { nis: '003', nama: 'Ahmad Ari Santosa', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '004', nama: 'Alfira Dwi Putri', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
  { nis: '005', nama: 'Aliya Azzahra', status: 'Sakit', jamMasuk: '', jamKeluar: '', keterangan: 'Pilek' },
  { nis: '006', nama: 'Andika Pratama', status: 'Izin', jamMasuk: '', jamKeluar: '', keterangan: 'Acara Keluarga' },
  { nis: '007', nama: 'Anggela Meike Saputri', status: 'Terlambat', jamMasuk: '07:30', jamKeluar: '14:00', keterangan: 'Terlambat Masuk' },
  { nis: '008', nama: 'Anita Rahmadani', status: 'Hadir', jamMasuk: '07:00', jamKeluar: '14:00', keterangan: '' },
])

const getStatusColor = (status) => {
  switch(status) {
    case 'Hadir':
      return 'bg-green-100 text-green-700'
    case 'Sakit':
      return 'bg-yellow-100 text-yellow-700'
    case 'Izin':
      return 'bg-blue-100 text-blue-700'
    case 'Terlambat':
      return 'bg-gray-200 text-gray-700'
    case 'Alpha':
      return 'bg-red-100 text-red-700'
    default:
      return 'bg-gray-100 text-gray-700'
  }
}

const filteredSiswaList = computed(() => {
  return siswaList.value.filter(siswa => {
    const matchesSearch = siswa.nis.includes(searchQuery.value) || 
                         siswa.nama.toLowerCase().includes(searchQuery.value.toLowerCase())
    return matchesSearch
  })
})

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const toggleCalendar = () => {
  calendarOpen.value = !calendarOpen.value
}

const selectDate = (date) => {
  if (date.isCurrentMonth) {
    selectedDate.value = date.formatted
    calendarOpen.value = false
  }
}

const prevMonth = () => {
  if (currentMonth.value === 0) {
    currentMonth.value = 11
    currentYear.value--
  } else {
    currentMonth.value--
  }
}

const nextMonth = () => {
  if (currentMonth.value === 11) {
    currentMonth.value = 0
    currentYear.value++
  } else {
    currentMonth.value++
  }
}

const currentMonthYear = computed(() => {
  const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
  return `${months[currentMonth.value]} ${currentYear.value}`
})

const calendarDates = computed(() => {
  const firstDay = new Date(currentYear.value, currentMonth.value, 1).getDay()
  const daysInMonth = new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
  const daysInPrevMonth = new Date(currentYear.value, currentMonth.value, 0).getDate()
  
  const dates = []
  const today = new Date()
  
  for (let i = firstDay - 1; i >= 0; i--) {
    const day = daysInPrevMonth - i
    dates.push({
      day,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${currentMonth.value}-${day}`,
      formatted: `${day}/${currentMonth.value}/${currentYear.value}`
    })
  }
  
  for (let i = 1; i <= daysInMonth; i++) {
    const isToday = today.getDate() === i && today.getMonth() === currentMonth.value && today.getFullYear() === currentYear.value
    dates.push({
      day: i,
      isCurrentMonth: true,
      isToday,
      full: `${currentYear.value}-${currentMonth.value + 1}-${i}`,
      formatted: `${i}/${currentMonth.value + 1}/${currentYear.value}`
    })
  }
  
  const remainingDays = 42 - dates.length
  for (let i = 1; i <= remainingDays; i++) {
    dates.push({
      day: i,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${currentMonth.value + 2}-${i}`,
      formatted: `${i}/${currentMonth.value + 2}/${currentYear.value}`
    })
  }
  
  return dates
})

const openModal = (index) => {
  currentEditIndex.value = index
  const siswa = siswaList.value[index]
  editingSiswa.value = {
    nis: siswa.nis,
    nama: siswa.nama,
    status: siswa.status,
    jamMasuk: siswa.jamMasuk,
    jamKeluar: siswa.jamKeluar,
    keterangan: siswa.keterangan
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  statusDropdownOpen.value = false
}

const toggleStatusDropdown = () => {
  statusDropdownOpen.value = !statusDropdownOpen.value
}

const selectStatus = (status) => {
  editingSiswa.value.status = status
  if (status !== 'Hadir' && status !== 'Terlambat') {
    editingSiswa.value.jamMasuk = ''
    editingSiswa.value.jamKeluar = ''
  }
  statusDropdownOpen.value = false
}

const submitModal = () => {
  siswaList.value[currentEditIndex.value] = {
    ...siswaList.value[currentEditIndex.value],
    status: editingSiswa.value.status,
    jamMasuk: editingSiswa.value.jamMasuk,
    jamKeluar: editingSiswa.value.jamKeluar,
    keterangan: editingSiswa.value.keterangan
  }
  alert(`Data absensi ${editingSiswa.value.nama} berhasil diperbarui!`)
  closeModal()
}

const downloadPDF = () => {
  alert('Download PDF - Fitur akan diintegrasikan dengan backend')
  console.log('Tanggal:', selectedDate.value)
  console.log('Data:', filteredSiswaList.value)
}

const downloadExcel = () => {
  alert('Download Excel - Fitur akan diintegrasikan dengan backend')
  console.log('Tanggal:', selectedDate.value)
  console.log('Data:', filteredSiswaList.value)
}

const applyFilter = () => {
  console.log('Filter terapkan:', selectedDate.value)
}

const saveLaporanAbsensi = () => {
  alert('Absensi berhasil disimpan!')
  console.log('Data absensi:', siswaList.value)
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
