<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside
      class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
      <!-- Header -->
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg" />
          <h1 class="text-white text-2xl font-extrabold text-center leading-tight">E-Absensi Siswa</h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK N 71 Jakarta</p>
        </div>
      </div>

      <!-- Navigation Desktop (Absensi Kelas AKTIF) -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <!-- 1. Dashboard -->
        <NuxtLink to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
          </svg>
          <span>Dashboard</span>
        </NuxtLink>

        <!-- 2. Absensi Kelas (AKTIF) -->
        <NuxtLink to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <path d="M16 2v4M8 2v4M3 10h18" />
          </svg>
          <span>Absensi Kelas</span>
        </NuxtLink>

        <!-- 3. Generate QR Code -->
        <NuxtLink to="/operator/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
          </svg>
          <span>Generate QR Code</span>
        </NuxtLink>

        <!-- 4. Data Siswa -->
        <NuxtLink to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <span>Data Siswa</span>
        </NuxtLink>

        <!-- 5. Laporan -->
        <NuxtLink to="/operator/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z" />
          </svg>
          <span>Laporan</span>
        </NuxtLink>

        <!-- 6. Data Guru -->
        <NuxtLink to="/operator/data-guru"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 2l3.09 6.26L22 9.27l-5 15.56-7.91-4.71L2 22.27l5-15.56L2 9.27l6.91-1.01L12 2z" />
            <path d="M22 12h-4c0-4.41-3.59-8-8-8s-8 3.59-8 8h4c0-3.31 2.69-6 6-6s6 2.69 6 6h4z" />
          </svg>
          <span>Data Guru</span>
        </NuxtLink>
      </nav>

      <!-- Logout -->
      <div class="px-5 pb-7">
        <button @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
          </svg>
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Panel -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar dengan Profil -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Absensi Kelas</h1>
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

      <!-- Mobile Sidebar Overlay -->
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden">
      </div>

      <!-- Mobile Sidebar -->
      <aside
        :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
        <div>
          <div class="pt-8 pb-4 px-5 border-b border-blue-800">
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col items-start flex-1">
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg" />
                <h1 class="text-white text-xl font-extrabold">E-Absensi Siswa</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK N 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Navigation Mobile -->
          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/operator/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path
                  d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/operator/absensi-kelas" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <path d="M16 2v4M8 2v4M3 10h18" />
              </svg>
              <span>Absensi Kelas</span>
            </NuxtLink>

            <NuxtLink to="/operator/generate-qr" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" />
                <rect x="14" y="3" width="7" height="7" />
                <rect x="14" y="14" width="7" height="7" />
                <rect x="3" y="14" width="7" height="7" />
              </svg>
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink to="/operator/data-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              <span>Data Siswa</span>
            </NuxtLink>

            <NuxtLink to="/operator/laporan" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z" />
              </svg>
              <span>Laporan</span>
            </NuxtLink>

            <NuxtLink to="/operator/data-guru" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 15.56-7.91-4.71L2 22.27l5-15.56L2 9.27l6.91-1.01L12 2z" />
                <path d="M22 12h-4c0-4.41-3.59-8-8-8s-8 3.59-8 8h4c0-3.31 2.69-6 6-6s6 2.69 6 6h4z" />
              </svg>
              <span>Data Guru</span>
            </NuxtLink>
          </nav>
        </div>

        <!-- Logout Mobile -->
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

      <!-- MAIN CONTENT -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Absensi Kelas</h2>
            <p class="text-sm lg:text-base text-gray-600">Kelola absensi siswa per kelas SMK N 71 Jakarta</p>
          </div>

          <!-- Stats Cards Absensi -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa -->
            <div
              class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Total Siswa</p>
                  <h3 class="text-3xl font-black">32</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Hadir -->
            <div
              class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Hadir</p>
                  <h3 class="text-3xl font-black">28</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Sakit -->
            <div
              class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Sakit</p>
                  <h3 class="text-3xl font-black">2</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Izin -->
            <div
              class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Izin</p>
                  <h3 class="text-3xl font-black">1</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Alpha -->
            <div
              class="bg-gradient-to-br from-red-500 to-rose-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Alpha</p>
                  <h3 class="text-3xl font-black">1</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter Section -->
          <div class="bg-white rounded-3xl shadow-xl p-6 lg:p-8 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Filter Absensi Kelas</h3>

            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-6">
              <!-- Pilih Jurusan -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Jurusan</label>
                <button @click="toggleJurusanDropdown"
                  class="w-full flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl px-5 py-4 text-gray-700 font-semibold hover:shadow-md transition-all">
                  <span>{{ selectedJurusanLabel }}</span>
                  <svg class="w-5 h-5 transition-transform" :class="jurusanDropdownOpen ? 'rotate-180' : ''" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <div v-if="jurusanDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="jurusan in jurusanList" :key="jurusan" @click="selectJurusan(jurusan)"
                    class="w-full text-left px-5 py-4 hover:bg-blue-50 text-gray-700 font-medium border-b border-gray-100 last:border-b-0 transition-colors">
                    {{ jurusan }}
                  </button>
                </div>
              </div>

              <!-- Pilih Kelas -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Kelas</label>
                <button @click="toggleKelasDropdown"
                  class="w-full flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl px-5 py-4 text-gray-700 font-semibold hover:shadow-md transition-all"
                  :class="{ 'opacity-50 cursor-not-allowed': !selectedJurusan }">
                  <span>{{ selectedKelasLabel }}</span>
                  <svg class="w-5 h-5 transition-transform" :class="kelasDropdownOpen ? 'rotate-180' : ''" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <div v-if="kelasDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="kelas in filteredKelasList" :key="kelas" @click="selectKelas(kelas)"
                    class="w-full text-left px-5 py-4 hover:bg-blue-50 text-gray-700 font-medium border-b border-gray-100 last:border-b-0 transition-colors">
                    {{ kelas }}
                  </button>
                  <p v-if="!filteredKelasList.length" class="px-5 py-4 text-sm text-gray-400">
                    Pilih jurusan terlebih dahulu
                  </p>
                </div>
              </div>

              <!-- Pilih Tanggal -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Tanggal</label>
                <button @click="toggleCalendar"
                  class="w-full flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl px-5 py-4 text-gray-700 font-semibold hover:shadow-md transition-all">
                  <span>{{ selectedDateLabel }}</span>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                  </svg>
                </button>

                <!-- POPUP KALENDER -->
                <div v-if="calendarOpen"
                  class="absolute z-50 mt-2 w-80 bg-white rounded-3xl shadow-2xl border border-gray-200 p-6">
                  <!-- Header bulan/tahun -->
                  <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth" class="p-2 hover:bg-gray-100 rounded-xl transition">
                      <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7" />
                      </svg>
                    </button>
                    <div class="text-center">
                      <h3 class="font-bold text-lg text-gray-800">{{ monthList[currentMonth] }}</h3>
                      <p class="text-xs text-gray-500">{{ currentYear }}</p>
                    </div>
                    <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded-xl transition">
                      <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7" />
                      </svg>
                    </button>
                  </div>

                  <!-- Header hari -->
                  <div class="grid grid-cols-7 text-center text-xs font-semibold text-gray-500 mb-2">
                    <span>Min</span>
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                  </div>

                  <!-- GRID TANGGAL -->
                  <div class="grid grid-cols-7 gap-1 text-sm">
                    <button v-for="date in calendarDates" :key="date.full" @click="selectDate(date)"
                      class="w-9 h-9 flex items-center justify-center rounded-full transition-all" :class="[
                        !date.isCurrentMonth ? 'text-gray-300 cursor-default' : 'cursor-pointer',
                        date.isToday && date.isCurrentMonth ? 'border border-blue-500' : '',
                        date.selected ? 'bg-blue-600 text-white font-bold' : '',
                        !date.selected && date.isCurrentMonth && !date.isToday
                          ? 'text-gray-700 hover:bg-blue-50'
                          : ''
                      ]">
                      {{ date.day }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Load Button -->
              <div class="flex items-end">
                <button @click="loadAbsensi" class="w-full bg-gradient-to-r from-[#0A1175] to-[#152490] hover:from-[#152490] hover:to-[#1e2a8a]
           text-white font-semibold py-2.5 px-4 rounded-xl shadow-md hover:shadow-lg
           hover:scale-[1.02] transition-all text-sm flex items-center justify-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                  </svg>
                  Muat Data Absensi
                </button>
              </div>

            </div>
          </div>

          <!-- Absensi Table Section -->
          <div v-if="isLoaded" class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-8">
            <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
              <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-gray-800">Data Absensi {{ selectedKelas }} - {{ selectedDateLabel }}
                </h3>
                <button @click="saveAbsensi"
                  class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 px-8 rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all flex items-center gap-3">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  Simpan Absensi
                </button>
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full">
                <thead class="bg-gradient-to-r from-[#0A1175] to-[#152490] text-white">
                  <tr>
                    <th class="px-8 py-6 text-left text-sm font-black uppercase tracking-wider">No</th>
                    <th class="px-8 py-6 text-left text-sm font-black uppercase tracking-wider">Foto</th>
                    <th class="px-8 py-6 text-left text-sm font-black uppercase tracking-wider">NIS</th>
                    <th class="px-8 py-6 text-left text-sm font-black uppercase tracking-wider">Nama Siswa</th>
                    <th class="px-8 py-6 text-center text-sm font-black uppercase tracking-wider">Status Absensi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="(siswa, index) in siswaData" :key="siswa.id || index"
                    class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200">
                    <td class="px-8 py-6 text-center">
                      <span class="text-xl font-bold text-gray-900">{{ index + 1 }}</span>
                    </td>
                    <td class="px-8 py-6">
                      <div
                        class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                        {{ siswa.nama?.charAt(0) || 'S' }}
                      </div>
                    </td>
                    <td class="px-8 py-6">
                      <span class="font-mono bg-blue-100 text-blue-800 px-4 py-2 rounded-xl text-sm font-bold">{{
                        siswa.nis }}</span>
                    </td>
                    <td class="px-8 py-6">
                      <div>
                        <div class="text-lg font-bold text-gray-900">{{ siswa.nama }}</div>
                        <div class="text-sm text-gray-500 mt-1">{{ selectedKelas }}</div>
                      </div>
                    </td>
                    <td class="px-8 py-6">
                      <div class="flex justify-center gap-2">
                        <button @click="changeStatus(index, 'Hadir')"
                          :class="['px-4 py-3 rounded-2xl font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2', siswa.status === 'Hadir' ? 'bg-green-500 text-white hover:bg-green-600 shadow-green-300' : 'bg-gray-100 text-gray-700 hover:bg-green-100 hover:text-green-800']">
                          <svg v-if="siswa.status === 'Hadir'" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                              clip-rule="evenodd" />
                          </svg>
                          Hadir
                        </button>
                        <button @click="changeStatus(index, 'Sakit')"
                          :class="['px-4 py-3 rounded-2xl font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2', siswa.status === 'Sakit' ? 'bg-yellow-500 text-white hover:bg-yellow-600 shadow-yellow-300' : 'bg-gray-100 text-gray-700 hover:bg-yellow-100 hover:text-yellow-800']">
                          Sakit
                        </button>
                        <button @click="changeStatus(index, 'Izin')"
                          :class="['px-4 py-3 rounded-2xl font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2', siswa.status === 'Izin' ? 'bg-blue-500 text-white hover:bg-blue-600 shadow-blue-300' : 'bg-gray-100 text-gray-700 hover:bg-blue-100 hover:text-blue-800']">
                          Izin
                        </button>
                        <button @click="changeStatus(index, 'Alpha')"
                          :class="['px-4 py-3 rounded-2xl font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2', siswa.status === 'Alpha' ? 'bg-red-500 text-white hover:bg-red-600 shadow-red-300' : 'bg-gray-100 text-gray-700 hover:bg-red-100 hover:text-red-800']">
                          Alpha
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="bg-white rounded-3xl shadow-2xl p-12 lg:p-20 text-center">
            <svg class="w-24 h-24 mx-auto mb-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1"
              viewBox="0 0 24 24">
              <rect x="3" y="4" width="18" height="18" rx="2" />
              <path d="M16 2v4M8 2v4M3 10h18" />
            </svg>
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Belum Ada Data Absensi</h3>
            <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">Pilih jurusan, kelas, dan tanggal terlebih dahulu,
              kemudian klik "Muat Data Absensi" untuk memulai proses absensi</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
              <button
                class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all text-lg">
                Petunjuk Penggunaan
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const mobileMenuOpen = ref(false)
const jurusanDropdownOpen = ref(false)
const kelasDropdownOpen = ref(false)
const calendarOpen = ref(false)

const selectedJurusan = ref('')
const selectedKelas = ref('')
const selectedDate = ref('')
const isLoaded = ref(false)

const currentMonth = ref(new Date().getMonth())
const currentYear = ref(new Date().getFullYear())

const monthList = [
  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
]

// Data Filter & List
const jurusanList = ['DKV', 'TKJ', 'Multimedia', 'Akuntansi']
const kelasByJurusan = {
  DKV: ['X DKV 1', 'X DKV 2', 'XI DKV 1', 'XII DKV 1'],
  TKJ: ['X TKJ 1', 'XI TKJ 1', 'XII TKJ 1'],
  Multimedia: ['X Multimedia 1', 'XI Multimedia 1'],
  Akuntansi: ['X Akuntansi 1', 'XI Akuntansi 1']
}

// Data Absensi yang akan diisi dari API
const siswaData = ref([])
const absensiStats = ref({
    total_siswa: 0,
    hadir: 0,
    sakit: 0,
    izin: 0,
    alpha: 0
})

// Fungsi Sidebar
const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

// Fungsi Dropdown Jurusan
const toggleJurusanDropdown = () => {
  jurusanDropdownOpen.value = !jurusanDropdownOpen.value
  kelasDropdownOpen.value = false // Tutup dropdown lain
}

const selectJurusan = (jurusan) => {
  selectedJurusan.value = jurusan
  selectedKelas.value = '' // Reset kelas saat jurusan berubah
  jurusanDropdownOpen.value = false
}

// Fungsi Dropdown Kelas
const toggleKelasDropdown = () => {
  if (selectedJurusan.value) {
    kelasDropdownOpen.value = !kelasDropdownOpen.value
    jurusanDropdownOpen.value = false // Tutup dropdown lain
  }
}

const selectKelas = (kelas) => {
  selectedKelas.value = kelas
  kelasDropdownOpen.value = false
}

const filteredKelasList = computed(() => {
  return selectedJurusan.value ? kelasByJurusan[selectedJurusan.value] : []
})

const selectedJurusanLabel = computed(() => {
    return selectedJurusan.value || 'Pilih Jurusan'
})

const selectedKelasLabel = computed(() => {
    return selectedKelas.value || 'Pilih Kelas'
})

// Fungsi Kalender
const today = new Date()

const selectedDateLabel = computed(() => {
    if (!selectedDate.value) return 'Pilih Tanggal'
    
    // Format YYYY-MM-DD menjadi DD MMMM YYYY
    const [year, month, day] = selectedDate.value.split('-')
    const dateObj = new Date(year, month - 1, day)
    
    return dateObj.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    })
})

