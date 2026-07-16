<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40 no-print">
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
          to="/guru/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink
          to="/guru/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Siswa</span>
        </NuxtLink>

        <NuxtLink
          to="/guru/statistik"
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

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Top Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30 no-print">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <Icon name="lucide:menu" class="w-6 h-6" />
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Statistik Kehadiran</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">{{ userObj?.name || 'Khairul Arifin' }}</p>
            <p class="text-xs text-blue-600 font-bold">Guru Mapel {{ userObj?.mapel || 'Mulok' }} ({{ userObj?.kelas || 'XI RPL 2' }})</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <Icon name="lucide:user-circle" class="w-7 h-7 text-gray-500" />
          </div>
        </div>
      </nav>

      <!-- Mobile Sidebar Overlay -->
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden no-print"></div>
      <aside :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden no-print', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
        <div>
          <div class="pt-8 pb-4 px-5 border-b border-blue-800">
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col items-start flex-1">
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg"/>
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <Icon name="lucide:x" class="w-6 h-6" />
              </button>
            </div>
          </div>
          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/guru/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:layout-dashboard" class="w-5 h-5 flex-shrink-0" />
              <span>Dashboard</span>
            </NuxtLink>
            <NuxtLink to="/guru/absensi-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:calendar" class="w-5 h-5 flex-shrink-0" />
              <span>Absensi Siswa</span>
            </NuxtLink>
            <NuxtLink to="/guru/statistik" @click="toggleMobileMenu"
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

      <!-- Content Area -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto space-y-5">
          <div class="mb-6 flex items-center justify-between no-print">
            <div>
              <h2 class="text-2xl lg:text-3xl font-black text-[#0A1175] mb-2">Statistik Kehadiran</h2>
              <p class="text-sm lg:text-base text-gray-700 font-medium">
                Kelas: {{ myKelas || 'Belum ditetapkan' }}
              </p>
            </div>
            <button @click="printLaporan" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2.5 rounded-xl text-sm font-black flex items-center gap-2 transition-all shadow-lg">
              <Icon name="lucide:printer" class="w-4 h-4" />
              <span>Cetak Laporan</span>
            </button>
          </div>

        <!-- Print Header -->
        <div class="hidden print-only text-center border-b-2 border-gray-800 pb-4 mb-6">
          <h1 class="text-2xl font-black uppercase tracking-tighter">LAPORAN STATISTIK KEHADIRAN SISWA</h1>
          <p class="text-lg font-bold">GURU MENGAJAR - SMK NEGERI 71 JAKARTA</p>
          <div class="flex justify-center gap-6 mt-2 text-sm font-semibold">
            <span>Kelas: {{ myKelas }}</span>
            <span>Periode: {{ periodeLabel }}</span>
          </div>
        </div>

        <!-- Filter Periode -->
        <div class="bg-white rounded-3xl shadow-xl p-5 border border-gray-100 no-print">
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
          <div class="bg-purple-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.telat }}</p><p class="text-xs font-bold mt-1 text-white/90">Telat</p></div>
          <div class="bg-red-500 text-white rounded-2xl p-3 text-center shadow-lg"><p class="text-2xl font-black">{{ ringkasan.alpha }}</p><p class="text-xs font-bold mt-1">Alpha</p></div>
        </div>

        <div v-if="isLoading" class="bg-white rounded-3xl shadow-xl p-10 text-center text-gray-500 font-bold no-print">Memuat data...</div>

        <!-- Top & Bottom Siswa -->
        <div v-if="!isLoading && rankingSiswa.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4 no-print">
          <div class="bg-white rounded-2xl shadow-xl border border-green-100 overflow-hidden">
            <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-500">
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
            <div class="p-3 bg-gradient-to-r from-red-500 to-rose-500">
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
        <div class="bg-white rounded-3xl shadow-xl border border-orange-100 overflow-hidden no-print">
          <div class="p-4 border-b border-orange-100 flex items-center justify-between bg-orange-50">
            <h3 class="font-bold text-orange-800">Siswa Izin Keluar Hari Ini</h3>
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
                <Icon :name="izin.status_kembali === 'Sudah Kembali' ? 'lucide:check-circle' : 'lucide:timer'" class="w-3 h-3" />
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
let intervalId = null

const mobileMenuOpen = ref(false)
const userObj = ref(null)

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

const printLaporan = () => {
  window.print()
}

onMounted(() => {
  const token = localStorage.getItem('token')
  const storedUser = JSON.parse(localStorage.getItem('user') || '{}')
  const userRoles = typeof storedUser.roles === 'string' ? storedUser.roles : JSON.stringify(storedUser.roles || [])
  if (!token || !userRoles.includes('guru')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login/pilih')
    return
  }
  userObj.value = storedUser
  myKelas.value = storedUser.kelas || ''
  loadData()
  loadIzinKeluar()
  intervalId = setInterval(loadIzinKeluar, 5000)
})

onUnmounted(() => {
  if (intervalId) clearInterval(intervalId)
})
</script>

<style>
@media print {
  .no-print { display: none !important; }
  .print-only { display: block !important; }
  body { background: white !important; }
  .rounded-3xl { border-radius: 0 !important; box-shadow: none !important; border: 1px solid #eee !important; }
  main { padding: 0 !important; }
}
.print-only { display: none; }

@media (min-width: 1024px) {
  .menu-active {
    position: relative;
  }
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
