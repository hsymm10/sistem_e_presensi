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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/izin-keluar"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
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

    <!-- Main Content Wrapper -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Header / Topbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <div class="flex items-center gap-3">
          <button @click="$router.back()" class="text-gray-700 p-1 hover:bg-gray-100 rounded-lg hidden lg:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
          </button>
          <div>
            <h1 class="text-lg font-bold text-gray-800">Izin Keluar Siswa</h1>
            <p class="text-xs text-gray-500 font-medium">E-Presensi SMK Negeri 71 Jakarta</p>
          </div>
        </div>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-sm font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-full flex items-center gap-2">
            <Icon name="lucide:calendar" class="w-4 h-4" /> {{ todayLabel }}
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
            <NuxtLink to="/guru_piket/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:layout-dashboard" class="w-5 h-5 flex-shrink-0" />
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/absensi-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:calendar" class="w-5 h-5 flex-shrink-0" />
              <span>Absensi Siswa</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/generate-qr" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:qr-code" class="w-5 h-5 flex-shrink-0" />
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/laporan" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:file-text" class="w-5 h-5 flex-shrink-0" />
              <span>Laporan</span>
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
          <button @click="handleLogout"
            class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
            <Icon name="lucide:log-out" class="w-5 h-5" />
            Logout
          </button>
        </div>
      </aside>

      <!-- Content -->
      <div class="flex-1 p-4 lg:p-6 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Form Input Izin Keluar -->
            <div class="lg:col-span-5 bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
              <div class="p-5 bg-orange-600">
                <h2 class="text-lg font-black text-white flex items-center gap-2">
                  <Icon name="lucide:plus-circle" class="w-6 h-6" />
                  Catat Siswa Izin Keluar
                </h2>
                <p class="text-orange-100 text-xs mt-1">Isi data siswa yang izin keluar sekolah</p>
              </div>

              <div class="p-5 space-y-4">
                <!-- Cari Siswa -->
                <div class="relative">
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cari Nama / NIS Siswa</label>
                  <div class="relative">
                    <input
                      ref="inputRef"
                      v-model="cariQuery"
                      @input="cariSiswa"
                      @keydown.enter.prevent="handleEnter"
                      type="text"
                      placeholder="Ketik nama atau NIS siswa..."
                      class="w-full px-4 py-3 pl-12 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none font-bold text-gray-800 transition-all shadow-sm"
                      autofocus
                    />
                    <Icon name="lucide:search" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" />
                  </div>

                  <!-- Autocomplete -->
                  <div v-if="hasilCari.length > 0" class="absolute z-50 w-full mt-1 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden ring-4 ring-orange-500/10 max-h-60 overflow-y-auto">
                    <div class="p-2 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                      <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Hasil Pencarian</span>
                      <span class="text-[10px] text-orange-600 font-bold italic">Tekan Enter untuk pilih pertama</span>
                    </div>
                    <button
                      v-for="s in hasilCari"
                      :key="s.nis"
                      @click="pilihSiswa(s)"
                      class="w-full text-left px-4 py-3 hover:bg-orange-50 transition-all border-b last:border-b-0 group flex items-center justify-between"
                    >
                      <div>
                        <span class="font-bold text-gray-800 block group-hover:text-orange-600 transition-colors">{{ s.nama }}</span>
                        <span class="text-xs text-gray-500 font-medium">{{ s.kelas }} — NIS: {{ s.nis }}</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span v-if="s.is_present" class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                          <Icon name="lucide:check-circle" class="w-3 h-3" /> Hadir
                        </span>
                        <span v-else class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                          <Icon name="lucide:x-circle" class="w-3 h-3" /> Tidak Hadir
                        </span>
                        <Icon name="lucide:check" class="w-4 h-4 text-orange-400 opacity-0 group-hover:opacity-100 transition-all" />
                      </div>
                    </button>
                  </div>
                </div>

                <!-- Siswa Terpilih (UX Menarik) -->
                <transition name="fade">
                  <div v-if="selectedSiswa" :class="['p-5 rounded-2xl border-2 shadow-sm flex items-center justify-between group relative overflow-hidden', selectedSiswa.is_present ? 'bg-orange-50 border-orange-200' : 'bg-red-50 border-red-200']">
                    <div class="absolute -right-2 -bottom-2 opacity-10 group-hover:scale-110 transition-transform">
                       <Icon name="lucide:user" class="w-20 h-20 text-orange-900" />
                    </div>
                    <div class="relative z-10">
                      <span class="text-[10px] font-black text-orange-600 uppercase tracking-widest block mb-1">Siswa Akan Izin</span>
                      <p class="font-black text-orange-900 text-lg leading-tight">{{ selectedSiswa.nama }}</p>
                      <p class="text-xs text-orange-700 font-bold mt-1 uppercase">{{ selectedSiswa.kelas }} — NIS: {{ selectedSiswa.nis }}</p>
                      <span v-if="!selectedSiswa.is_present" class="text-xs text-red-600 font-black mt-2 flex items-center gap-1">
                        <Icon name="lucide:alert-triangle" class="w-4 h-4" />
                        Siswa ini tidak hadir di sekolah hari ini.
                      </span>
                    </div>
                    <button @click="resetSelection" class="bg-white/80 hover:bg-white text-red-500 p-2 rounded-lg shadow-sm transition-all relative z-10 border border-red-100">
                      <Icon name="lucide:x" class="w-5 h-5" />
                    </button>
                  </div>
                </transition>

                <!-- Pilih Alasan (Preset) -->
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Alasan Keluar</label>
                  <div class="grid grid-cols-2 gap-2 mb-3">
                    <button
                      v-for="al in presetAlasan"
                      :key="al"
                      @click="form.alasan = al"
                      :class="['px-3 py-3 rounded-xl text-sm font-black border-2 transition-all shadow-sm active:scale-95', form.alasan === al ? 'bg-orange-500 text-white border-orange-500 shadow-orange-200' : 'bg-gray-50 text-gray-700 border-gray-100 hover:border-orange-300 hover:bg-white']"
                    >
                      {{ al }}
                    </button>
                  </div>
                  <input
                    v-model="form.alasan"
                    type="text"
                    placeholder="Atau ketik alasan lainnya..."
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none text-sm font-bold text-gray-800 shadow-sm"
                  />
                </div>

                <!-- Keterangan -->
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Keterangan (opsional)</label>
                  <textarea
                    v-model="form.keterangan"
                    placeholder="Tambahan keterangan jika diperlukan..."
                    rows="3"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none text-sm font-semibold text-gray-800 resize-none shadow-sm"
                  ></textarea>
                </div>

                <!-- Jam Keluar -->
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jam Keluar</label>
                  <input
                    v-model="form.jam_keluar"
                    type="time"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none font-black text-gray-800 shadow-sm"
                  />
                </div>

                <!-- Submit -->
                <button
                  @click="submitIzin"
                  :disabled="isSubmitting || !selectedSiswa || !selectedSiswa.is_present || !form.alasan"
                  class="w-full py-4 rounded-2xl text-white font-black text-base shadow-lg transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed shadow-orange-200"
                  :class="isSubmitting ? 'bg-gray-400' : 'bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600'"
                >
                  <span v-if="isSubmitting">Menyimpan...</span>
                  <div v-else class="flex items-center justify-center gap-2">
                    <Icon name="lucide:check-circle" class="w-5 h-5" />
                    <span>Catat Izin Keluar</span>
                  </div>
                </button>
              </div>
            </div>

            <!-- Daftar Izin Keluar Hari Ini -->
            <div class="lg:col-span-7 bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
              <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h2 class="text-base font-black text-gray-800 flex items-center gap-2">
                  <Icon name="lucide:clipboard-list" class="w-5 h-5 text-orange-500" />
                  Izin Keluar Hari Ini
                </h2>
                <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-black rounded-full">{{ daftarIzin.length }} siswa</span>
              </div>

              <div v-if="isLoadingDaftar" class="p-8 text-center text-gray-500 font-bold">Memuat data...</div>
              <div v-else-if="daftarIzin.length === 0" class="p-12 text-center text-gray-400">
                <Icon name="lucide:file-question" class="w-16 h-16 mx-auto mb-3 opacity-30 text-gray-500" />
                <p class="font-bold text-gray-500">Belum ada siswa yang izin keluar hari ini</p>
                <p class="text-xs text-gray-400 mt-1">Gunakan form di sebelah kiri untuk mencatat izin siswa</p>
              </div>

              <div v-else class="divide-y divide-gray-100 max-h-[600px] overflow-y-auto">
                <div v-for="izin in daftarIzin" :key="izin.id" class="p-5 hover:bg-gray-50 transition-colors">
                  <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                      <p class="font-black text-gray-800 text-base">{{ izin.nama }}</p>
                      <p class="text-xs text-gray-500 font-bold mt-0.5">{{ izin.kelas }} — NIS: {{ izin.nis }}</p>
                      <div class="flex flex-wrap gap-2 mt-3">
                        <span class="text-[10px] bg-orange-100 text-orange-700 px-2.5 py-1 rounded-full font-black uppercase tracking-wider">{{ izin.alasan }}</span>
                        <span class="text-[10px] bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full font-bold">Keluar: {{ izin.jam_keluar }}</span>
                        <span v-if="izin.jam_kembali" class="text-[10px] bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-black">Kembali: {{ izin.jam_kembali }}</span>
                      </div>
                      <p v-if="izin.keterangan" class="text-xs text-gray-500 italic mt-2 bg-gray-50 p-2.5 rounded-lg border border-gray-100">{{ izin.keterangan }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                      <span :class="['px-2.5 py-1 rounded-full text-[10px] font-black flex items-center gap-1 uppercase tracking-wider', izin.status_kembali === 'Sudah Kembali' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700']">
                        <Icon :name="izin.status_kembali === 'Sudah Kembali' ? 'lucide:check-circle' : 'lucide:timer'" class="w-3.5 h-3.5" />
                        {{ izin.status_kembali === 'Sudah Kembali' ? 'Kembali' : 'Belum Kembali' }}
                      </span>
                      <button
                        v-if="izin.status_kembali !== 'Sudah Kembali'"
                        @click="tandaiKembali(izin.id)"
                        class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-xl font-black shadow-sm transition-all active:scale-95"
                      >
                        Tandai Kembali
                      </button>
                    </div>
                  </div>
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
import { ref, onMounted } from 'vue'

const mobileMenuOpen = ref(false)
const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}
const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login')
  }
}

