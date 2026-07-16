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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:log-out" class="w-6 h-6 flex-shrink-0 rotate-180" />
          <span>Izin Keluar</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/mode-telat"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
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
            <h1 class="text-lg font-bold text-gray-800 flex items-center gap-2">
              <Icon name="lucide:zap" class="text-yellow-500 w-5 h-5" />
              Mode Keterlambatan
            </h1>
            <p class="text-xs text-gray-500 font-medium">Input cepat siswa terlambat</p>
          </div>
        </div>
        <div class="flex items-center gap-3 ml-auto">
          <div class="bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-black">
            {{ counterTelat }} dicatat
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
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-3xl mx-auto space-y-6">

          <!-- Input Cepat -->
          <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-6 lg:p-8 bg-yellow-500">
              <h2 class="text-2xl font-black text-white flex items-center gap-2">
                <Icon name="lucide:octagon-alert" class="w-8 h-8" />
                Catat Siswa Terlambat
              </h2>
              <p class="text-yellow-100 text-base mt-2">Form otomatis reset setelah input. Status langsung = Telat</p>
            </div>

            <div class="p-6 lg:p-8 space-y-6">
              <!-- Search NIS/Nama -->
              <div class="relative">
                <label class="block text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Cari Siswa (Nama / NIS)</label>
                <div class="relative group">
                  <input
                    ref="inputRef"
                    v-model="cariQuery"
                    @input="cariSiswa"
                    @keydown.enter.prevent="handleEnter"
                    type="text"
                    placeholder="Ketik nama atau NIS siswa..."
                    class="w-full px-5 py-5 pl-14 rounded-2xl border-2 border-yellow-300 focus:border-yellow-500 focus:outline-none font-bold text-gray-800 text-xl bg-yellow-50 transition-all shadow-sm focus:shadow-md"
                    autofocus
                  />
                  <Icon name="lucide:search" class="w-7 h-7 absolute left-5 top-1/2 -translate-y-1/2 text-yellow-500" />
                </div>
                
                <!-- Dropdown Hasil Cari -->
                <div v-if="hasilCari.length > 0" class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden ring-4 ring-yellow-400/20 max-h-60 overflow-y-auto">
                  <div class="p-2 bg-yellow-50 border-b border-yellow-100 flex justify-between items-center">
                    <span class="text-[10px] font-black text-yellow-700 uppercase tracking-widest">Hasil Pencarian</span>
                    <span class="text-[10px] text-yellow-600 font-bold">Tekan Enter untuk pilih pertama</span>
                  </div>
                  <button
                    v-for="(s, index) in hasilCari"
                    :key="s.nis"
                    @click="pilihSiswa(s)"
                    class="w-full text-left px-5 py-4 hover:bg-yellow-100 transition-all border-b border-gray-50 last:border-b-0 flex items-center justify-between group"
                  >
                    <div class="flex-1">
                      <span class="font-black text-gray-800 block text-lg group-hover:text-orange-600 transition-colors">{{ s.nama }}</span>
                      <span class="text-sm text-gray-500 font-bold uppercase tracking-tight">{{ s.kelas }} — NIS: {{ s.nis }}</span>
                    </div>
                    <Icon name="lucide:check" class="w-6 h-6 text-yellow-500 opacity-0 group-hover:opacity-100 transition-all -translate-x-2 group-hover:translate-x-0" />
                  </button>
                </div>
              </div>

              <!-- Info Siswa Terpilih (UX Lebih Jelas) -->
              <transition name="fade">
                <div v-if="selectedSiswa" class="p-6 bg-blue-50 rounded-3xl border-4 border-blue-200 shadow-sm flex items-center justify-between relative overflow-hidden group">
                  <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-700">
                     <Icon name="lucide:user" class="w-40 h-40 text-blue-900" />
                  </div>
                  <div class="relative z-10">
                    <span class="text-xs font-black text-blue-600 uppercase tracking-widest block mb-2">Siswa Terpilih</span>
                    <p class="font-black text-blue-900 text-2xl leading-tight">{{ selectedSiswa.nama }}</p>
                    <p class="text-base text-blue-700 font-bold mt-1">{{ selectedSiswa.kelas }} — NIS: {{ selectedSiswa.nis }}</p>
                  </div>
                  <button @click="resetForm" class="bg-white/80 hover:bg-white text-red-500 p-3 rounded-2xl shadow-sm transition-all relative z-10 border border-red-100 group">
                    <Icon name="lucide:x" class="w-8 h-8 group-hover:rotate-90 transition-transform duration-300" />
                  </button>
                </div>
              </transition>

              <!-- Alasan Preset (1 klik) -->
              <div>
                <label class="block text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Alasan Terlambat (Pilih 1)</label>
                <div class="grid grid-cols-2 gap-3">
                  <button
                    v-for="al in presetAlasan"
                    :key="al.label"
                    @click="selectedAlasan = al.label"
                    :class="['px-4 py-5 rounded-2xl text-base font-black border-2 transition-all flex items-center gap-4 shadow-sm active:scale-95', selectedAlasan === al.label ? 'bg-yellow-400 text-yellow-900 border-yellow-400 shadow-yellow-200' : 'bg-gray-50 text-gray-700 border-gray-100 hover:border-yellow-300 hover:bg-white']"
                  >
                    <Icon :name="al.icon" class="text-3xl text-yellow-600" />
                    <span class="leading-tight">{{ al.label }}</span>
                  </button>
                </div>
              </div>

              <!-- Input kustom jika "Lainnya" -->
              <div v-if="selectedAlasan === 'Lainnya'">
                <input
                  v-model="alasanKustom"
                  type="text"
                  placeholder="Tulis alasan terlambat..."
                  class="w-full px-5 py-5 rounded-2xl border-2 border-yellow-200 focus:border-yellow-400 focus:outline-none font-bold text-gray-800 shadow-sm text-lg"
                />
              </div>

              <!-- Tombol CATAT (Besar, mudah dipencet) -->
              <button
                @click="submitTelat"
                :disabled="isSubmitting || !selectedSiswa || !selectedAlasan"
                class="w-full py-6 rounded-2xl text-white font-black text-2xl shadow-lg transition-all disabled:opacity-40 disabled:grayscale disabled:cursor-not-allowed active:scale-[0.98] ring-offset-2 focus:ring-4 focus:ring-orange-300"
                :class="isSubmitting ? 'bg-gray-400' : 'bg-yellow-500 hover:bg-yellow-600'"
              >
                <div class="flex items-center justify-center gap-3">
                  <Icon v-if="isSubmitting" name="lucide:loader-2" class="animate-spin h-8 w-8 text-white" />
                  <div v-else class="flex items-center gap-3">
                    <Icon name="lucide:zap" class="w-8 h-8" />
                    <span>CATAT TERLAMBAT</span>
                  </div>
                </div>
              </button>
            </div>
          </div>

          <!-- Daftar Telat Hari Ini -->
          <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
              <h3 class="font-bold text-gray-800 text-lg">Dicatat Terlambat Hari Ini</h3>
              <span class="px-4 py-1.5 bg-yellow-100 text-yellow-800 text-sm font-bold rounded-full">{{ daftarTelat.length }} siswa</span>
            </div>
            <div v-if="daftarTelat.length === 0" class="p-8 text-center text-gray-400 text-base font-semibold">
              Belum ada siswa yang dicatat terlambat
            </div>
            <div v-else class="divide-y divide-gray-100 max-h-72 overflow-y-auto">
              <div v-for="(t, i) in daftarTelat" :key="i" class="px-6 py-4 flex items-center justify-between">
                <div>
                  <p class="font-bold text-gray-800 text-sm">{{ t.nama }}</p>
                  <p class="text-xs text-gray-500">{{ t.kelas }} · {{ t.alasan }}</p>
                </div>
                <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-bold">{{ t.waktu }}</span>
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

