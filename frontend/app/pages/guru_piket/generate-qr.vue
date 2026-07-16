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
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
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

    <!-- Main Content (DENGAN MARGIN LEFT) -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Generate QR Code</h1>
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
          <div class="mb-6 lg:mb-8">
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Generate QR Code</h1>
            <p class="text-sm lg:text-base text-gray-600">Buat QR Code untuk absensi siswa dengan mudah</p>
          </div>

          <div class="bg-amber-50 rounded-2xl p-4 lg:p-6 border border-amber-200 mb-6">
            <div class="flex gap-3">
              <Icon name="lucide:info" class="w-6 h-6 text-amber-600 flex-shrink-0 mt-0.5" />
              <div>
                <h4 class="font-bold text-amber-900 mb-1 text-sm lg:text-base">Penting:</h4>
                <p class="text-xs lg:text-sm text-amber-800">
                  Guru Piket hanya perlu membuat <strong>satu QR Code</strong> per hari. 
                  Siswa yang melakukan scan setelah pukul <strong>06:30</strong> akan otomatis dicatat sebagai <strong>Terlambat</strong> oleh sistem.
                </p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-8 mb-6">
            <div class="grid md:grid-cols-2 gap-6 lg:gap-8">
              <div>
                <h3 class="text-lg lg:text-xl font-bold text-gray-800 mb-4 lg:mb-6">Input Data</h3>
                <div class="mb-4 lg:mb-5">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">URL atau Teks untuk QR Code</label>
                  <input v-model="qrText" type="text" placeholder="Masukkan URL atau teks..." class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base"/>
                  <p class="text-xs text-gray-500 mt-2">Contoh: https://absensi.smkn71.sch.id/scan</p>
                </div>

                <div class="mb-4 lg:mb-5">
                  <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Sesi Absensi</label>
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
                  <label class="block text-sm font-semibold text-gray-700 mb-2">Masa Berlaku QR Code</label>
                  <div class="grid grid-cols-2 gap-3">
                    <div>
                      <label class="text-xs text-gray-600 mb-1 block">Jam</label>
                      <input v-model="expiryHours" type="number" min="0" max="23" placeholder="0" class="w-full px-3 lg:px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base"/>
                    </div>
                    <div>
                      <label class="text-xs text-gray-600 mb-1 block">Menit</label>
                      <input v-model="expiryMinutes" type="number" min="0" max="59" placeholder="30" class="w-full px-3 lg:px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm lg:text-base"/>
                    </div>
                  </div>
                  <p class="text-xs text-gray-500 mt-2">QR Code akan kadaluarsa dalam waktu yang ditentukan</p>
                </div>

                <!-- Status selection removed as per user request -->

                <button @click="generateQR" :disabled="isLoading || !qrText" class="w-full bg-[#0A1175] hover:bg-[#152490] disabled:bg-gray-400 text-white font-bold py-4 rounded-xl transition-all shadow-md disabled:cursor-not-allowed text-sm lg:text-base">
                  <span class="flex items-center justify-center gap-2">
                    <Icon v-if="!isLoading" name="lucide:qr-code" class="w-6 h-6" />
                    <Icon v-else name="lucide:loader-2" class="animate-spin w-6 h-6" />
                    {{ isLoading ? 'Generating...' : 'Generate QR Code' }}
                  </span>
                </button>
              </div>

              <div>
                <h3 class="text-lg lg:text-xl font-bold text-gray-800 mb-4 lg:mb-6">Preview QR Code</h3>
                <div class="bg-gray-50 rounded-2xl p-4 lg:p-6 flex flex-col items-center justify-center min-h-[300px] lg:min-h-[420px]">
                  <div v-if="qrCodeUrl" class="text-center w-full">
                    <img :src="qrCodeUrl" :alt="qrText" class="mx-auto mb-4 rounded-xl shadow-lg max-w-full h-auto"/>
                    <p class="text-xs lg:text-sm text-gray-600 mb-2 break-all px-2 lg:px-4">{{ qrText }}</p>
                    <div v-if="expiryTime" class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4 mx-2 lg:mx-0">
                      <p class="text-xs text-yellow-800"><span class="font-semibold">Berlaku hingga:</span><br/>{{ expiryTime }}</p>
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
                    <Icon name="lucide:qr-code" class="w-16 lg:w-24 h-16 lg:h-24 text-gray-200 mx-auto mb-4" />
                    <p class="text-sm lg:text-base text-gray-400 font-bold">QR Code akan muncul di sini</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-blue-50 rounded-2xl p-4 lg:p-6 border-2 border-blue-200">
            <div class="flex gap-3">
              <svg class="w-5 lg:w-6 h-5 lg:h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4M12 8h.01"/>
              </svg>
              <div>
                <h4 class="font-bold text-blue-900 mb-2 text-sm lg:text-base">Tips Penggunaan:</h4>
                <ul class="text-xs lg:text-sm text-blue-800 space-y-1">
                  <li>• Masukkan URL lengkap dengan https:// untuk link absensi</li>
                  <li>• Atur masa berlaku QR Code sesuai kebutuhan</li>
                  <li>• Download QR Code dan cetak untuk dipasang di gerbang/kelas</li>
                  <li>• Pastikan QR Code dapat di-scan dengan jelas</li>
                </ul>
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
const sessionStatus = ref('Normal')
const isLoading = ref(false)
const tipeSesi = ref('Masuk')


