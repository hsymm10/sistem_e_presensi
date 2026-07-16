<template>
  <div class="min-h-screen bg-[#DFF7FF] flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <div class="bg-white rounded-3xl shadow-2xl p-8">
        <div class="text-center mb-8">
          <h1 class="text-3xl font-extrabold text-gray-800 mb-2">
            Verifikasi Data Presensi
          </h1>
          <p class="text-sm font-light italic text-gray-600">
            Pastikan data sesi dan data Anda sudah benar
          </p>
        </div>

        <div v-if="absensiPayload.session_code" class="bg-blue-50 border border-blue-200 p-4 rounded-xl mb-6">
          <h3 class="text-md font-bold text-blue-800 mb-2 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-9 0V3h4v2m-4 0h4" />
            </svg>
            Data Sesi Absensi
          </h3>
          <p class="text-sm text-blue-700">Kode Sesi: <span class="font-semibold">{{ absensiPayload.session_code
              }}</span></p>
          <p v-if="absensiPayload.location" class="text-xs text-blue-600 mt-1">
            Lokasi Scan: Lat {{ absensiPayload.location.latitude }}, Lng {{ absensiPayload.location.longitude }} {{
              absensiPayload.distance.toFixed(0) }}
          </p>
        </div>
        <div v-else class="bg-red-50 border border-red-200 p-4 rounded-xl mb-6 text-red-700 flex items-center gap-2">
          <Icon name="lucide:x-circle" class="w-5 h-5 flex-shrink-0" />
          <p class="text-sm font-medium">Kode Sesi tidak ditemukan. Scan ulang QR Code di halaman sebelumnya.</p>
        </div>


        <div v-if="errorMessage" class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded-lg mb-6">
          <div class="flex items-start gap-2">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <span class="text-sm">{{ errorMessage }}</span>
          </div>
          <button @click="navigateTo('/siswa')"
            class="mt-2 bg-red-600 hover:bg-red-700 text-white text-sm px-4 py-2 rounded-lg transition-all">
            Ok
          </button>
        </div>

        <form v-show="!successMessage && !errorMessage" @submit.prevent="handleSubmit" class="space-y-5">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              NIS (Nomor Induk Siswa) <span class="text-red-500">*</span>
            </label>
            <input v-model="formData.nis" type="number" autofocus placeholder="Ketik NIS Anda..."
              class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-[#0A1175] focus:ring-2 focus:ring-[#0A1175]/20 outline-none transition text-gray-700"
              :disabled="isSubmitting" required />
            <p v-if="isNisSearching" class="text-xs text-blue-500 mt-1">Mencari data siswa...</p>
            <p v-else-if="!nisFound && formData.nis.length > 0" class="text-xs text-red-500 mt-1">NIS **{{
              formData.nis }}** tidak ditemukan.</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Siswa</label>
            <div class="w-full px-4 py-3 rounded-xl border-2"
              :class="{ 'bg-gray-50 border-gray-200 text-gray-800 font-medium': formData.nama, 'bg-red-50 border-red-200 text-red-500 italic': !formData.nama }">
              {{ formData.nama || 'Masukkan NIS yang benar' }}
            </div>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
            <div class="w-full px-4 py-3 rounded-xl border-2 bg-gray-50 border-gray-200 text-gray-800 font-medium">
              {{ formData.kelas || '-' }}
            </div>
          </div>


          <button type="submit" :disabled="!isFormValid || isSubmitting || isNisSearching"
            class="w-full flex items-center justify-center gap-2 bg-[#1423eb] hover:bg-[#0A1175] disabled:bg-gray-400 disabled:cursor-not-allowed text-white font-bold py-4 rounded-xl transition-all duration-200 shadow-xl hover:shadow-2xl text-lg">
            <div v-if="isSubmitting" class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
            {{ isSubmitting ? 'Menyimpan Absensi...' : 'Submit Absensi' }}
          </button>

          <div class="text-xs text-gray-500 text-center pt-4 border-t border-gray-200">
            Data aman dan terenkripsi
          </div>
        </form>
      </div>
    </div>

    <div v-if="isGlobalLoading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-8 text-center shadow-2xl">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#0A1175] mx-auto mb-4"></div>
        <p class="text-lg font-semibold text-gray-800">Memuat data...</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch, computed, onMounted } from 'vue'
import { navigateTo } from 'nuxt/app'

// State Formulir Siswa
const formData = reactive({
  nis: '',
  nama: '',
  kelas: ''
})

// State Global & Absensi Payload
const isSubmitting = ref(false)
const isGlobalLoading = ref(false)
const isNisSearching = ref(false) // State baru untuk loading pencarian NIS
const errorMessage = ref('')
const successMessage = ref('')
const absensiPayload = ref({ // Payload dari hasil scan QR
  session_code: null,
  time_scanned: null,
  location: null,
  distance: null
})

// Computed
const nisFound = computed(() => {
  return !!formData.nama && !!formData.kelas
})

const isFormValid = computed(() => {
  // Validasi: NIS harus terisi, Nama harus ditemukan, dan Kode Sesi harus ada
  return formData.nis && nisFound.value && absensiPayload.value.session_code
})

// Lifecycle
onMounted(async () => {
  await initializePage()
})

