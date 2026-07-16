<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <aside
      class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg" />
          <h1 class="text-white text-2xl font-black text-center leading-tight">E-Presensi</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK Negeri 71 Jakarta</p>
        </div>
      </div>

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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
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
      </nav>

      <div class="px-5 pb-7">
        <button @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg">
          <Icon name="lucide:log-out" class="w-6 h-6" />
          Logout
        </button>
      </div>
    </aside>

    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Generate QR Code</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Operator</p>
            <p class="text-xs text-gray-500">Admin Sekolah</p>
          </div>
          <div
            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/operator.png" alt="Operator" class="w-full h-full object-cover" />
          </div>
        </div>
      </nav>

      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden">
      </div>

      <aside
        :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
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
                <path
                  d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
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
                <path
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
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
                <path d="M12 2l3.09 6.26L22 9.27l-5 15.56-7.91-4.71L2 22.27l5-15.56L2 9.27l6.91-1.01L12 2z" />
                <path d="M22 12h-4c0-4.41-3.59-8-8-8s-8 3.59-8 8h4c0-3.31 2.69-6 6-6s6 2.69 6 6h4z" />
              </svg>
              <span>Data Guru</span>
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

      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <div class="mb-6 lg:mb-8">
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Generate QR Code</h1>
            <p class="text-sm lg:text-base text-gray-600">Buat sesi dan QR Code absensi siswa dengan data yang valid</p>
          </div>

          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-8 mb-6">
            <div class="grid md:grid-cols-2 gap-6 lg:gap-8">
              <div>
                <h3 class="text-lg lg:text-xl font-bold text-gray-800 mb-4 lg:mb-6">Detail QR</h3>

                <div class="mb-4 lg:mb-5 bg-blue-50 p-4 rounded-xl border border-blue-200">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Link Absensi Otomatis
                  </label>
                  <p class="text-xs text-gray-600 mb-2">
                    Link akan dibuat otomatis ke {{ BASE_SCAN_URL || 'Loading...' }} dengan menyertakan kode sesi unik.
                  </p>
                  <p v-if="qrText" class="text-xs text-blue-700 font-mono mt-2 break-all">
                    Payload QR: {{ qrText }}
                  </p>
                </div>

                <div class="mb-4 lg:mb-5">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tipe Sesi Absensi
                  </label>
                  <div class="grid grid-cols-2 gap-3">
                    <button 
                      type="button"
                      @click="tipeSesi = 'Masuk'" 
                      :class="['py-3 px-4 rounded-xl font-bold text-sm transition-all border-2 flex items-center justify-center gap-2', 
                        tipeSesi === 'Masuk' 
                          ? 'bg-blue-50 border-[#0A1175] text-[#0A1175] shadow-sm' 
                          : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50']"
                    >
                      <Icon name="lucide:log-in" class="w-5 h-5" />
                      Jam Masuk
                    </button>
                    <button 
                      type="button"
                      @click="tipeSesi = 'Keluar'" 
                      :class="['py-3 px-4 rounded-xl font-bold text-sm transition-all border-2 flex items-center justify-center gap-2', 
                        tipeSesi === 'Keluar' 
                          ? 'bg-blue-50 border-[#0A1175] text-[#0A1175] shadow-sm' 
                          : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50']"
                    >
                      <Icon name="lucide:log-out" class="w-5 h-5" />
                      Jam Keluar
                    </button>
                  </div>
                </div>

                <div class="mb-4 lg:mb-5">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Waktu Mulai Sesi (Hari Ini)
                  </label>
                  <input v-model="startTime" type="time"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base" />
                </div>

                <div class="mb-4 lg:mb-5">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Durasi Berlaku QR Code (Dihitung dari Waktu Mulai)
                  </label>
                  <div class="grid grid-cols-2 gap-3">
                    <div>
                      <label class="text-xs text-gray-600 mb-1 block">Jam</label>
                      <input v-model="expiryHours" type="number" min="0" max="23" placeholder="0"
                        class="w-full px-3 lg:px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base" />
                    </div>
                    <div>
                      <label class="text-xs text-gray-600 mb-1 block">Menit</label>
                      <input v-model="expiryMinutes" type="number" min="0" max="59" placeholder="30"
                        class="w-full px-3 lg:px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base" />
                    </div>
                  </div>
                  <p class="text-xs text-gray-500 mt-2">QR Code akan kadaluarsa pada waktu {{ expiryTimeDisplay }}</p>
                </div>

                <div class="mb-5 lg:mb-6">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Ukuran QR Code
                  </label>
                  <select v-model="qrSize"
                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base">
                    <option value="200">Kecil (200x200)</option>
                    <option value="300">Sedang (300x300)</option>
                    <option value="400">Besar (400x400)</option>
                  </select>
                </div>

                <button @click="generateQR" :disabled="!isFormValid"
                  class="w-full bg-[#0A1175] hover:bg-[#152490] disabled:bg-gray-300 text-white font-bold py-4 rounded-xl shadow-md transition-all disabled:cursor-not-allowed text-sm lg:text-base">
                  <span class="flex items-center justify-center gap-2">
                    <Icon name="lucide:qr-code" class="w-6 h-6" />
                    Generate QR Code
                  </span>
                </button>
              </div>

              <div>
                <h3 class="text-lg lg:text-xl font-bold text-gray-800 mb-4 lg:mb-6">Preview QR Code</h3>

                <div
                  class="bg-gray-50 rounded-2xl p-4 lg:p-6 flex flex-col items-center justify-center min-h-[300px] lg:min-h-[420px]">
                  <div v-if="qrCodeUrl" class="text-center w-full">
                    <img :src="qrCodeUrl" :alt="sessionCode"
                      class="mx-auto mb-4 rounded-xl shadow-lg max-w-full h-auto" />
                    <p class="text-xs lg:text-sm text-gray-600 mb-2 break-all px-2 lg:px-4 font-bold">Kode Sesi: {{
                      sessionCode }}</p>

                    <div v-if="expiryTimeDisplay"
                      class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4 mx-2 lg:mx-0">
                      <p class="text-xs text-yellow-800">
                        <span class="font-semibold">Sesi Berlaku hingga:</span><br />
                        {{ expiryTimeDisplay }}
                      </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 justify-center w-full">
                      <button @click="downloadQR"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md text-sm lg:text-base flex-1">
                        <span class="flex items-center justify-center gap-2">
                          <Icon name="lucide:download" class="w-5 h-5" />
                          Download QR
                        </span>
                      </button>
                      <button @click="shareToWhatsApp"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md text-sm lg:text-base flex-1">
                        <span class="flex items-center justify-center gap-2">
                          <Icon name="lucide:message-square" class="w-5 h-5" />
                          Kirim ke WA
                        </span>
                      </button>
                    </div>
                  </div>

                  <div v-else class="text-center">
                    <svg class="w-16 lg:w-24 h-16 lg:h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                      stroke-width="1" viewBox="0 0 24 24">
                      <rect x="3" y="3" width="7" height="7" />
                      <rect x="14" y="3" width="7" height="7" />
                      <rect x="14" y="14" width="7" height="7" />
                      <rect x="3" y="14" width="7" height="7" />
                    </svg>
                    <p class="text-sm lg:text-base text-gray-400">QR Code akan muncul di sini</p>
                    <p class="text-xs text-gray-400 mt-1">Isi form di samping untuk memulai.</p>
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
import { ref, computed, onMounted } from 'vue'