const allowedLat = ref(-6.180937282870086)
const allowedLng = ref(106.94665813473028) 
const allowedRadius = ref(100) // in meters

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const expiryTime = computed(() => {
  if (!qrCodeUrl.value) return ''
  const now = new Date()
  const totalMinutes = (parseInt(expiryHours.value) || 0) * 60 + (parseInt(expiryMinutes.value) || 0)
  now.setMinutes(now.getMinutes() + totalMinutes)
  return now.toLocaleString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
})

const generateQR = async () => {
  if (!qrText.value) return
  
  isLoading.value = true
  try {
    const uniqueCode = 'SES-' + Math.random().toString(36).substring(2, 8).toUpperCase()
    const fullUrl = `${qrText.value}?code=${uniqueCode}`
    
    // Helper untuk format tanggal lokal YYYY-MM-DD HH:MM:SS
    const toLocalISOString = (date) => {
      const pad = (num) => String(num).padStart(2, '0')
      return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`
    }

    // Calculate start and end time
    const start = new Date()
    const end = new Date()
    const totalMinutes = (parseInt(expiryHours.value) || 0) * 60 + (parseInt(expiryMinutes.value) || 0)
    end.setMinutes(end.getMinutes() + totalMinutes)

    const user = JSON.parse(localStorage.getItem('user') || '{}')
    
    const payload = {
      code: uniqueCode,
      url: fullUrl,
      start_time: toLocalISOString(start),
      end_time: toLocalISOString(end),
      created_by: user.id || 1,
      status_session: 'Normal',
      tipe_sesi: tipeSesi.value,
      size: qrSize.value
    }

    const response = await fetch('/api/generate-session', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      },
      body: JSON.stringify(payload)
    })

    const result = await response.json()

    if (result.success) {
      qrCodeUrl.value = result.data.qr_url
      // Update qrText display for user
      // qrText.value = fullUrl // Optional: show full URL
      alert('Sesi QR Code Berhasil Dibuat!')
    } else {
      alert('Gagal: ' + (result.message || 'Error tidak diketahui'))
    }
  } catch (error) {
    console.error(error)
    alert('Terjadi kesalahan saat menghubungi server.')
  } finally {
    isLoading.value = false
  }
}

const downloadQR = () => {
  if (qrCodeUrl.value) {
    const link = document.createElement('a')
    link.href = qrCodeUrl.value
    link.download = `qrcode-${Date.now()}.png`
    link.click()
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

const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login')
  }
}

onMounted(() => {
  qrText.value = window.location.origin + '/siswa'
  
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(({ coords }) => {
      const distance = haversine(coords.latitude, coords.longitude, allowedLat.value, allowedLng.value);
      if (distance > allowedRadius.value) {
        alert('Scan hanya dapat dilakukan di area ini.');
      } else {
        console.log('Within allowed area.');
      }
    })
  }
})

function haversine(lat1, lon1, lat2, lon2) {
  const toRad = angle => angle * Math.PI / 180;
  const R = 6371000;
  const dLat = toRad(lat2 - lat1);
  const dLon = toRad(lon2 - lon1);
  const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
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
