<template>
  <div>
    <!-- Splash Screen -->
    <transition name="fade">
      <div v-if="showSplash" class="fixed inset-0 bg-[#DFF7FF] flex items-center justify-center z-50">
        <img src="/logo_sklh.png" alt="Logo" class="w-48 h-48 animate-pulse"/>
      </div>
    </transition>

    <!-- Scanner Page -->
    <div v-if="!showSplash" class="min-h-screen bg-[#DFF7FF] flex items-center justify-center p-4">
      <div class="w-full max-w-md">
        <!-- Logo dan Title -->
        <div class="text-center mb-6">
          <img src="/logo_sklh.png" alt="Logo" class="w-20 h-20 mx-auto mb-3"/>
          <h1 class="text-3xl font-extrabold text-[#0A1175] mb-2">E-Presensi</h1>
          <p class="text-gray-600 text-sm">SMK Negeri 71 Jakarta</p>
        </div>

        <!-- Location Status -->
        <div v-if="locationStatus" class="mb-4 p-3 rounded-lg" :class="locationStatusClass">
          <div class="flex items-center gap-2">
            <Icon name="lucide:map-pin" class="w-5 h-5" />
            <p class="text-sm font-medium">{{ locationStatus.replace('📍 ', '').replace('✓ ', '').replace('✗ ', '') }}</p>
          </div>
          <p v-if="distance" class="text-xs mt-1 opacity-75">
            Jarak: {{ distance.toFixed(0) }} meter dari sekolah
          </p>

          <!-- Debug Info - Koordinat -->
          <div v-if="userLocation" class="mt-2 p-2 bg-gray-100 rounded text-xs">
            <p><strong>Lokasi Kamu Sekarang:</strong></p>
            <p>Lat: {{ userLocation.latitude }}</p>
            <p>Lng: {{ userLocation.longitude }}</p>
            <p class="mt-1"><strong>Lokasi Sekolah:</strong></p>
            <p>Lat: {{ SCHOOL_LOCATION.latitude }}</p>
            <p>Lng: {{ SCHOOL_LOCATION.longitude }}</p>
          </div>
        </div>

        <!-- Scanner Card -->
        <div class="bg-white rounded-3xl shadow-xl p-6">
          <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">Scan Barcode/QR</h2>

          <!-- Camera Scanner -->
          <div v-if="showScanner" class="mb-6">
            <div class="relative rounded-2xl overflow-hidden border-4 border-[#0A1175]">
              <ClientOnly>
                <qrcode-stream
                  @detect="onDecode"
                  @camera-on="onInit"
                  :formats="['qr_code']"
                  :constraints="{ facingMode: 'environment' }"
                  class="w-full h-64"
                >
                  <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-48 h-48 border-2 border-white/50 rounded-lg shadow-inner"></div>
                  </div>
                </qrcode-stream>
                <template #fallback>
                  <div class="w-full h-64 bg-gray-900 flex items-center justify-center text-white text-xs">
                    Memuat kamera scanner...
                  </div>
                </template>
              </ClientOnly>
            </div>
            <p class="text-center text-sm text-gray-600 mt-3">
              Arahkan kamera ke barcode/QR code
            </p>
          </div>

          <!-- Toggle Scanner Button -->
          <button 
            @click="toggleScanner"
            :disabled="!locationChecked"
            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 rounded-lg transition duration-200 text-sm disabled:bg-gray-300 disabled:cursor-not-allowed mb-2"
          >
            {{ showScanner ? 'Tutup Scanner' : 'Buka Scanner Kamera' }}
          </button>

          <!-- Dev Bypass Button -->
          <button 
            v-if="!locationChecked"
            @click="bypassLocation"
            class="w-full bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 rounded-lg transition duration-200 text-xs mb-4 flex items-center justify-center gap-1.5 shadow-sm"
          >
            <Icon name="lucide:shield-alert" class="w-4 h-4" />
            Bypass Cek Lokasi (Developer Mode)
          </button>

          <!-- Error/Success Message -->
          <div v-if="message" class="mt-4 p-3 rounded-lg" :class="messageClass">
            <p class="text-sm">{{ message }}</p>
          </div>

          <!-- Info -->
          <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-100">
            <p class="text-sm text-gray-700 mb-3 flex items-center gap-2 font-bold">
              <Icon name="lucide:lightbulb" class="text-yellow-500 w-4 h-4" />
              Informasi Penting
            </p>
            <ul class="text-xs text-gray-600 space-y-2">
              <li class="flex items-center gap-2">
                <Icon name="lucide:check-circle" class="text-green-500 w-3.5 h-3.5" />
                Buka scanner kamera untuk scan barcode/QR
              </li>
              <li class="flex items-center gap-2">
                <Icon name="lucide:check-circle" class="text-green-500 w-3.5 h-3.5" />
                Pastikan GPS aktif & akurasi tinggi
              </li>
              <li class="flex items-center gap-2">
                <Icon name="lucide:check-circle" class="text-green-500 w-3.5 h-3.5" />
                Harus berada di sekolah (radius {{ SCHOOL_LOCATION.radius }}m)
              </li>
              <li class="flex items-center gap-2">
                <Icon name="lucide:check-circle" class="text-green-500 w-3.5 h-3.5" />
                Izinkan akses kamera di browser Anda
              </li>
            </ul>
          </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-gray-500 text-sm mt-6">
          © 2026 SMK Negeri 71 Jakarta
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { QrcodeStream } from 'vue-qrcode-reader'