const inputRef = ref(null)
const cariQuery = ref('')
const hasilCari = ref([])
const selectedSiswa = ref(null)
const selectedAlasan = ref('')
const alasanKustom = ref('')
const isSubmitting = ref(false)
const counterTelat = ref(0)
const daftarTelat = ref([])
let searchTimeout = null

const presetAlasan = [
  { label: 'Macet', icon: 'lucide:car' },
  { label: 'Bangun Kesiangan', icon: 'lucide:bed' },
  { label: 'Hujan', icon: 'lucide:cloud-rain' },
  { label: 'Antar Keluarga', icon: 'lucide:users' },
  { label: 'Kendaraan Rusak', icon: 'lucide:wrench' },
  { label: 'Lainnya', icon: 'lucide:file-text' },
]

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
  }, 250)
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

const resetForm = () => {
  selectedSiswa.value = null
  selectedAlasan.value = ''
  alasanKustom.value = ''
  cariQuery.value = ''
  setTimeout(() => inputRef.value?.focus(), 100)
}

const fetchDaftar = async () => {
  try {
    const offset = new Date().getTimezoneOffset() * 60000
    const tanggal = new Date(Date.now() - offset).toISOString().split('T')[0]
    const res = await fetch(`${apiBase}/siswa/telat?tanggal=${tanggal}`)
    const data = await res.json()
    if (data.success) {
      daftarTelat.value = data.data || []
      counterTelat.value = daftarTelat.value.length
    }
  } catch (e) {
    console.error(e)
  }
}

const submitTelat = async () => {
  if (!selectedSiswa.value || !selectedAlasan.value) return
  const alasan = selectedAlasan.value === 'Lainnya' ? (alasanKustom.value || 'Lainnya') : selectedAlasan.value

  isSubmitting.value = true
  try {
    const res = await fetch(apiBase + '/siswa/presensi', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nis: selectedSiswa.value.nis,
        status: 'Telat',
        keterangan: alasan,
        mode_telat: true,
      })
    })
    const result = await res.json()
    if (result.success) {
      await fetchDaftar()
      resetForm()
      alert('Keterlambatan berhasil dicatat!')
    } else {
      alert('Gagal: ' + (result.message || 'Terjadi kesalahan'))
    }
  } catch (e) {
    alert('Gagal menyimpan data ke server.')
  } finally {
    isSubmitting.value = false
  }
}

onMounted(() => {
  inputRef.value?.focus()
  fetchDaftar()
})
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