// Initialize page
const initializePage = async () => {
  isGlobalLoading.value = true
  try {
    // 1. Load payload dari localStorage
    const storedPayload = localStorage.getItem('absensiPayload')
    if (storedPayload) {
      absensiPayload.value = JSON.parse(storedPayload)
      console.log('Payload Loaded:', absensiPayload.value)
    } else {
      navigateTo('/siswa')
    }
  } catch (error) {
    console.error('Init error:', error)
    errorMessage.value = 'Gagal memuat data awal. Cek koneksi.'
  } finally {
    isGlobalLoading.value = false
  }
}

// Fungsi Debounce sederhana
let nisTimeout = null
const debounce = (func, delay) => {
  clearTimeout(nisTimeout)
  nisTimeout = setTimeout(func, delay)
}

// Fungsi Pencarian Siswa berdasarkan NIS
const searchStudentByNis = async (nis) => {
  // Pastikan NIS adalah string dan memiliki panjang yang cukup (misal > 3)
  if (!nis || String(nis).length <= 3) {
    formData.nama = ''
    formData.kelas = ''
    console.log('here')
    return
  }

  isNisSearching.value = true
  errorMessage.value = ''

  try {
    // Pastikan NIS dikirim sebagai query parameter
    // Menggunakan String(nis) untuk memastikan nilainya adalah string sebelum di-encode
    const res = await $fetch(`/api/students?nis=${String(nis)}`, {
      timeout: 5000
    })

    // Asumsi: Response API adalah { data: [{ nis, nama, kelas }] }
    // Perhatikan: API Anda mengembalikan array. Kita ambil elemen pertama jika ada.
    const studentData = res.data && res.data.length > 0 ? res.data[0] : null

    if (studentData) {
      // Pastikan data siswa yang ditemukan memiliki NIS yang sama (jika ada delay typing)
      if (studentData.nis == nis) {
        formData.nama = studentData.nama
        formData.kelas = studentData.kelas
      }
    } else {
      formData.nama = ''
      formData.kelas = ''
    }

  } catch (e) {
    console.error('Gagal fetch data siswa:', e)
    // Jangan set error global jika hanya NIS tidak ditemukan
    // errorMessage.value = 'Gagal menghubungi server data siswa. Coba lagi.' 
    formData.nama = ''
    formData.kelas = ''
  } finally {
    isNisSearching.value = false
  }
}

// Watch NIS change with debounce
watch(() => formData.nis, (newNis) => {
  // Clear timeout yang lama
  clearTimeout(nisTimeout)

  // Reset nama dan kelas saat NIS mulai diubah
  formData.nama = ''
  formData.kelas = ''
  errorMessage.value = ''

  // Guard: Hanya proses jika NIS valid (tidak kosong atau null)
  if (newNis) {
    // Terapkan debounce 500ms
    debounce(() => searchStudentByNis(newNis), 500)
  }
}, { immediate: true })

// Submit handler
const handleSubmit = async () => {
  if (!isFormValid.value) {
    errorMessage.value = 'Mohon lengkapi data NIS yang valid dan pastikan sesi QR sudah di-scan.'
    return
  }
  if (isNisSearching.value) {
    errorMessage.value = 'Mohon tunggu proses pencarian data siswa selesai.'
    return
  }

  isSubmitting.value = true
  errorMessage.value = ''
  successMessage.value = ''

  // Gabungkan data formulir dengan payload absensi
  const finalPayload = {
    // UBAH: session_code -> session_id
    session_id: absensiPayload.value.session_code,
    nis: formData.nis,
    nama: formData.nama,
    kelas: formData.kelas,

    // TAMBAH: Field wajib 'status'
    status: 'hadir', // Anggap status default adalah 'hadir'

    // UBAH: time_scanned -> waktu_absen
    waktu_absen: absensiPayload.value.time_scanned || new Date().toISOString(),

    latitude: absensiPayload.value.location?.latitude || -6.1988,
    longitude: absensiPayload.value.location?.longitude || 106.9258,
    distance: absensiPayload.value.distance !== undefined ? absensiPayload.value.distance : 0
  }

  try {
    console.log('🚀 Final Payload dikirim ke Backend:', finalPayload)

    // Ganti endpoint '/api/siswa/absen' sesuai endpoint Laravel Anda
    const response = await $fetch('/api/siswa/presensi', {
      method: 'POST',
      body: finalPayload,
      timeout: 15000,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })

    // Hapus payload HANYA jika sukses absen agar tidak mengunci jika terjadi kesalahan input/error
    localStorage.removeItem('absensiPayload')

    navigateTo('/siswa/pesan');
  } catch (error) {
    console.error('❌ Submit error:', error)

    // Penanganan error API
    const status = error.statusCode;
    const msg = error.data?.message || error.message || 'Gagal absen. Coba lagi!'

    if (status === 409) {
      errorMessage.value = 'Anda sudah absen hari ini di sesi ini!'
    } else if (status === 422) {
      errorMessage.value = `Data tidak valid: ${msg}`
    } else if (status === 400 || status === 404) {
      errorMessage.value = `Sesi tidak aktif atau tidak ditemukan. ${msg}`
    } else {
      errorMessage.value = msg
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<style scoped>
select,
input {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23374151'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 0.75rem center;
  background-size: 1.5em 1.5em;
  padding-right: 2.5rem;
}

select:disabled,
input:disabled {
  background-color: #f9fafb;
  cursor: not-allowed;
  opacity: 0.7;
}
</style>