const toggleCalendar = () => {
    calendarOpen.value = !calendarOpen.value
}

// Komputasi Kalender (membuat tanggal)
const calendarDates = computed(() => {
    const dates = []
    const firstDay = new Date(currentYear.value, currentMonth.value, 1)
    const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0)
    const startWeekDay = firstDay.getDay() // 0=Minggu, 1=Senin...
    
    // Hari dari bulan sebelumnya
    for (let i = 0; i < startWeekDay; i++) {
        const prevDate = new Date(currentYear.value, currentMonth.value, 0 - i)
        dates.unshift({
            day: prevDate.getDate(),
            full: prevDate.toISOString().slice(0, 10),
            isCurrentMonth: false,
        })
    }

    // Hari di bulan ini
    for (let i = 1; i <= lastDay.getDate(); i++) {
        const date = new Date(currentYear.value, currentMonth.value, i)
        dates.push({
            day: i,
            full: date.toISOString().slice(0, 10),
            isCurrentMonth: true,
            isToday: date.toDateString() === today.toDateString(),
            selected: date.toISOString().slice(0, 10) === selectedDate.value,
        })
    }
    
    // Hari dari bulan berikutnya (untuk mengisi 6 minggu penuh)
    const remainingDays = 42 - dates.length; // Maksimum 6 baris x 7 hari
    for (let i = 1; i <= remainingDays; i++) {
        const nextDate = new Date(currentYear.value, currentMonth.value + 1, i)
        dates.push({
            day: i,
            full: nextDate.toISOString().slice(0, 10),
            isCurrentMonth: false,
        })
    }
    
    return dates
})