const todayLabel = new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
const cariQuery = ref('')
const hasilCari = ref([])
const selectedSiswa = ref(null)
const daftarIzin = ref([])
const isLoadingDaftar = ref(false)
const isSubmitting = ref(false)
let searchTimeout = null

const presetAlasan = ['Sakit di Sekolah', 'Urusan Keluarga', 'Kegiatan Sekolah', 'Pulang Cepat', 'Lainnya']

const form = ref({
  alasan: '',
  keterangan: '',
  jam_keluar: new Date().toTimeString().slice(0, 5),
})

const apiBase = useRuntimeConfig().public.apiBase

const cariSiswa = () => {
  clearTimeout(searchTimeout)
  if (cariQuery.value.length < 2) { hasilCari.value = []; return }
  searchTimeout = setTimeout(async () => {
    try {
      const res = await fetch(`${apiBase}/izin-keluar/cari-siswa?q=${encodeURIComponent(cariQuery.value)}`)
      const data = await res.json()
      if (data.success && data.data.length > 0) {
        hasilCari.value = data.data
      } else {
        hasilCari.value = []
      }
    } catch {
       hasilCari.value = []
    }
  }, 300)
}

const pilihSiswa = (siswa) => {
  selectedSiswa.value = siswa
  cariQuery.value = siswa.nama
  hasilCari.value = []
}

