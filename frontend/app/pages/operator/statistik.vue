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
          <div class="flex items-center gap-2">
            <Icon name="lucide:bar-chart-3" class="w-6 h-6 text-[#0A1175]" />
            <h1 class="text-lg font-bold text-gray-800">Statistik Kehadiran</h1>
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
        <div class="max-w-7xl mx-auto space-y-5">

          <!-- Filter Periode & Kelas -->
          <div class="bg-white rounded-3xl shadow-xl p-5 border border-gray-100">
            <h2 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider flex items-center gap-2">
              <Icon name="lucide:search" class="w-4 h-4 text-blue-500" />
              Filter Tampilan
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
              <!-- Periode -->
              <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Periode</label>
                <select v-model="filter.periode" @change="loadData" class="w-full px-3 py-2.5 rounded-xl border-2 border-gray-200 font-bold text-gray-800 focus:border-blue-400 focus:outline-none text-sm">
                  <option value="hari">Hari Ini</option>
                  <option value="bulan">Bulan Ini</option>
                  <option value="tahun">Tahun Ini</option>
                </select>
              </div>

              <!-- Tanggal -->
              <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Tanggal Referensi</label>
                <input v-model="filter.tanggal" @change="loadData" type="date" class="w-full px-3 py-2.5 rounded-xl border-2 border-gray-200 font-bold text-gray-800 focus:border-blue-400 focus:outline-none text-sm"/>
              </div>

              <!-- Tampilan (jika role ada kelas filter) -->
              <div v-if="showKelasFilter">
                <label class="block text-xs font-bold text-gray-500 mb-1">Kelas (Statistik Siswa)</label>
                <select v-model="filter.kelas" @change="loadSiswaData" class="w-full px-3 py-2.5 rounded-xl border-2 border-gray-200 font-bold text-gray-800 focus:border-blue-400 focus:outline-none text-sm">
                  <option value="">-- Semua Kelas --</option>
                  <option v-for="k in kelasList" :key="k" :value="k">{{ k }}</option>
                </select>
              </div>

              <!-- Tab Tampilan -->
              <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">Tampilkan</label>
                <div class="flex gap-1">
                  <button @click="activeTab = 'kelas'" :class="['flex-1 py-2.5 rounded-xl text-xs font-bold transition-all', activeTab === 'kelas' ? 'bg-[#0A1175] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']">Per Kelas</button>
                  <button @click="activeTab = 'siswa'; loadSiswaData()" :class="['flex-1 py-2.5 rounded-xl text-xs font-bold transition-all', activeTab === 'siswa' ? 'bg-[#0A1175] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']">Per Siswa</button>
                </div>
              </div>
            </div>
          </div>


        <!-- TAB: RANKING KELAS -->
        <div v-if="activeTab === 'kelas'">
          <div v-if="isLoading" class="bg-white rounded-3xl shadow-xl p-10 text-center text-gray-500 font-bold">Memuat data...</div>
          <div v-else class="space-y-3">
            <!-- Header Info -->
            <div class="flex items-center justify-between px-1">
              <h2 class="font-black text-[#0A1175] text-lg flex items-center gap-2">
                <Icon name="lucide:trophy" class="w-5 h-5 text-yellow-500" />
                Ranking Kehadiran Per Kelas
              </h2>
              <span class="text-xs text-gray-500 bg-white px-3 py-1 rounded-full border">{{ periodeLabel }}</span>
            </div>

            <!-- Podium Top 3 -->
            <div v-if="rankingKelas.length > 0" class="grid grid-cols-3 gap-3">
              <div v-for="(k, i) in rankingKelas.slice(0, 3)" :key="k.kelas"
                :class="['bg-white rounded-2xl shadow-lg p-4 text-center border-2', i === 0 ? 'border-yellow-400 order-2' : i === 1 ? 'border-gray-400 order-1' : 'border-orange-400 order-3']">
                <div class="text-3xl mb-1 flex justify-center">
                  <Icon :name="i === 0 ? 'lucide:medal' : i === 1 ? 'lucide:medal' : 'lucide:medal'" 
                    :class="i === 0 ? 'text-yellow-400' : i === 1 ? 'text-gray-400' : 'text-orange-400'" class="w-10 h-10" />
                </div>
                <p class="font-black text-gray-800 text-sm leading-tight">{{ k.kelas }}</p>
                <p class="text-2xl font-black mt-1" :class="i === 0 ? 'text-yellow-500' : i === 1 ? 'text-gray-500' : 'text-orange-500'">{{ k.persen_hadir }}%</p>
                <p class="text-xs text-gray-500 mt-1">{{ k.hadir }}/{{ k.total_siswa }} hadir</p>
              </div>
            </div>

            <!-- Tabel Lengkap -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
              <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                  <tr>
                    <th class="text-left py-3 px-4 font-bold text-gray-600 text-xs uppercase">#</th>
                    <th class="text-left py-3 px-4 font-bold text-gray-600 text-xs uppercase">Kelas</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs uppercase">Hadir</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs uppercase">Sakit</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs uppercase">Izin</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs uppercase">Telat</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs uppercase">Alpha</th>
                    <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs uppercase">% Hadir</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="(k, i) in rankingKelas" :key="k.kelas" :class="['hover:bg-blue-50/30', i < 3 ? 'font-bold' : '']">
                    <td class="py-3 px-4 text-gray-500">
                      <Icon v-if="i === 0" name="lucide:medal" class="w-5 h-5 text-yellow-400" />
                      <Icon v-else-if="i === 1" name="lucide:medal" class="w-5 h-5 text-gray-400" />
                      <Icon v-else-if="i === 2" name="lucide:medal" class="w-5 h-5 text-orange-400" />
                      <span v-else class="text-gray-400">{{ i + 1 }}</span>
                    </td>
                    <td class="py-3 px-4 text-gray-800 font-bold">{{ k.kelas }}</td>
                    <td class="py-3 px-4 text-center text-green-700 font-bold">{{ k.hadir }}</td>
                    <td class="py-3 px-4 text-center text-yellow-600">{{ k.sakit }}</td>
                    <td class="py-3 px-4 text-center text-blue-600">{{ k.izin }}</td>
                    <td class="py-3 px-4 text-center text-purple-600">{{ k.telat }}</td>
                    <td class="py-3 px-4 text-center text-red-600 font-bold">{{ k.alpha }}</td>
                    <td class="py-3 px-4 text-center">
                      <div class="flex items-center gap-2 justify-center">
                        <div class="w-16 bg-gray-100 rounded-full h-2 hidden sm:block">
                          <div class="h-2 rounded-full transition-all" :class="k.persen_hadir >= 80 ? 'bg-green-500' : k.persen_hadir >= 60 ? 'bg-yellow-400' : 'bg-red-500'" :style="`width: ${k.persen_hadir}%`"></div>
                        </div>
                        <span :class="['font-black text-sm', k.persen_hadir >= 80 ? 'text-green-600' : k.persen_hadir >= 60 ? 'text-yellow-600' : 'text-red-600']">{{ k.persen_hadir }}%</span>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- TAB: RANKING SISWA -->
        <div v-if="activeTab === 'siswa'">
          <div v-if="isLoadingSiswa" class="bg-white rounded-3xl shadow-xl p-10 text-center text-gray-500 font-bold">Memuat data siswa...</div>
          <div v-else class="space-y-3">
            <div class="flex items-center justify-between px-1">
              <h2 class="font-black text-[#0A1175] text-lg flex items-center gap-2">
                <Icon name="lucide:users" class="w-5 h-5 text-blue-500" />
                Ranking Kehadiran Siswa
              </h2>
              <span class="text-xs text-gray-500 bg-white px-3 py-1 rounded-full border">{{ periodeLabel }}</span>
            </div>

            <!-- Top & Bottom -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Paling Rajin -->
              <div class="bg-white rounded-2xl shadow-xl border border-green-100 overflow-hidden">
                <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-500 flex items-center gap-2">
                  <Icon name="lucide:sparkles" class="w-4 h-4 text-white" />
                  <p class="text-white font-black text-sm">5 Paling Rajin</p>
                </div>
                <div class="divide-y divide-gray-50">
                  <div v-for="(s, i) in rankingSiswa.slice(0, 5)" :key="s.nis" class="px-4 py-3 flex items-center gap-3">
                    <Icon :name="i < 3 ? 'lucide:medal' : 'lucide:star'" 
                      :class="i === 0 ? 'text-yellow-400' : i === 1 ? 'text-gray-400' : i === 2 ? 'text-orange-400' : 'text-blue-300'" class="w-6 h-6" />
                    <div class="flex-1 min-w-0">
                      <p class="font-bold text-gray-800 text-sm truncate">{{ s.nama }}</p>
                      <p class="text-xs text-gray-500">{{ s.kelas }}</p>
                    </div>
                    <span class="font-black text-green-600 text-sm">{{ s.persen_hadir }}%</span>
                  </div>
                </div>
              </div>

              <!-- Paling Sering Alpha -->
              <div class="bg-white rounded-2xl shadow-xl border border-red-100 overflow-hidden">
                <div class="p-3 bg-gradient-to-r from-red-500 to-rose-500 flex items-center gap-2">
                  <Icon name="lucide:triangle-alert" class="w-4 h-4 text-white" />
                  <p class="text-white font-black text-sm">5 Perlu Perhatian (Alpha Terbanyak)</p>
                </div>
                <div class="divide-y divide-gray-50">
                  <div v-for="(s, i) in rankingSiswa.slice().sort((a,b) => b.alpha - a.alpha).slice(0, 5)" :key="s.nis" class="px-4 py-3 flex items-center gap-3">
                    <Icon :name="['lucide:octagon-alert','lucide:ban','lucide:circle','lucide:circle','lucide:circle'][i]" 
                      :class="['text-red-600','text-red-500','text-red-400','text-orange-400','text-yellow-400'][i]" class="w-6 h-6" />
                    <div class="flex-1 min-w-0">
                      <p class="font-bold text-gray-800 text-sm truncate">{{ s.nama }}</p>
                      <p class="text-xs text-gray-500">{{ s.kelas }}</p>
                    </div>
                    <span class="font-black text-red-600 text-sm">{{ s.alpha }}x Alpha</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tabel Semua Siswa -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
              <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Daftar Lengkap Semua Siswa</h3>
                <span class="text-xs text-gray-500">{{ rankingSiswa.length }} siswa</span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-sm">
                  <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                      <th class="text-left py-3 px-4 font-bold text-gray-600 text-xs">#</th>
                      <th class="text-left py-3 px-4 font-bold text-gray-600 text-xs">Nama</th>
                      <th class="text-left py-3 px-4 font-bold text-gray-600 text-xs">Kelas</th>
                      <th class="text-center py-3 px-4 font-bold text-green-600 text-xs">Hadir</th>
                      <th class="text-center py-3 px-4 font-bold text-yellow-600 text-xs">Sakit</th>
                      <th class="text-center py-3 px-4 font-bold text-blue-600 text-xs">Izin</th>
                      <th class="text-center py-3 px-4 font-bold text-purple-600 text-xs">Telat</th>
                      <th class="text-center py-3 px-4 font-bold text-red-600 text-xs">Alpha</th>
                      <th class="text-center py-3 px-4 font-bold text-gray-600 text-xs">%</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-50">
                    <tr v-for="(s, i) in rankingSiswa" :key="s.nis" class="hover:bg-blue-50/20">
                      <td class="py-2.5 px-4 text-gray-400 text-xs">{{ i + 1 }}</td>
                      <td class="py-2.5 px-4 font-bold text-gray-800 text-xs">{{ s.nama }}</td>
                      <td class="py-2.5 px-4 text-gray-500 text-xs">{{ s.kelas }}</td>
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
          </div>
        </div>

      </div>
    </div>
  </main>
