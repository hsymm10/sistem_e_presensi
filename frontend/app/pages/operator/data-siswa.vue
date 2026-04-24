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

      <!-- Navigation (Data Siswa AKTIF) -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <!-- 1. Dashboard -->
        <NuxtLink to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
          </svg>
          <span>Dashboard</span>
        </NuxtLink>

        <!-- 2. Absensi Kelas -->
        <NuxtLink to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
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

        <!-- 4. Data Siswa (AKTIF) -->
        <NuxtLink to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold">
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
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
            <path d="M12 2l3.09 6.26L22 9.27l-5 15.56-7.91-4.71L2 22.27l5-15.56L2 9.27l6.91-1.01L12 2z"/>
            <path d="M22 12h-4c0-4.41-3.59-8-8-8s-8 3.59-8 8h4c0-3.31 2.69-6 6-6s6 2.69 6 6h4z"/>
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

          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/operator/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/operator/absensi-kelas" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold">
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
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium bg-[#DFF7FF] text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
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

      <!-- Data Siswa Content -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Data Siswa</h2>
            <p class="text-sm lg:text-base text-gray-600">Kelola data siswa SMK N 71 Jakarta</p>
          </div>

          <!-- Stats Cards Siswa -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa -->
            <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Total Siswa</p>
                  <h3 class="text-3xl font-black">432</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Siswa RPL -->
            <div class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">RPL</p>
                  <h3 class="text-3xl font-black">152</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Siswa Animasi -->
            <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Animasi</p>
                  <h3 class="text-3xl font-black">128</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Siswa DKV -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">DKV</p>
                  <h3 class="text-3xl font-black">152</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Kelas Aktif -->
            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-3xl p-6 text-white shadow-2xl hover:scale-105 transition-all">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-sm opacity-90 mb-2">Kelas Aktif</p>
                  <h3 class="text-3xl font-black">24</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Filter Section -->
          <div class="bg-white rounded-3xl shadow-xl p-6 mb-8">
            <p class="text-sm text-gray-600 mb-6 font-medium">
              Silahkan pilih jurusan, kelas, dan tanggal terlebih dahulu
            </p>

            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-4">
              <!-- Pilih Jurusan -->
              <div class="relative">
                <button @click="toggleJurusanDropdown"
                  class="w-full flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl px-4 py-3 text-gray-700 font-medium hover:shadow-md transition-all">
                  <span>{{ selectedJurusanLabel }}</span>
                  <svg class="w-5 h-5 transition-transform" :class="jurusanDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <div v-if="jurusanDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="j in jurusanList" :key="j" @click="selectJurusan(j)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 text-gray-700 font-medium border-b border-gray-100 last:border-b-0 transition-colors">
                    {{ j }}
                  </button>
                </div>
              </div>

              <!-- Pilih Kelas -->
              <div class="relative">
                <button @click="toggleKelasDropdown"
                  class="w-full flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl px-4 py-3 text-gray-700 font-medium hover:shadow-md transition-all"
                  :disabled="!selectedJurusan">
                  <span>{{ selectedKelasLabel }}</span>
                  <svg class="w-5 h-5 transition-transform" :class="kelasDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <div v-if="kelasDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="kelas in filteredKelasList" :key="kelas" @click="selectKelas(kelas)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 text-gray-700 font-medium border-b border-gray-100 last:border-b-0 transition-colors">
                    {{ kelas }}
                  </button>
                  <p v-if="!filteredKelasList.length && selectedJurusan" class="px-4 py-3 text-xs text-gray-400">
                    Tidak ada kelas untuk jurusan ini
                  </p>
                </div>
              </div>

              <!-- Pilih Tanggal -->
              <div class="relative">
                <button @click="toggleCalendar"
                  class="w-full flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl px-4 py-3 text-gray-700 font-medium hover:shadow-md transition-all">
                  <span>{{ selectedDateLabel }}</span>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                  </svg>
                </button>

                <div v-if="calendarOpen" class="absolute z-50 mt-2 w-80 bg-white rounded-3xl shadow-2xl border border-gray-200 p-6">
                  <!-- Header bulan / tahun -->
                  <div class="flex items-center justify-between mb-4">
                    <button
                      @click="prevMonth"
                      class="p-2 hover:bg-gray-100 rounded-xl transition"
                    >
                      <svg
                        class="w-6 h-6 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                      >
                        <path d="M15 19l-7-7 7-7" />
                      </svg>
                    </button>
                    <div class="text-center">
                      <h3 class="font-bold text-lg text-gray-800">
                        {{ monthList[currentMonth] }}
                      </h3>
                      <p class="text-xs text-gray-500">
                        {{ currentYear }}
                      </p>
                    </div>
                    <button
                      @click="nextMonth"
                      class="p-2 hover:bg-gray-100 rounded-xl transition"
                    >
                      <svg
                        class="w-6 h-6 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                      >
                        <path d="M9 5l7 7-7 7" />
                      </svg>
                    </button>
                  </div>

                  <!-- Header hari -->
                  <div class="grid grid-cols-7 text-center text-xs font-semibold text-gray-500 mb-2">
                    <span v-for="d in dayNames" :key="d">
                      {{ d }}
                    </span>
                  </div>

                  <!-- Grid tanggal -->
                  <div class="grid grid-cols-7 gap-1 text-sm">
                    <button
                      v-for="date in calendarDates"
                      :key="date.full"
                      @click="selectDate(date)"
                      class="w-9 h-9 flex items-center justify-center rounded-full transition-all"
                      :class="[ 
                        !date.isCurrentMonth ? 'text-gray-300 cursor-default' : 'cursor-pointer',
                        date.isToday && date.isCurrentMonth ? 'border border-blue-500' : '',
                        date.selected ? 'bg-blue-600 text-white font-bold' : '',
                        !date.selected && date.isCurrentMonth && !date.isToday
                          ? 'text-gray-700 hover:bg-blue-50'
                          : ''
                      ]"
                    >
                      {{ date.day }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Filter Button -->
              <div class="flex items-end">
                <button
                  @click="applyFilter"
                  class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-6 rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all text-lg"
                >
                  <svg
                    class="w-5 h-5 inline mr-2"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path
                      d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                    />
                  </svg>
                  Filter Data
                </button>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <button @click="downloadPDF"
              class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white py-4 px-6 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all flex items-center justify-center gap-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Download PDF
            </button>

            <button @click="downloadExcel"
              class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white py-4 px-6 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all flex items-center justify-center gap-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Export Excel
            </button>

            <!-- CSV Import -->
            <div class="relative">
              <input type="file" accept=".csv" @change="handleCsvChange" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
              <button class="w-full bg-gradient-to-r from-purple-600 to-violet-600 hover:from-purple-700 hover:to-violet-700 text-white py-4 px-6 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all flex items-center justify-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                Import CSV
              </button>
            </div>

            <button @click="importCsv"
              class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white py-4 px-6 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all flex items-center justify-center gap-3"
              :disabled="!csvFile">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
              Proses Import
            </button>
          </div>

          <!-- Data Table -->
          <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
              <h3 class="text-2xl font-bold text-gray-800">Daftar Siswa</h3>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-700 to-blue-800 text-white">
                  <tr>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">No</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Foto</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">NIS</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Nama Siswa</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Jurusan</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Kelas</th>
                    <th class="px-8 py-5 text-left text-sm font-black uppercase tracking-wider">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-if="siswaData.length === 0" class="border-b">
                    <td colspan="7" class="text-center py-20 text-gray-500">
                      <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <p class="text-xl font-bold">Belum ada data</p>
                      <p class="text-sm mt-1">Pilih filter terlebih dahulu untuk melihat data siswa</p>
                    </td>
                  </tr>
                  <tr v-else v-for="(siswa, index) in siswaData" :key="siswa.id || index" 
                      class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200">
                    <td class="px-8 py-6 text-center">
                      <span class="text-lg font-bold text-gray-900">{{ index + 1 }}</span>
                    </td>
                    <td class="px-8 py-6">
                      <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                        {{ siswa.nama?.charAt(0) || 'S' }}
                      </div>
                    </td>
                    <td class="px-8 py-6">
                      <span class="font-mono bg-blue-100 text-blue-800 px-4 py-2 rounded-xl text-sm font-bold">{{ siswa.nis }}</span>
                    </td>
                    <td class="px-8 py-6">
                      <div>
                        <div class="text-lg font-bold text-gray-900">{{ siswa.nama }}</div>
                        <div class="text-sm text-gray-500 mt-1">Siswa Reguler</div>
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
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L9 21H5v-4L16.732 3.732z" />
                          </svg>
                        </button>
                        <button class="p-3 hover:bg-red-100 rounded-2xl text-red-600 hover:text-red-800 transition-all shadow-sm hover:shadow-md">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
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
const kelasList = [
  'X_RPL_1', 'X_RPL_2', 'XI_RPL_1', 'XI_RPL_2', 'XII_RPL_1', 'XII_RPL_2',
  'X_Animasi_1', 'X_Animasi_2', 'XI_Animasi_1', 'XI_Animasi_2', 'XII_Animasi_1', 'XII_Animasi_2',
  'X_DKV_1', 'X_DKV_2', 'XI_DKV_1', 'XI_DKV_2', 'XII_DKV_1', 'XII_DKV_2'
]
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
  return kelasList.filter(k => k.includes(selectedJurusan.value))
})