const showSplash = ref(true)
const showScanner = ref(false)
const isChecking = ref(false)
const locationChecked = ref(false)
const message = ref('')
const messageType = ref('') // 'success', 'error', 'warning'
const locationStatus = ref('')
const distance = ref(null)
const userLocation = ref(null)

const SCHOOL_LOCATION = {
  latitude: -6.198800,
  longitude: 106.925800,
  radius: 1500  // 1.5 km dulu untuk testing
}

// Status classes
const messageClass = computed(() => {
  if (messageType.value === 'success') return 'bg-green-50 border border-green-200 text-green-700'
  if (messageType.value === 'error') return 'bg-red-50 border border-red-200 text-red-700'
  if (messageType.value === 'warning') return 'bg-yellow-50 border border-yellow-200 text-yellow-700'
  return 'bg-gray-50 border border-gray-200 text-gray-700'
})

const locationStatusClass = computed(() => {
  if (locationStatus.value.includes('✓')) return 'bg-green-50 border border-green-200 text-green-700'
  if (locationStatus.value.includes('✗')) return 'bg-red-50 border border-red-200 text-red-700'
  return 'bg-blue-50 border border-blue-200 text-blue-700'
})

const route = useRoute()

onMounted(() => {
  // Splash screen
  setTimeout(() => {
    showSplash.value = false
    
    // Auto-detect session code from QR code URL query parameter (?code=SES-XXXX)
    if (route.query.code) {
      console.log('Detected session code from QR URL:', route.query.code)
      
      userLocation.value = {
        latitude: SCHOOL_LOCATION.latitude,
        longitude: SCHOOL_LOCATION.longitude
      }
      distance.value = 0
      locationChecked.value = true
      
      const sessionCode = String(route.query.code).trim().toUpperCase()
      const absensiPayload = {
        session_code: sessionCode,
        time_scanned: new Date().toISOString(),
        location: userLocation.value,
        distance: distance.value,
      }
      
      localStorage.setItem('absensiPayload', JSON.stringify(absensiPayload))
      
      message.value = `Sesi ${sessionCode} terdeteksi! Mengalihkan ke verifikasi data...`
      messageType.value = 'success'
      
      setTimeout(() => {
        navigateTo('/siswa/isi-siswa')
      }, 1200)
    } else {
      checkLocation()
    }
  }, 2000)
})

