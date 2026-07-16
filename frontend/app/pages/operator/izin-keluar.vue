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

      <!-- Navigation -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Kelas</span>
        </NuxtLink>

        <NuxtLink to="/operator/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:qr-code" class="w-6 h-6 flex-shrink-0" />
          <span>Generate QR Code</span>
        </NuxtLink>

        <NuxtLink to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:users" class="w-6 h-6 flex-shrink-0" />
          <span>Data Siswa</span>
        </NuxtLink>

        <NuxtLink to="/operator/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink to="/operator/data-guru"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:graduation-cap" class="w-6 h-6 flex-shrink-0" />
          <span>Data Guru</span>
        </NuxtLink>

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

      <!-- Content -->
      <div class="flex-1 p-4 lg:p-6 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Form Input Izin Keluar -->
            <div class="lg:col-span-5 bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
              <div class="p-5 bg-gradient-to-r from-orange-500 to-red-500">
                <h2 class="text-lg font-black text-white flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                  Catat Siswa Izin Keluar
                </h2>
                <p class="text-orange-100 text-xs mt-1">Isi data siswa yang izin keluar sekolah</p>
              </div>

              <div class="p-5 space-y-4">
                <!-- Cari Siswa -->
                <div class="relative">
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cari Nama / NIS Siswa</label>
                  <input
                    v-model="cariQuery"
                    @input="cariSiswa"
                    type="text"
                    placeholder="Ketik nama atau NIS siswa..."
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none font-semibold text-gray-800"
                  />
                  <!-- Autocomplete -->
                  <div v-if="hasilCari.length > 0" class="absolute z-50 w-full mt-1 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden">
                    <button
                      v-for="s in hasilCari"
                      :key="s.nis"
                      @click="pilihSiswa(s)"
                      class="w-full text-left px-4 py-3 hover:bg-orange-50 transition-all border-b last:border-b-0 flex items-center justify-between"
                    >
                      <div>
                        <span class="font-bold text-gray-800">{{ s.nama }}</span>
                        <span class="text-xs text-gray-500 ml-2">{{ s.kelas }} — NIS: {{ s.nis }}</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span v-if="s.is_present" class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                          <Icon name="lucide:check-circle" class="w-3 h-3" /> Hadir
                        </span>
                        <span v-else class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                          <Icon name="lucide:x-circle" class="w-3 h-3" /> Tidak Hadir
                        </span>
                      </div>
                    </button>
                  </div>
                </div>

                <!-- Siswa Terpilih -->
                <div v-if="selectedSiswa" :class="['p-4 rounded-xl border-2 flex items-center justify-between', selectedSiswa.is_present ? 'bg-blue-50 border-blue-200' : 'bg-red-50 border-red-200']">
                  <div>
                    <p class="font-black text-blue-900">{{ selectedSiswa.nama }}</p>
                    <p class="text-xs text-blue-600 font-semibold">{{ selectedSiswa.kelas }} — NIS: {{ selectedSiswa.nis }}</p>
                    <span v-if="!selectedSiswa.is_present" class="text-xs text-red-600 font-black mt-2 flex items-center gap-1">
                      <Icon name="lucide:alert-triangle" class="w-4 h-4" />
                      Siswa ini tidak hadir di sekolah hari ini.
                    </span>
                  </div>
                  <button @click="selectedSiswa = null; cariQuery = ''" class="text-red-500 hover:text-red-700 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                  </button>
                </div>

                <!-- Pilih Alasan (Preset) -->
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Alasan Keluar</label>
                  <div class="grid grid-cols-2 gap-2 mb-3">
                    <button
                      v-for="al in presetAlasan"
                      :key="al"
                      @click="form.alasan = al"
                      :class="['px-3 py-2.5 rounded-xl text-sm font-bold border-2 transition-all', form.alasan === al ? 'bg-orange-500 text-white border-orange-500' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-orange-300']"
                    >
                      {{ al }}
                    </button>
                  </div>
                  <input
                    v-model="form.alasan"
                    type="text"
                    placeholder="Atau ketik alasan lainnya..."
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none text-sm font-semibold text-gray-800"
                  />
                </div>

                <!-- Keterangan -->
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Keterangan (opsional)</label>
                  <textarea
                    v-model="form.keterangan"
                    placeholder="Tambahan keterangan jika diperlukan..."
                    rows="2"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none text-sm text-gray-800 resize-none"
                  ></textarea>
                </div>

                <!-- Jam Keluar -->
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jam Keluar</label>
                  <input
                    v-model="form.jam_keluar"
                    type="time"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-400 focus:outline-none font-bold text-gray-800"
                  />
                </div>

                <!-- Submit -->
                <button
                  @click="submitIzin"
                  :disabled="isSubmitting || !selectedSiswa || !selectedSiswa.is_present || !form.alasan"
                  class="w-full py-4 rounded-2xl text-white font-black text-base shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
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
              <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                  <Icon name="lucide:clipboard-list" class="w-5 h-5 text-orange-500" />
                  Izin Keluar Hari Ini
                </h2>
                <span class="px-3 py-1 bg-orange-100 text-orange-800 text-xs font-bold rounded-full">{{ daftarIzin.length }} siswa</span>
              </div>

              <div v-if="isLoadingDaftar" class="p-8 text-center text-gray-500 font-bold">Memuat data...</div>
              <div v-else-if="daftarIzin.length === 0" class="p-8 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="font-semibold">Belum ada siswa yang izin keluar hari ini</p>
              </div>

              <div v-else class="divide-y divide-gray-100">
                <div v-for="izin in daftarIzin" :key="izin.id" class="p-4">
                  <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                      <p class="font-black text-gray-800">{{ izin.nama }}</p>
                      <p class="text-xs text-gray-500 font-semibold">{{ izin.kelas }} — NIS: {{ izin.nis }}</p>
                      <div class="flex flex-wrap gap-2 mt-2">
                        <span class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-bold">{{ izin.alasan }}</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Keluar: {{ izin.jam_keluar }}</span>
                        <span v-if="izin.jam_kembali" class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">Kembali: {{ izin.jam_kembali }}</span>
                      </div>
                      <p v-if="izin.keterangan" class="text-xs text-gray-500 italic mt-1">{{ izin.keterangan }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                      <span :class="['px-2.5 py-1 rounded-full text-xs font-black flex items-center gap-1', izin.status_kembali === 'Sudah Kembali' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700']">
                        <Icon :name="izin.status_kembali === 'Sudah Kembali' ? 'lucide:check-circle' : 'lucide:timer'" class="w-3.5 h-3.5" />
                        {{ izin.status_kembali === 'Sudah Kembali' ? 'Kembali' : 'Belum Kembali' }}
                      </span>
                      <button
                        v-if="izin.status_kembali !== 'Sudah Kembali'"
                        @click="tandaiKembali(izin.id)"
                        class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg font-bold transition-all"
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
      hasilCari.value = data.data || []
    } catch {}
  }, 300)
}

const pilihSiswa = (siswa) => {
  selectedSiswa.value = siswa
  cariQuery.value = siswa.nama
  hasilCari.value = []
}

const fetchDaftar = async () => {
  isLoadingDaftar.value = true
  try {
    const tanggal = new Date().toISOString().split('T')[0]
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
