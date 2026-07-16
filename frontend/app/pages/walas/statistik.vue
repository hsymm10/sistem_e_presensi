<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg"/>
          <h1 class="text-white text-2xl font-black text-center leading-tight">E-Presensi</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK Negeri 71 Jakarta</p>
        </div>
      </div>
      
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink 
          to="/walas/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Siswa</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink 
          to="/walas/statistik"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:bar-chart-3" class="w-6 h-6 flex-shrink-0" />
          <span>Statistik Kehadiran</span>
        </NuxtLink>
      </nav>
      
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
      <!-- Top Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Statistik Kehadiran</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">{{ userObj?.name || 'Wali Kelas' }}</p>
            <p class="text-xs text-blue-600 font-bold">Wali Kelas {{ myKelas }}</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/walas.png" alt="Wali Kelas" class="w-full h-full object-cover"/>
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
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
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
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
              </svg>
              <span>Dashboard</span>
            </NuxtLink>
            
            <NuxtLink 
              to="/walas/absensi-siswa" 
              @click="closeMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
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
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
              </svg>
              <span>Laporan</span>
            </NuxtLink>

            <NuxtLink to="/walas/statistik" @click="closeMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 8v8m-4-5v5m-4-2v2M3 20h18"/></svg>
              <span>Statistik Kehadiran</span>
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
      <div class="flex-1 p-4 lg:p-6 overflow-auto">
        <div class="max-w-7xl mx-auto space-y-5">
        <!-- Filter Periode -->
        <div class="bg-white rounded-3xl shadow-xl p-5 border border-gray-100">
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div>
              <label class="block text-xs font-bold text-gray-500 mb-1">Periode</label>
              <select v-model="filter.periode" @change="loadData" class="w-full px-3 py-2.5 rounded-xl border-2 border-gray-200 font-bold text-gray-800 focus:border-blue-400 focus:outline-none text-sm">
                <option value="hari">Hari Ini</option>
                <option value="bulan">Bulan Ini</option>
                <option value="tahun">Tahun Ini</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-500 mb-1">Tanggal</label>
              <input v-model="filter.tanggal" @change="loadData" type="date" class="w-full px-3 py-2.5 rounded-xl border-2 border-gray-200 font-bold focus:border-blue-400 focus:outline-none text-sm"/>
            </div>
            <div class="flex items-end">
              <button @click="loadData" class="w-full bg-[#0A1175] text-white py-2.5 rounded-xl font-bold text-sm hover:bg-blue-900 transition-all flex items-center justify-center gap-2">
                <Icon name="lucide:search" class="w-4 h-4" />
                Tampilkan
              </button>
            </div>
          </div>
        </div>

        <!-- Ringkasan Kelas -->
        <div v-if="!isLoading && ringkasan" class="grid grid-cols-5 gap-2">
          <div class="bg-green-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.hadir }}</p><p class="text-xs font-bold mt-1">Hadir</p></div>
          <div class="bg-yellow-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.sakit }}</p><p class="text-xs font-bold mt-1">Sakit</p></div>
          <div class="bg-blue-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.izin }}</p><p class="text-xs font-bold mt-1">Izin</p></div>
          <div class="bg-purple-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.telat }}</p><p class="text-xs font-bold mt-1">Telat</p></div>
          <div class="bg-red-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.alpha }}</p><p class="text-xs font-bold mt-1">Alpha</p></div>
        </div>

        <div v-if="isLoading" class="bg-white rounded-3xl shadow-xl p-10 text-center text-gray-500 font-bold">Memuat data...</div>

        <!-- Top & Bottom Siswa -->
        <div v-if="!isLoading && rankingSiswa.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="bg-white rounded-2xl shadow-xl border border-green-100 overflow-hidden">
            <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-500 flex items-center gap-2">
              <Icon name="lucide:sparkles" class="w-4 h-4 text-white" />
              <p class="text-white font-black text-sm">5 Siswa Paling Rajin</p>
            </div>
            <div class="divide-y divide-gray-50">
              <div v-for="(s, i) in rankingSiswa.slice(0, 5)" :key="s.nis" class="px-4 py-3 flex items-center gap-3">
                <Icon :name="i < 3 ? 'lucide:medal' : 'lucide:star'" 
                  :class="i === 0 ? 'text-yellow-400' : i === 1 ? 'text-gray-400' : i === 2 ? 'text-orange-400' : 'text-blue-200'" class="w-6 h-6" />
                <div class="flex-1 min-w-0">
                  <p class="font-bold text-gray-800 text-sm truncate">{{ s.nama }}</p>
                  <p class="text-xs text-gray-400">NIS: {{ s.nis }}</p>
                </div>
                <span class="font-black text-green-600 text-sm">{{ s.persen_hadir }}%</span>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-2xl shadow-xl border border-red-100 overflow-hidden">
            <div class="p-3 bg-gradient-to-r from-red-500 to-rose-500 flex items-center gap-2">
              <Icon name="lucide:triangle-alert" class="w-4 h-4 text-white" />
              <p class="text-white font-black text-sm">5 Siswa Perlu Perhatian</p>
            </div>
            <div class="divide-y divide-gray-50">
              <div v-for="(s, i) in [...rankingSiswa].sort((a,b) => b.alpha - a.alpha).slice(0, 5)" :key="s.nis" class="px-4 py-3 flex items-center gap-3">
                <Icon :name="['lucide:octagon-alert','lucide:ban','lucide:circle','lucide:circle','lucide:circle'][i]" 
                  :class="['text-red-600','text-red-500','text-red-400','text-orange-400','text-yellow-400'][i]" class="w-6 h-6" />
                <div class="flex-1 min-w-0">
                  <p class="font-bold text-gray-800 text-sm truncate">{{ s.nama }}</p>
                  <p class="text-xs text-gray-400">NIS: {{ s.nis }}</p>
                </div>
                <span class="font-black text-red-600 text-sm">{{ s.alpha }}x Alpha</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Tabel Lengkap -->
        <div v-if="!isLoading && rankingSiswa.length > 0" class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
          <div class="p-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800">Daftar Lengkap Siswa — {{ periodeLabel }}</h3>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="bg-gray-50 border-b">
                <tr>
                  <th class="text-left py-3 px-4 text-xs font-bold text-gray-600">#</th>
                  <th class="text-left py-3 px-4 text-xs font-bold text-gray-600">Nama Siswa</th>
                  <th class="text-center py-3 px-4 text-xs font-bold text-green-600">Hadir</th>
                  <th class="text-center py-3 px-4 text-xs font-bold text-yellow-600">Sakit</th>
                  <th class="text-center py-3 px-4 text-xs font-bold text-blue-600">Izin</th>
                  <th class="text-center py-3 px-4 text-xs font-bold text-purple-600">Telat</th>
                  <th class="text-center py-3 px-4 text-xs font-bold text-red-600">Alpha</th>
                  <th class="text-center py-3 px-4 text-xs font-bold text-gray-600">%</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-50">
                <tr v-for="(s, i) in rankingSiswa" :key="s.nis" class="hover:bg-blue-50/20">
                  <td class="py-2.5 px-4 text-gray-400 text-xs">{{ i + 1 }}</td>
                  <td class="py-2.5 px-4 font-bold text-gray-800 text-xs">{{ s.nama }}</td>
                  <td class="py-2.5 px-4 text-center text-green-700 font-bold text-xs">{{ s.hadir }}</td>
                  <td class="py-2.5 px-4 text-center text-yellow-600 text-xs">{{ s.sakit }}</td>
                  <td class="py-2.5 px-4 text-center text-blue-600 text-xs">{{ s.izin }}</td>
                  <td class="py-2.5 px-4 text-center text-purple-600 text-xs">{{ s.telat }}</td>
                  <td class="py-2.5 px-4 text-center text-red-600 font-bold text-xs">{{ s.alpha }}</td>
                  <td class="py-2.5 px-4 text-center">
                    <span :class="['font-black text-xs', s.persen_hadir >= 80 ? 'text-green-600' : s.persen_hadir >= 60 ? 'text-yellow-600' : 'text-red-600']">{{ s.persen_hadir }}%</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Izin Keluar Hari Ini -->
        <div class="bg-white rounded-3xl shadow-xl border border-orange-100 overflow-hidden">
          <div class="p-4 border-b border-orange-100 flex items-center justify-between bg-orange-50">
            <h3 class="font-bold text-orange-800 flex items-center gap-2">
              <Icon name="lucide:door-open" class="w-5 h-5" />
              Siswa Izin Keluar Hari Ini (Kelas Saya)
            </h3>
            <span class="text-xs font-bold text-orange-600">{{ izinKeluar.length }} siswa</span>
          </div>
          <div v-if="izinKeluar.length === 0" class="p-6 text-center text-gray-400 text-sm">Tidak ada siswa yang izin keluar hari ini</div>
          <div v-else class="divide-y divide-gray-100">
            <div v-for="izin in izinKeluar" :key="izin.id" class="px-4 py-3 flex items-center justify-between">
              <div>
                <p class="font-bold text-gray-800 text-sm">{{ izin.nama }}</p>
                <p class="text-xs text-gray-500">Keluar: {{ izin.jam_keluar }} · {{ izin.alasan }}</p>
              </div>
              <span :class="['px-2 py-1 rounded-full text-xs font-black flex items-center gap-1', izin.status_kembali === 'Sudah Kembali' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700']">
                <Icon :name="izin.status_kembali === 'Sudah Kembali' ? 'lucide:check-circle' : 'lucide:timer'" class="w-3.5 h-3.5" />
                {{ izin.status_kembali === 'Sudah Kembali' ? 'Kembali' : 'Belum Kembali' }}
              </span>
            </div>
          </div>
        </div>

      </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const apiBase = useRuntimeConfig().public.apiBase