const prevMonth = () => {
    if (currentMonth.value === 0) {
        currentMonth.value = 11
        currentYear.value--
    } else {
        currentMonth.value--
    }
}

const nextMonth = () => {
    if (currentMonth.value === 11) {
        currentMonth.value = 0
        currentYear.value++
    } else {
        currentMonth.value++
    }
}

const selectDate = (date) => {
    if (!date.isCurrentMonth) return
    selectedDate.value = date.full
    calendarOpen.value = false
}

// Inisialisasi tanggal dengan hari ini saat komponen dimuat
onMounted(() => {
    selectedDate.value = today.toISOString().slice(0, 10)
})


// ----------------------------------------------------
// FUNGSI UTAMA: LOAD DATA DARI LARAVEL
// ----------------------------------------------------

const loadAbsensi = async () => {
    if (!selectedKelas.value || !selectedDate.value) {
        alert('Harap pilih Kelas dan Tanggal terlebih dahulu.')
        return
    }

    isLoaded.value = false
    siswaData.value = []
    absensiStats.value = {}

    // 1. Buat Query String
    const params = new URLSearchParams({
        kelas: selectedKelas.value,
        tanggal: selectedDate.value // Format YYYY-MM-DD
    }).toString()
    
    const endpoint = `/api/absensi-kelas?${params}`

    try {
        console.log(`📡 Memuat data dari: ${endpoint}`)
        const response = await $fetch(endpoint, {
            method: 'GET',
            headers: {
                'Accept': 'application/json' 
            }
        })
        
        if (response.success) {
            // 2. Isi Data Siswa dan Statistik
            siswaData.value = response.data 
            absensiStats.value = response.statistics
            isLoaded.value = true
        } else {
            alert(response.message || 'Gagal memuat data absensi.')
        }

    } catch (error) {
        console.error('❌ Error memuat absensi:', error)
        alert('Terjadi kesalahan koneksi atau server saat memuat data.')
        isLoaded.value = false
    }
}


// ----------------------------------------------------
// FUNGSI MANIPULASI DATA DI FRONTEND
// ----------------------------------------------------

// Mengubah Status Absensi Siswa di Tabel
const changeStatus = (index, status) => {
    siswaData.value[index].status = status
    // TODO: Perbarui statistik secara real-time di frontend
}

// Menyimpan Absensi yang Sudah Diubah (Fungsi Dummy)
const saveAbsensi = () => {
    // Di sini Anda akan mengirim seluruh siswaData.value yang sudah diubah 
    // kembali ke backend (misalnya ke POST /api/absensi-kelas/update-bulk)
    
    console.log('Absensi yang akan disimpan:', siswaData.value)
    alert('Logika penyimpanan absensi berhasil (simulasi). Implementasi API bulk update diperlukan.')
    // TODO: Implementasi $fetch POST ke endpoint update
}

const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    // Implementasi logout sebenarnya
    // navigateTo('/login')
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