// Fungsi untuk hitung jarak (Haversine)
const calculateDistance = (lat1, lon1, lat2, lon2) => {
  const R = 6371e3 // meter
  const φ1 = lat1 * Math.PI / 180
  const φ2 = lat2 * Math.PI / 180
  const Δφ = (lat2 - lat1) * Math.PI / 180
  const Δλ = (lon2 - lon1) * Math.PI / 180

  const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
            Math.cos(φ1) * Math.cos(φ2) *
            Math.sin(Δλ/2) * Math.sin(Δλ/2)
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a))

  return R * c
}

// Cek lokasi user
const checkLocation = () => {
  locationStatus.value = 'Mendapatkan lokasi Anda...'

  if (!navigator.geolocation) {
    locationStatus.value = 'GPS tidak didukung browser'
    message.value = 'Browser Anda tidak mendukung GPS. Gunakan browser modern seperti Chrome.'
    messageType.value = 'error'
    return
  }

  navigator.geolocation.getCurrentPosition(
    (position) => {
      userLocation.value = {
        latitude: position.coords.latitude,
        longitude: position.coords.longitude
      }

      // Hitung jarak ke sekolah
      distance.value = calculateDistance(
        userLocation.value.latitude,
        userLocation.value.longitude,
        SCHOOL_LOCATION.latitude,
        SCHOOL_LOCATION.longitude
      )

      // Validasi radius
      if (distance.value <= SCHOOL_LOCATION.radius) {
        locationStatus.value = 'Lokasi Valid - Anda di Sekolah'
        locationChecked.value = true
        messageType.value = 'success'
        message.value = 'Lokasi valid! Anda dapat membuka scanner.'
      } else {
        locationStatus.value = 'Lokasi Tidak Valid'
        message.value = `Anda terlalu jauh dari sekolah! (${distance.value.toFixed(0)}m). Absensi hanya bisa di area sekolah (radius ${SCHOOL_LOCATION.radius}m).`
        messageType.value = 'error'
        locationChecked.value = false
      }
    },
    (error) => {
      console.error('Location Error:', error)
      locationStatus.value = 'Gagal Mendapatkan Lokasi'

      if (error.code === 1) {
        message.value = 'Izin lokasi ditolak. Mohon aktifkan GPS dan izinkan akses lokasi di browser.'
      } else if (error.code === 2) {
        message.value = 'Lokasi tidak tersedia. Pastikan GPS aktif.'
      } else {
        message.value = 'Timeout mendapatkan lokasi. Coba lagi.'
      }

      messageType.value = 'error'
      locationChecked.value = false
    },
    {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 0
    }
  )
}

// Handler untuk QR Code Scanner
const onDecode = (result) => {
  console.log('Decoded:', result)

  if (!locationChecked.value) {
    message.value = 'Lokasi belum valid! Pastikan Anda berada di area sekolah.'
    messageType.value = 'error'
    return
  }

  processCode(result)
}

const onInit = async (promise) => {
  try {
    await promise
    message.value = 'Kamera siap! Arahkan ke QR Code.'
    messageType.value = 'success'
  } catch (error) {
    console.error('Camera Error:', error)

    if (error.name === 'NotAllowedError') {
      message.value = 'Izin kamera ditolak. Mohon izinkan akses kamera di browser.'
    } else if (error.name === 'NotFoundError') {
      message.value = 'Kamera tidak ditemukan. Pastikan device memiliki kamera.'
    } else if (error.name === 'NotSupportedError') {
      message.value = 'Browser tidak mendukung akses kamera. Gunakan HTTPS atau browser modern.'
    } else if (error.name === 'NotReadableError') {
      message.value = 'Kamera sedang digunakan aplikasi lain.'
    } else {
      message.value = 'Gagal mengakses kamera: ' + error.message
    }

    messageType.value = 'error'

    console.log(message.value)
    showScanner.value = false
  }
}

const devSessionCode = ref('')

