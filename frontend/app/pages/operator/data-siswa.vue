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

      <!-- Navigation (Data Siswa AKTIF) -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <!-- 1. Dashboard -->
        <NuxtLink to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <!-- 2. Absensi Kelas -->
        <NuxtLink to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Kelas</span>
        </NuxtLink>

        <!-- 3. Generate QR Code -->
        <NuxtLink to="/operator/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:qr-code" class="w-6 h-6 flex-shrink-0" />
          <span>Generate QR Code</span>
        </NuxtLink>

        <!-- 4. Data Siswa (AKTIF) -->
        <NuxtLink to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:users" class="w-6 h-6 flex-shrink-0" />
          <span>Data Siswa</span>
        </NuxtLink>

        <!-- 5. Laporan -->
        <NuxtLink to="/operator/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <!-- 6. Data Guru -->
        <NuxtLink to="/operator/data-guru"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:graduation-cap" class="w-6 h-6 flex-shrink-0" />
          <span>Data Guru</span>
        </NuxtLink>

        <!-- 7. Statistik -->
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

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar dengan Profil -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Data Siswa</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Operator</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/operator.png" alt="Operator" class="w-full h-full object-cover" />
          </div>
        </div>
      </nav>

      <!-- Mobile Sidebar Overlay -->
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
      
      <!-- Mobile Sidebar -->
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
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold bg-[#DFF7FF] !text-[#0A1175] font-bold">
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
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M16 8v8m-4-5v5m-4-2v2M3 20h18" />
              </svg>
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

      <!-- Data Siswa Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Data Siswa</h2>
            <p class="text-sm lg:text-base text-gray-600">Kelola data siswa SMK Negeri 71 Jakarta</p>
          </div>

          <!-- Stats Cards Siswa -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa -->
            <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-md hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm font-bold uppercase tracking-tight opacity-90 mb-2">Total Siswa</p>
                  <h3 class="text-4xl font-black">{{ stats.total_siswa }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:users" class="w-8 h-8" />
                </div>
              </div>
            </div>

            <!-- Siswa RPL -->
            <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-md hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm font-bold uppercase tracking-tight opacity-90 mb-2">RPL</p>
                  <h3 class="text-4xl font-black">{{ stats.rpl }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:monitor" class="w-8 h-8" />
                </div>
              </div>
            </div>

            <!-- Siswa Animasi -->
            <div class="bg-red-600 rounded-2xl p-6 text-white shadow-md hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm font-bold uppercase tracking-tight opacity-90 mb-2">Animasi</p>
                  <h3 class="text-4xl font-black">{{ stats.animasi }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:palette" class="w-8 h-8" />
                </div>
              </div>
            </div>

            <!-- Siswa DKV -->
            <div class="bg-emerald-600 rounded-2xl p-6 text-white shadow-md hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm font-bold uppercase tracking-tight opacity-90 mb-2">DKV</p>
                  <h3 class="text-4xl font-black">{{ stats.dkv }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:camera" class="w-8 h-8" />
                </div>
              </div>
            </div>

            <!-- Kelas Aktif -->
            <div class="bg-teal-600 rounded-2xl p-6 text-white shadow-md hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm font-bold uppercase tracking-tight opacity-90 mb-2">Kelas Aktif</p>
                  <h3 class="text-4xl font-black">{{ stats.kelas_aktif }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:check-circle" class="w-8 h-8" />
                </div>
              </div>
            </div>
          </div>

          <!-- Academic Year Management (New Section) -->
          <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-orange-200">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
              <Icon name="lucide:calendar-range" class="w-6 h-6 text-orange-500" />
              Manajemen Tahun Ajaran
            </h3>
            <p class="text-sm text-gray-600 mb-6 font-bold italic">
              *Gunakan fitur ini saat pergantian tahun ajaran baru.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <button @click="handlePromote"
                class="flex items-center justify-center gap-2 bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all hover:scale-[1.02]">
                <Icon name="lucide:trending-up" class="w-6 h-6" />
                Naik Kelas (X &rarr; XI &rarr; XII)
              </button>

              <button @click="handleGraduate"
                class="flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all hover:scale-[1.02]">
                <Icon name="lucide:trash-2" class="w-6 h-6" />
                Hapus Data Lulusan (XII)
              </button>

              <button @click="handleClearAll"
                class="flex items-center justify-center gap-2 bg-gray-900 hover:bg-black text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all hover:scale-[1.02]">
                <Icon name="lucide:database-zap" class="w-6 h-6" />
                Kosongkan Semua Data
              </button>
            </div>
          </div>

          <!-- Filter Section -->

          <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">
            <p class="text-sm text-gray-600 mb-6 font-bold">
              Silahkan pilih jurusan atau kelas terlebih dahulu
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <!-- Pilih Jurusan -->
              <div class="relative">
                <button @click="toggleJurusanDropdown"
                  class="w-full flex items-center justify-between bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-700 font-bold hover:bg-gray-100 transition-all">
                  <span>{{ selectedJurusanLabel }}</span>
                  <Icon name="lucide:chevron-down" class="w-5 h-5 transition-transform" :class="jurusanDropdownOpen ? 'rotate-180' : ''" />
                </button>
                <div v-if="jurusanDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="j in jurusanList" :key="j" @click="selectJurusan(j)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 text-gray-700 font-bold border-b border-gray-100 last:border-b-0 transition-colors">
                    {{ j }}
                  </button>
                </div>
              </div>

              <!-- Pilih Kelas -->
              <div class="relative">
                <button @click="toggleKelasDropdown"
                  class="w-full flex items-center justify-between bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-gray-700 font-bold hover:bg-gray-100 transition-all"
                  :disabled="!selectedJurusan">
                  <span>{{ selectedKelasLabel }}</span>
                  <Icon name="lucide:chevron-down" class="w-5 h-5 transition-transform" :class="kelasDropdownOpen ? 'rotate-180' : ''" />
                </button>
                <div v-if="kelasDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="kelas in filteredKelasList" :key="kelas" @click="selectKelas(kelas)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 text-gray-700 font-bold border-b border-gray-100 last:border-b-0 transition-colors">
                    {{ kelas }}
                  </button>
                  <p v-if="!filteredKelasList.length && selectedJurusan" class="px-4 py-3 text-xs text-gray-400">
                    Tidak ada kelas untuk jurusan ini
                  </p>
                </div>
              </div>



              <!-- Filter Button -->
              <div class="flex items-end">
                <button
                  @click="applyFilter"
                  class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-md transition-all hover:scale-[1.02] text-lg"
                >
                  <Icon name="lucide:filter" class="w-5 h-5 inline mr-2" />
                  Filter Data
                </button>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <button @click="downloadPDF"
              class="bg-red-600 hover:bg-red-700 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-md transition-all hover:scale-[1.02] flex items-center justify-center gap-3">
              <Icon name="lucide:file-down" class="w-6 h-6" />
              Download PDF
            </button>

            <!-- CSV Import -->
            <div class="relative">
              <input type="file" accept=".csv" @change="handleCsvChange" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
              <button class="w-full bg-violet-600 hover:bg-violet-700 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-md transition-all hover:scale-[1.02] flex items-center justify-center gap-3">
                <Icon name="lucide:upload-cloud" class="w-6 h-6" />
                Import CSV
              </button>
            </div>
            <button @click="importCsv"
              class="bg-indigo-600 hover:bg-indigo-700 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-md transition-all hover:scale-[1.02] flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed"
              :disabled="!csvFile">
              <Icon name="lucide:check-square" class="w-6 h-6" />
              Proses Import
            </button>
          </div>

          <!-- Data Table -->
          <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
            <div class="px-8 py-6 border-b border-gray-100 bg-gray-50">
              <h3 class="text-2xl font-black text-[#0A1175]">Daftar Siswa</h3>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead class="bg-[#0A1175] text-white">
                  <tr>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">No</th>

                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">NIS</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Nama Siswa</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Jurusan</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Kelas</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-if="siswaData.length === 0" class="border-b">
                    <td colspan="6" class="text-center py-20 text-gray-500">
                      <Icon name="lucide:file-search" class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                      <p class="text-xl font-bold">Belum ada data</p>
                      <p class="text-sm mt-1">Pilih filter terlebih dahulu untuk melihat data siswa</p>
                    </td>
                  </tr>
                  <tr v-else v-for="(siswa, index) in siswaData" :key="siswa.id || index" 
                      class="hover:bg-blue-50 transition-colors duration-200 border-b border-gray-50 last:border-b-0">
                    <td class="px-8 py-6 text-center">
                      <span class="text-lg font-bold text-gray-900">{{ index + 1 }}</span>
                    </td>

                    <td class="px-8 py-6">
                      <span class="font-mono bg-blue-100 text-blue-800 px-4 py-2 rounded-xl text-sm font-bold">{{ siswa.nis }}</span>
                    </td>
                    <td class="px-8 py-6">
                      <div>
                        <div class="text-lg font-bold text-gray-900">{{ siswa.nama }}</div>
                      </div>
                    </td>
                    <td class="px-8 py-6">
                      <span class="inline-flex px-4 py-2 text-sm font-bold rounded-2xl bg-purple-100 text-purple-800 shadow-sm">
                        {{ siswa.jurusan || '-' }}
                      </span>
                    </td>
                    <td class="px-8 py-6">
                      <span class="inline-flex px-4 py-2 text-sm font-bold rounded-2xl bg-emerald-100 text-emerald-800 shadow-sm">
                        {{ siswa.kelas || '-' }}
                      </span>
                    </td>
                    <td class="px-8 py-6">
                      <div class="flex gap-2">
                        <button class="p-3 hover:bg-blue-100 rounded-2xl text-blue-600 hover:text-blue-800 transition-all shadow-sm hover:shadow-md">
                          <Icon name="lucide:edit" class="w-5 h-5" />
                        </button>
                        <button class="p-3 hover:bg-red-100 rounded-2xl text-red-600 hover:text-red-800 transition-all shadow-sm hover:shadow-md">
                          <Icon name="lucide:trash-2" class="w-5 h-5" />
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import axios from 'axios';
import { ref, computed, onMounted } from 'vue'

const apiBase = useRuntimeConfig().public.apiBase;

const mobileMenuOpen = ref(false)
const kelasDropdownOpen = ref(false)
const jurusanDropdownOpen = ref(false)
const calendarOpen = ref(false)

const selectedKelas = ref('')
const selectedJurusan = ref('')
const selectedDate = ref('')
const isFiltered = ref(false)
const csvFile = ref(null)

const today = new Date()
const currentMonth = ref(today.getMonth())
const currentYear = ref(today.getFullYear())

const jurusanList = ['Animasi', 'DKV', 'RPL']
const kelasList = ref([
  'X RPL 1', 'X RPL 2', 'XI RPL 1', 'XI RPL 2', 'XII RPL 1', 'XII RPL 2',
  'X ANM 1', 'X ANM 2', 'XI ANM 1', 'XI ANM 2', 'XII ANM 1', 'XII ANM 2',
  'X DKV 1', 'X DKV 2', 'XI DKV 1', 'XI DKV 2', 'XII DKV 1', 'XII DKV 2'
])
const monthList = [
  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
]
const dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']

const siswaData = ref([])

const selectedKelasLabel = computed(() => selectedKelas.value || 'Pilih Kelas')
const selectedJurusanLabel = computed(() => selectedJurusan.value || 'Pilih Jurusan')
const selectedDateLabel = computed(() => {
  return selectedDate.value
    ? new Date(selectedDate.value).toLocaleDateString('id-ID')
    : 'Pilih Tanggal'
})

const filteredKelasList = computed(() => {
  if (!selectedJurusan.value) return []
  const j = selectedJurusan.value === 'Animasi' ? 'ANM' : selectedJurusan.value
  
  // Langsung filter dari kelasList statis yang selalu komplit (X-XII)
  return kelasList.value.filter(k => k.includes(j))
})

const toggleMobileMenu = () => { mobileMenuOpen.value = !mobileMenuOpen.value }

const toggleKelasDropdown = () => {
  if (!selectedJurusan.value) {
    alert('Pilih jurusan terlebih dahulu')
    return
  }
  kelasDropdownOpen.value = !kelasDropdownOpen.value
  jurusanDropdownOpen.value = false
}

const toggleJurusanDropdown = () => {
  jurusanDropdownOpen.value = !jurusanDropdownOpen.value
  kelasDropdownOpen.value = false
}

const selectKelas = (kelas) => {
  selectedKelas.value = kelas
  kelasDropdownOpen.value = false
}

const selectJurusan = (j) => {
  selectedJurusan.value = j
  jurusanDropdownOpen.value = false
  selectedKelas.value = ''
}

const prevMonth = () => {
  if (currentMonth.value === 0) {
    currentMonth.value = 11
    currentYear.value--
  } else currentMonth.value--
}

const nextMonth = () => {
  if (currentMonth.value === 11) {
    currentMonth.value = 0
    currentYear.value++
  } else currentMonth.value++
}

const calendarDates = computed(() => {
  const firstDay = new Date(currentYear.value, currentMonth.value, 1).getDay() // 0=Min
  const daysInMonth = new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
  const dates = []

  // hitung offset supaya Senin jadi kolom pertama
  const offset = (firstDay + 6) % 7 // geser Minggu ke belakang

  // tanggal dari grid 6x7
  for (let i = 0; i < 42; i++) {
    const date = new Date(currentYear.value, currentMonth.value, 1 + i - offset)
    const full = date.toISOString().split('T')[0]
    dates.push({
      day: date.getDate(),
      isCurrentMonth: date.getMonth() === currentMonth.value,
      isToday: date.toDateString() === today.toDateString(),
      selected: selectedDate.value === full,
      full
    })
  }
  return dates
})

const selectDate = (date) => {
  if (!date.isCurrentMonth) return
  selectedDate.value = date.full
  calendarOpen.value = false
}

const stats = ref({
  total_siswa: 0,
  rpl: 0,
  animasi: 0,
  dkv: 0,
  kelas_aktif: 0
})

const fetchStats = async () => {
  try {
    const response = await axios.get(useRuntimeConfig().public.apiBase + '/operator/stats', {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    if (response.data.success) {
      stats.value = response.data.stats
    }
  } catch (error) {
    console.error('Error fetching stats:', error)
  }
}

const fetchSiswa = async () => {
  try {
    const params = {}
    if (selectedKelas.value) {
      params.kelas = selectedKelas.value
    } else if (selectedJurusan.value) {
      params.jurusan = selectedJurusan.value === 'Animasi' ? 'ANIM' : selectedJurusan.value
    }

    const { data } = await axios.get(useRuntimeConfig().public.apiBase + '/data-siswa', {
      params
    })
    siswaData.value = data.data
  } catch (e) {
    console.error('error fetch siswa', e)
  }
}



const applyFilter = async () => {
  isFiltered.value = true
  await fetchSiswa()
}

const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login')
  }
}

const handleCsvChange = (event) => {
  const target = event.target;
  // Memastikan hanya file pertama yang diambil, jika ada
  csvFile.value = target.files[0] || null;
}

const downloadPDF = () => {
  const url = `${apiBase}/data-siswa/export-pdf?kelas=${selectedKelas.value}`
  window.open(url, '_blank')
}

const importCsv = async () => {
  if (!csvFile.value) {
    alert('Pilih file CSV/Excel dulu');
    return;
  }

  try {
    const formData = new FormData();
    formData.append('file', csvFile.value); 

    const response = await axios.post(
      apiBase + '/data-siswa/importCsv',
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      }
    );

    alert('Import berhasil!'); 
    fetchSiswa();
  } catch (error) {
    console.error('Error saat import file:', error);
    alert('Import Gagal!');
  } finally {
    csvFile.value = null;
  }
}

const handlePromote = async () => {
  if (!confirm('Yakin ingin menaikkan kelas semua siswa? (X -> XI, XI -> XII)')) return
  try {
    const response = await axios.post(apiBase + '/students/promote')
    alert(response.data.message)
    fetchSiswa()
  } catch (error) {
    alert('Gagal memproses kenaikan kelas')
  }
}

const handleGraduate = async () => {
  if (!confirm('Yakin ingin menghapus semua data siswa kelas XII (Lulusan)?')) return
  try {
    const response = await axios.delete(apiBase + '/students/graduate')
    alert(response.data.message)
    fetchSiswa()
  } catch (error) {
    alert('Gagal menghapus data lulusan')
  }
}

const handleClearAll = async () => {
  if (!confirm('PERINGATAN! Ini akan menghapus SELURUH data siswa di database. Lanjutkan?')) return
  try {
    const response = await axios.delete(apiBase + '/students/clear')
    alert(response.data.message)
    fetchSiswa()
  } catch (error) {
    alert('Gagal mengosongkan data')
  }
}

const fetchClasses = async () => {
  // Matikan pengambilan data dari API agar daftar list (X, XI, XII) tetap muncul selalu
  // try {
  //   const { data } = await axios.get(`${apiBase}/scan/classes`)
  //   kelasList.value = Object.values(data.data)
  // } catch (e) {}
}

onMounted(() => {
  fetchStats()
  fetchClasses()
  fetchSiswa()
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