const toggleMobileMenu = () => { mobileMenuOpen.value = !mobileMenuOpen.value }

const toggleKelasDropdown = () => {
  if (!selectedJurusan.value) {
    alert('Pilih jurusan terlebih dahulu')
    return
  }
  kelasDropdownOpen.value = !kelasDropdownOpen.value
  jurusanDropdownOpen.value = false
  calendarOpen.value = false
}

const toggleJurusanDropdown = () => {
  jurusanDropdownOpen.value = !jurusanDropdownOpen.value
  kelasDropdownOpen.value = false
  calendarOpen.value = false
}

const toggleCalendar = () => {
  calendarOpen.value = !calendarOpen.value
  kelasDropdownOpen.value = false
  jurusanDropdownOpen.value = false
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

const fetchSiswa = async () => {
  // siswaData.value = [
  //   { id: 1, nis: '12345678', nama: 'Ahmad Rizky', jurusan: 'RPL', kelas: 'XII RPL 1' },
  //   { id: 2, nis: '12345679', nama: 'Siti Nurhaliza', jurusan: 'Animasi', kelas: 'XI Animasi 2' },
  //   { id: 3, nis: '12345680', nama: 'Budi Santoso', jurusan: 'DKV', kelas: 'X DKV 1' }
  // ]

  try {
    const { data } = await axios.get(useRuntimeConfig().public.apiBase + '/data-siswa')
    console.log(data.data);
    siswaData.value = data.data
  } catch (e) {
    console.error('error fetch guru', e)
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
  if (siswaData.value.length === 0) {
    alert('Tidak ada data untuk diunduh')
    return
  }
  alert('Fitur PDF download akan diimplementasikan')
}

const downloadExcel = () => {
  if (siswaData.value.length === 0) {
    alert('Tidak ada data untuk diunduh')
    return
  }
  alert('Fitur Excel download akan diimplementasikan')
}

const importCsv = async () => {
  if (!csvFile.value) {
    alert('Pilih file CSV/Excel dulu');
    return;
  }

  try {
    // 1. Membuat objek FormData
    const formData = new FormData();
    
    // 2. Menambahkan file ke FormData dengan key 'file'
    // Nama 'file' HARUS sesuai dengan nama field di validasi Laravel Anda!
    formData.append('file', csvFile.value); 

    // 3. Mengirim FormData ke API
    const response = await axios.post(
      apiBase + '/data-siswa/importCsv', // Ganti dengan URL Route yang benar
      formData,
      {
        // Penting: Konfigurasi header untuk pengiriman form data
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      }
    );

    // Sukses: Tampilkan pesan dari backend
    alert('Import berhasil! Pesan: ' + response.data.success); 
    console.log('Respons API:', response.data);

  } catch (error) {
    // Error: Tangani error, seperti validasi atau server error
    console.error('Error saat import file:', error);

    // Tampilkan pesan error spesifik jika ada
    if (error.response && error.response.data && error.response.data.message) {
      alert('Import Gagal! ' + error.response.data.message);
    } else {
      alert('Import Gagal. Cek console log untuk detail error.');
    }
  } finally {
    // Reset state file dan loading
    csvFile.value = null;
    // (Opsional) Muat ulang data siswa setelah import berhasil
    fetchSiswa(); 
  }
}

onMounted(() => {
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