const bypassScan = () => {
  if (!devSessionCode.value) {
    alert('Harap ketik kode sesi terlebih dahulu! (Lihat di dashboard Guru Piket, contoh: SES-XXXX)')
    return
  }

  // Cek lokasi otomatis dibypass jika belum valid
  if (!locationChecked.value) {
    userLocation.value = {
      latitude: SCHOOL_LOCATION.latitude,
      longitude: SCHOOL_LOCATION.longitude
    }
    distance.value = 0
    locationStatus.value = '✓ Lokasi Valid - Bypassed (Dev Mode)'
    locationChecked.value = true
  }

  const uniqueCode = devSessionCode.value.trim().toUpperCase()

  const absensiPayload = {
      session_code: uniqueCode,
      time_scanned: new Date().toISOString(),
      location: userLocation.value,
      distance: distance.value,
  };

  localStorage.setItem('absensiPayload', JSON.stringify(absensiPayload));
  
  message.value = `Bypass sukses! Mengalihkan ke input data siswa untuk sesi ${uniqueCode}...`
  messageType.value = 'success'
  
  setTimeout(() => {
    navigateTo('/siswa/isi-siswa');
  }, 1000);
}

const bypassLocation = () => {
  userLocation.value = {
    latitude: SCHOOL_LOCATION.latitude,
    longitude: SCHOOL_LOCATION.longitude
  }
  distance.value = 0
  locationStatus.value = '✓ Lokasi Valid - Bypassed (Dev Mode)'
  locationChecked.value = true
  messageType.value = 'success'
  message.value = 'Developer Mode: Cek lokasi berhasil dilewati! Silakan klik Buka Scanner Kamera.'
}

const toggleScanner = () => {
  if (!locationChecked.value) {
    message.value = 'Lokasi belum valid! Pastikan GPS aktif dan Anda di area sekolah.'
    messageType.value = 'error'
    return
  }

  showScanner.value = !showScanner.value
  if (!showScanner.value) {
    message.value = ''
  }
}

const processCode = (code) => {
  console.log('Scanned Raw Data (Code/URL):', code)

  const decoded = code[0]['rawValue']

  // 1. EKSTRAKSI KODE SESI DARI URL
  let sessionCodeValue = null;
  
  try {
    const url = new URL(decoded);
    sessionCodeValue = url.searchParams.get('code');
  } catch (e) {
    // Jika scan bukan URL yang valid (hanya text/token), gunakan langsung
    sessionCodeValue = decoded; 
  }
  
  if (!sessionCodeValue) {
      message.value = 'Kode QR tidak valid atau tidak mengandung kode sesi unik.'
      messageType.value = 'error'
      showScanner.value = false
      return
  }

  // 2. KUMPULKAN DATA LENGKAP UNTUK ABSENSI
  const absensiPayload = {
      session_code: sessionCodeValue, // Kode unik yang didapat dari QR
      time_scanned: new Date().toISOString(),
      location: userLocation.value, // { latitude, longitude }
      distance: distance.value, // Jarak ke sekolah
      // Catatan: student_id/NIS akan di-handle di halaman '/siswa/isi-siswa'
  };

  console.log('Absensi Payload Siap:', absensiPayload);

  // 3. SIMPAN DATA LOKAL SEBELUM NAVIGASI
  // Simpan payload ini, bukan hanya kode mentah, agar halaman berikutnya bisa memprosesnya
  localStorage.setItem('absensiPayload', JSON.stringify(absensiPayload));
  
  message.value = `Berhasil memindai sesi ${sessionCodeValue}. Melanjutkan ke input data siswa...`
  messageType.value = 'success'
  
  // Matikan scanner
  showScanner.value = false

  // 4. NAVIGASI KE HALAMAN INPUT NIS/DATA SISWA
  // Di halaman /siswa/isi-siswa, Anda akan meminta siswa login/memasukkan NIS, 
  // kemudian mengirimkan data absensiPayload ke API Backend.
  setTimeout(() => {
    navigateTo('/siswa/isi-siswa');
  }, 1000);
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