</div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const props = defineProps({
  fixedKelas: { type: String, default: '' }, // untuk walas/guru: kelas sudah ditentukan
  showKelasFilter: { type: Boolean, default: true },
})

const mobileMenuOpen = ref(false)
const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const apiBase = useRuntimeConfig().public.apiBase
const activeTab = ref('kelas')
const isLoading = ref(false)
const isLoadingSiswa = ref(false)
const rankingKelas = ref([])
const rankingSiswa = ref([])

const kelasList = ref(['XI RPL 1', 'XI RPL 2', 'XI DKV 1', 'XI DKV 2', 'XI ANM 1', 'XI ANM 2'])

const filter = ref({
  periode: 'bulan',
  tanggal: new Date().toISOString().split('T')[0],
  kelas: props.fixedKelas || '',
})

const periodeLabel = computed(() => {
  const d = new Date(filter.value.tanggal)
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']
  if (filter.value.periode === 'hari') return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
  if (filter.value.periode === 'bulan') return `${months[d.getMonth()]} ${d.getFullYear()}`
  return `Tahun ${d.getFullYear()}`
})

const loadData = async () => {
  isLoading.value = true
  try {
    const res = await fetch(`${apiBase}/statistik/kelas?periode=${filter.value.periode}&tanggal=${filter.value.tanggal}`)
    const data = await res.json()
    rankingKelas.value = data.data || []
  } catch {} finally {
    isLoading.value = false
  }
}

const loadSiswaData = async () => {
  isLoadingSiswa.value = true
  try {
    const kelas = props.fixedKelas || filter.value.kelas
    const url = `${apiBase}/statistik/siswa?periode=${filter.value.periode}&tanggal=${filter.value.tanggal}${kelas ? `&kelas=${encodeURIComponent(kelas)}` : ''}`
    const res = await fetch(url)
    const data = await res.json()
    rankingSiswa.value = data.data || []
  } catch {} finally {
    isLoadingSiswa.value = false
  }
}

onMounted(() => {
  loadData()
  // Ambil kelas list dari API
  fetch(`${apiBase}/scan/classes`).then(r => r.json()).then(d => {
    if (d.data) kelasList.value = d.data
  }).catch(() => {})
})
const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login')
  }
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