const handleEnter = () => {
  if (hasilCari.value.length > 0) {
    pilihSiswa(hasilCari.value[0])
  }
}

const resetSelection = () => {
  selectedSiswa.value = null
  cariQuery.value = ''
  hasilCari.value = []
}

const fetchDaftar = async () => {
  isLoadingDaftar.value = true
  try {
    const offset = new Date().getTimezoneOffset() * 60000
    const tanggal = new Date(Date.now() - offset).toISOString().split('T')[0]
    const res = await fetch(`${apiBase}/izin-keluar?tanggal=${tanggal}`)
    const data = await res.json()
    daftarIzin.value = data.data || []
  } catch {} finally {
    isLoadingDaftar.value = false
  }
}

const submitIzin = async () => {
  if (!selectedSiswa.value || !form.value.alasan) return
  isSubmitting.value = true
  try {
    const res = await fetch(`${apiBase}/izin-keluar`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nis: selectedSiswa.value.nis,
        alasan: form.value.alasan,
        keterangan: form.value.keterangan,
        jam_keluar: form.value.jam_keluar,
        dicatat_oleh: 'Guru Piket',
      })
    })
    const data = await res.json()
    if (data.success) {
      selectedSiswa.value = null
      cariQuery.value = ''
      form.value = { alasan: '', keterangan: '', jam_keluar: new Date().toTimeString().slice(0, 5) }
      await fetchDaftar()
      alert('Izin keluar berhasil dicatat!')
    } else {
      alert(data.message || 'Gagal menyimpan data')
    }
  } catch { alert('Gagal menyimpan data') } finally {
    isSubmitting.value = false
  }
}

const tandaiKembali = async (id) => {
  const jamKembali = new Date().toTimeString().slice(0, 5)
  try {
    await fetch(`${apiBase}/izin-keluar/${id}/kembali`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ jam_kembali: jamKembali })
    })
    await fetchDaftar()
  } catch { alert('Gagal update status') }
}

onMounted(() => fetchDaftar())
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
