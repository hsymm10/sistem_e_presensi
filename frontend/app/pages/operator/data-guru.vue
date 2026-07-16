<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop -->
    <aside
      class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg" />
          <h1 class="text-white text-2xl font-black text-center leading-tight">
            E-Presensi
          </h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK Negeri 71 Jakarta</p>
        </div>
      </div>

      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink to="/operator/dashboard" class="sidebar-link" active-class="menu-active">
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink to="/operator/absensi-kelas" class="sidebar-link" active-class="menu-active">
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Kelas</span>
        </NuxtLink>

        <NuxtLink to="/operator/generate-qr" class="sidebar-link" active-class="menu-active">
          <Icon name="lucide:qr-code" class="w-6 h-6 flex-shrink-0" />
          <span>Generate QR Code</span>
        </NuxtLink>

        <NuxtLink to="/operator/data-siswa" class="sidebar-link" active-class="menu-active">
          <Icon name="lucide:users" class="w-6 h-6 flex-shrink-0" />
          <span>Data Siswa</span>
        </NuxtLink>

        <NuxtLink to="/operator/laporan" class="sidebar-link" active-class="menu-active">
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink to="/operator/data-guru" class="sidebar-link" active-class="menu-active">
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

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Data Guru</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Operator</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div
            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/operator.png" alt="Operator" class="w-full h-full object-cover" />
          </div>
        </div>
      </nav>

      <!-- Mobile overlay & sidebar (dipendekkan, sama seperti sebelumnya) -->
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu"
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" />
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
                <path d="M12 2l3.09 6.26L22 9.27l-5 15.56-7.91-4.71L2 22.27l5-15.56L2 9.27l6.91-1.01L12 2z"/>
                <path d="M22 12h-4c0-4.41-3.59-8-8-8s-8 3.59-8 8h4c0-3.31 2.69-6 6-6s6 2.69 6 6h4z"/>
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

      <!-- Content: Tabel Guru -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto bg-white rounded-3xl shadow-xl p-4 lg:p-6">
          <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Guru</h1>
          </div>

          <div class="overflow-x-auto">
            <table class="min-w-full text-sm border border-gray-200 rounded-xl overflow-hidden shadow-sm">
              <thead class="bg-[#0A1175] text-white">
                <tr>
                  <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">No</th>
                  <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">Nama</th>
                  <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">Email</th>
                  <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-wider">Role</th>
                  <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-wider">
                    Aksi
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="loading">
                  <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                    Memuat data guru...
                  </td>
                </tr>

                <tr v-else-if="guruList.length === 0">
                  <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                    Belum ada data guru.
                  </td>
                </tr>

                <tr v-else v-for="guru in guruList" :key="guru.id" class="border-t border-gray-200 hover:bg-gray-50">
                  <td class="px-4 py-3 text-gray-800">
                    {{ guruList.indexOf(guru) + 1 }}
                  </td>
                  <td class="px-4 py-3 text-gray-800 font-bold">
                    {{ guru.name }}
                  </td>
                  <td class="px-4 py-3 text-gray-700">
                    {{ guru.email }}
                  </td>
                  <td class="px-4 py-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                      :class="isWalas(guru) ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'">
                      {{ displayRoles(guru) }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-center">
                    <button @click="openEditModal(guru)"
                      class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-yellow-500 hover:bg-yellow-600 text-white">
                      Edit
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- MODAL EDIT -->
        <div v-if="editModalOpen" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
          <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 relative">
            <button @click="closeEditModal" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
              ✕
            </button>

            <h2 class="text-xl font-bold text-gray-800 mb-4">Edit Guru</h2>

            <div v-if="selectedGuru" class="space-y-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text"
                  class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-gray-100 cursor-not-allowed"
                  :value="selectedGuru.name" disabled />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email"
                  class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-gray-100 cursor-not-allowed"
                  :value="selectedGuru.email" disabled />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                <input type="password" v-model="form.password" placeholder="Biarkan kosong jika tidak diganti"
                  class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                <div class="space-y-1 text-sm">
                  <label class="flex items-center gap-2">
                    <input type="checkbox" value="walas" v-model="form.roles"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                    <span>Wali Kelas</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="checkbox" value="guru_piket" v-model="form.roles"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                    <span>Guru Piket</span>
                  </label>
                  <label class="flex items-center gap-2">
                    <input type="checkbox" value="guru" v-model="form.roles"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                    <span>Guru Mata Pelajaran</span>
                  </label>
                </div>
              </div>
              
              <div v-if="form.roles.includes('walas') || form.roles.includes('guru')">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas Binaan / Mengajar</label>
                <input type="text" v-model="form.kelas" placeholder="Contoh: XI RPL 2"
                  class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" />
              </div>

              <div v-if="form.roles.includes('guru')">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Mata Pelajaran</label>
                <input type="text" v-model="form.mapel" placeholder="Contoh: MKK"
                  class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" />
              </div>

              <div class="flex justify-end gap-2 pt-2">
                <button @click="closeEditModal"
                  class="px-4 py-2 rounded-lg text-sm font-semibold border border-gray-300 text-gray-700 hover:bg-gray-100">
                  Batal
                </button>
                <button @click="submitEdit" :disabled="saving"
                  class="px-4 py-2 rounded-lg text-sm font-semibold bg-blue-600 text-white hover:bg-blue-700 disabled:bg-gray-400">
                  {{ saving ? 'Menyimpan...' : 'Simpan' }}
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- END MODAL -->
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const guruList = ref([])
const loading = ref(false)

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

// roles dari backend sudah array: ["walas","guru_piket"]
const getRolesArray = (guru) => guru.roles ?? []
const isWalas = (guru) => getRolesArray(guru).includes('walas')

const displayRoles = (guru) => {
  const arr = getRolesArray(guru)
  if (arr.length === 0) return '-'
  const map = { walas: 'Wali Kelas', guru_piket: 'Guru Piket', guru: 'Guru Mapel' }
  return arr.map((r) => {
    if (r === 'walas') {
      return guru.kelas ? `Wali Kelas (${guru.kelas})` : 'Wali Kelas'
    }
    if (r === 'guru') {
      const parts = []
      if (guru.mapel) parts.push(guru.mapel)
      if (guru.kelas) parts.push(guru.kelas)
      return parts.length > 0 ? `Guru Mapel (${parts.join(' - ')})` : 'Guru Mapel'
    }
    return map[r] ?? r
  }).join(', ')
}

const fetchGuru = async () => {
  loading.value = true
  try {
    const timestamp = new Date().getTime()
    const { data } = await axios.get(`${useRuntimeConfig().public.apiBase}/data-guru?t=${timestamp}`)
    guruList.value = data
  } catch (e) {
    console.error('error fetch guru', e)
  } finally {
    loading.value = false
  }
}

// STATE MODAL EDIT
const editModalOpen = ref(false)
const selectedGuru = ref(null)
const saving = ref(false)
const form = ref({
  password: '',
  roles: [],
  kelas: '',
  mapel: ''
})

const openEditModal = (guru) => {
  selectedGuru.value = guru
  form.value.password = ''
  form.value.roles = [...getRolesArray(guru)]
  form.value.kelas = guru.kelas || ''
  form.value.mapel = guru.mapel || ''
  editModalOpen.value = true
}

const closeEditModal = () => {
  editModalOpen.value = false
  selectedGuru.value = null
  form.value.password = ''
  form.value.roles = []
  form.value.kelas = ''
  form.value.mapel = ''
}

const submitEdit = async () => {
  if (!selectedGuru.value) return
  if (form.value.roles.length === 0) {
    alert('Pilih minimal satu role (walas / guru_piket / guru)')
    return
  }

  saving.value = true
  try {
    await axios.put(useRuntimeConfig().public.apiBase + `/data-guru/${selectedGuru.value.id}`, {
      roles: form.value.roles,
      password: form.value.password || null,
      kelas: form.value.kelas || null,
      mapel: form.value.mapel || null
    })
    // refresh list
    await fetchGuru()
    closeEditModal()
  } catch (e) {
    console.error('error update guru', e)
    alert('Gagal update data guru')
  } finally {
    saving.value = false
  }
}

onMounted(() => {
  fetchGuru()
})
</script>

<style scoped>
.sidebar-link {
  @apply flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full transition-all text-lg font-bold relative;
}

.sidebar-link:hover:not(.menu-active) {
  background-color: #152490;
  color: #ffffff;
}

.menu-active {
  background-color: #DFF7FF;
  color: #0A1175 !important;
  font-weight: 900;
  z-index: 10;
}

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