const qrText = ref('')
const qrSize = ref('300')
const qrCodeUrl = ref('')
const expiryHours = ref(0)
const expiryMinutes = ref(30)
const mobileMenuOpen = ref(false)
// Waktu mulai default jam saat ini
const startTime = ref(new Date().toTimeString().slice(0, 5))
const sessionCode = ref(null)
const BASE_SCAN_URL = ref('') // URL dasar untuk halaman scan siswa
const tipeSesi = ref('Masuk')


const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

onMounted(() => {
  // Mengambil URL dasar domain dan path scan siswa. Ganti '/siswa' jika path berbeda
  BASE_SCAN_URL.value = window.location.origin + '/siswa'
})

// Komputasi: Cek apakah form sudah valid (Nama Sesi & Waktu Mulai wajib diisi)
const isFormValid = computed(() => {
  return startTime.value
})

// Helper untuk format tanggal lokal YYYY-MM-DD HH:MM:SS
const toLocalISOString = (date) => {
  const pad = (num) => String(num).padStart(2, '0')
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`
}

// Komputasi: Hitung waktu kadaluarsa (end_time)
const expiryTimestamp = computed(() => {
  if (!startTime.value) return null

  const [h, m] = startTime.value.split(':').map(Number)
  const now = new Date()

  // Set tanggal hari ini, tapi jam dan menit dari input startTime
  now.setHours(h, m, 0, 0)

  const totalMinutes = (parseInt(expiryHours.value) || 0) * 60 + (parseInt(expiryMinutes.value) || 0)
  now.setMinutes(now.getMinutes() + totalMinutes)

  return toLocalISOString(now)
})

// Komputasi: Tampilan waktu kadaluarsa (untuk frontend)
const expiryTimeDisplay = computed(() => {
  if (!expiryTimestamp.value) return 'Belum diatur'

  const dateString = expiryTimestamp.value.replace(' ', 'T')
  const date = new Date(dateString)

  return date.toLocaleString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  })
})


const generateQR = async () => { // Tambahkan 'async' di sini
  if (!isFormValid.value) return

  // 1. GENERATE SESSION CODE UNIK
  const uniqueCode = 'ABS-' + Date.now().toString().slice(-6) + Math.random().toString(36).substring(2, 5).toUpperCase()
  sessionCode.value = uniqueCode

  // 2. BUAT QR TEXT OTOMATIS (Payload QR)
  const finalQrText = `${BASE_SCAN_URL.value}?code=${uniqueCode}`
  qrText.value = finalQrText

  // 3. DATA YANG AKAN DIKIRIM KE BACKEND (POST Request)
  const expiryTimestampValue = expiryTimestamp.value
  
  const now = new Date()
  const [h, m] = startTime.value.split(':').map(Number)
  const startDate = new Date()
  startDate.setHours(h, m, 0, 0)
  const start_time = toLocalISOString(startDate)

  // Payload Akhir untuk Backend (AttendanceSession Model)
  const finalPayload = {
    code: uniqueCode, // session_code
    start_time: start_time,
    end_time: expiryTimestampValue,
    url: finalQrText, // qr_text lengkap
    size: qrSize.value, // Kirim size juga, walau hanya optional di DB
    tipe_sesi: tipeSesi.value,
    created_by: getUserId(),
  }

  try {
    console.log('--- Data Dikirim ke Backend ---', finalPayload)

    // Panggil API endpoint POST /api/generate-session
    const response = await $fetch('/api/generate-session', {
      method: 'POST',
      body: finalPayload,
      timeout: 15000,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })

    // 4. Update UI dengan Data Respons dari Backend
    // Gunakan data dari respons untuk memastikan waktu dan URL benar
    qrCodeUrl.value = response.data.qr_url

  } catch (error) {
    console.error('❌ Error Generate QR Session:', error)
    // Tangani error, tampilkan pesan error kepada operator
    const msg = error.data?.message || 'Gagal membuat sesi. Cek server dan koneksi.'
    alert(`Gagal Generate: ${msg}`)
    // Reset state jika gagal
    qrCodeUrl.value = ''
    sessionCode.value = null
  }
}

const downloadQR = () => {
  if (qrCodeUrl.value && sessionCode.value) {
    const link = document.createElement('a')
    link.href = qrCodeUrl.value
    link.download = `qrcode-absensi-${sessionCode.value}.png`
    link.click()
  } else {
    alert('Harap Generate QR Code terlebih dahulu.')
  }
}

const shareToWhatsApp = () => {
  if (!qrText.value) {
    alert('Harap Generate QR Code terlebih dahulu.')
    return
  }
  const currentHost = window.location.host
  const publicUrl = qrText.value.replace('localhost:3000', currentHost).replace('0.0.0.0:3000', currentHost)
  const sessionWord = tipeSesi.value === 'Keluar' ? 'pulang (keluar)' : 'masuk'
  const message = `*E-Presensi SMK Negeri 71 Jakarta*\n\nHalo anak-anak, silakan melakukan presensi ${sessionWord} untuk sesi hari ini melalui link berikut:\n🔗 ${publicUrl}\n\n_Pastikan GPS Anda aktif dan berada di area sekolah saat mengisi._`
  const whatsappUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(message)}`
  window.open(whatsappUrl, '_blank')
}

const getUserId = () => {
  const user = JSON.parse(localStorage.getItem('user') || '{}')
  return user.id || 1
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
/* Menu Active Effect - Desktop Only */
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