const myKelas = ref('')
const isLoading = ref(false)
const rankingSiswa = ref([])
const izinKeluar = ref([])
const ringkasan = ref(null)
const mobileMenuOpen = ref(false)
const userObj = ref(null)
let intervalId = null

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

const filter = ref({
  periode: 'bulan',
  tanggal: new Date().toISOString().split('T')[0],
})

const periodeLabel = computed(() => {
  const d = new Date(filter.value.tanggal)
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']
  if (filter.value.periode === 'hari') return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
  if (filter.value.periode === 'bulan') return `${months[d.getMonth()]} ${d.getFullYear()}`
  return `Tahun ${d.getFullYear()}`
})

const loadData = async () => {
  if (!myKelas.value) return
  isLoading.value = true
  try {
    const res = await fetch(`${apiBase}/statistik/siswa?periode=${filter.value.periode}&tanggal=${filter.value.tanggal}&kelas=${encodeURIComponent(myKelas.value)}`)
    const data = await res.json()
    rankingSiswa.value = data.data || []
    // Hitung ringkasan
    const r = { hadir: 0, sakit: 0, izin: 0, telat: 0, alpha: 0 }
    rankingSiswa.value.forEach(s => { r.hadir += s.hadir; r.sakit += s.sakit; r.izin += s.izin; r.telat += s.telat; r.alpha += s.alpha })
    ringkasan.value = r
  } catch {} finally { isLoading.value = false }
}

const loadIzinKeluar = async () => {
  if (!myKelas.value) return
  try {
    const offset = new Date().getTimezoneOffset() * 60000
    const tanggal = new Date(Date.now() - offset).toISOString().split('T')[0]
    const res = await fetch(`${apiBase}/izin-keluar?tanggal=${tanggal}&kelas=${encodeURIComponent(myKelas.value)}`)
    const data = await res.json()
    izinKeluar.value = data.data || []
  } catch {}
}

onMounted(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}')
  myKelas.value = user.kelas || ''
  userObj.value = user
  loadData()
  loadIzinKeluar()
  intervalId = setInterval(loadIzinKeluar, 5000)
})

onUnmounted(() => {
  if (intervalId) clearInterval(intervalId)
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
