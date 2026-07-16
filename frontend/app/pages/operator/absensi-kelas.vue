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

      <!-- Navigation Desktop (Absensi Kelas AKTIF) -->
      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <!-- 1. Dashboard -->
        <NuxtLink to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black">
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <!-- 2. Absensi Kelas (AKTIF) -->
        <NuxtLink to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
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

        <!-- 4. Data Siswa -->
        <NuxtLink to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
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

          <!-- Navigation Mobile -->
          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink to="/operator/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path
                  d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/operator/absensi-kelas" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold bg-[#DFF7FF] !text-[#0A1175] font-bold">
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
                <path
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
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
            <p class="text-sm lg:text-base text-gray-600">Kelola absensi siswa per kelas SMK Negeri 71 Jakarta</p>
          </div>

          <!-- Stats Cards Absensi (KLIK UNTUK MEMFILTER TABEL) -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa (Reset Filter) -->
            <div @click="filterByStatus('Semua')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Semua' ? 'bg-indigo-700 border-white ring-4 ring-indigo-400 scale-[1.02]' : 'bg-indigo-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <Icon name="lucide:filter" class="w-3.5 h-3.5" /> Total Siswa (Semua)
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.total_siswa || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:users" class="w-8 h-8" />
                </div>
              </div>
              <p class="text-xs font-medium text-indigo-100 italic">Klik untuk lihat semua siswa</p>
            </div>

            <!-- Hadir -->
            <div @click="filterByStatus('Hadir')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Hadir' ? 'bg-emerald-700 border-white ring-4 ring-emerald-400 scale-[1.02]' : 'bg-emerald-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <Icon name="lucide:check-circle" class="w-3.5 h-3.5" /> Hadir & Telat
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.hadir || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:check-circle" class="w-8 h-8" />
                </div>
              </div>
              <p class="text-xs font-medium text-emerald-100 italic">Klik untuk rincian siswa hadir</p>
            </div>

            <!-- Sakit -->
            <div @click="filterByStatus('Sakit')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Sakit' ? 'bg-amber-600 border-white ring-4 ring-amber-300 scale-[1.02]' : 'bg-amber-500 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <Icon name="lucide:hospital" class="w-3.5 h-3.5" /> Sakit
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.sakit || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:hospital" class="w-8 h-8" />
                </div>
              </div>
              <p class="text-xs font-medium text-amber-100 italic">Klik untuk rincian siswa sakit</p>
            </div>

            <!-- Izin -->
            <div @click="filterByStatus('Izin')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Izin' ? 'bg-blue-700 border-white ring-4 ring-blue-400 scale-[1.02]' : 'bg-blue-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <Icon name="lucide:file-text" class="w-3.5 h-3.5" /> Izin
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.izin || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:file-text" class="w-8 h-8" />
                </div>
              </div>
              <p class="text-xs font-medium text-blue-100 italic">Klik untuk rincian siswa izin</p>
            </div>

            <!-- Alpha / BA -->
            <div @click="filterByStatus('Alpha')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Alpha' ? 'bg-red-700 border-white ring-4 ring-red-400 scale-[1.02]' : 'bg-red-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <Icon name="lucide:user-x" class="w-3.5 h-3.5" /> Belum Absen / Alpha
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.alpha || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <Icon name="lucide:user-x" class="w-8 h-8" />
                </div>
              </div>
              <p class="text-xs font-medium text-red-100 italic">Klik untuk rincian siswa alpha</p>
            </div>
          </div>

          <!-- Filter Section -->
          <div class="bg-white rounded-3xl shadow-xl p-5 lg:p-6 mb-8 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
              </svg>
              Filter Absensi Kelas
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
              <!-- Pilih Jurusan -->
              <div class="relative">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jurusan</label>
                <button @click="toggleJurusanDropdown"
                  class="w-full bg-gray-50 hover:bg-blue-50 text-gray-800 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-200">
                  <span>{{ selectedJurusanLabel }}</span>
                  <Icon name="lucide:chevron-down" class="w-5 h-5 transition-transform" :class="jurusanDropdownOpen ? 'rotate-180' : ''" />
                </button>
                <div v-if="jurusanDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="jurusan in jurusanList" :key="jurusan" @click="selectJurusan(jurusan)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b last:border-b-0">
                    {{ jurusan }}
                  </button>
                </div>
              </div>

              <!-- Pilih Kelas -->
              <div class="relative">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kelas</label>
                <button @click="toggleKelasDropdown"
                  class="w-full bg-gray-50 hover:bg-blue-50 text-gray-800 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-200"
                  :class="{ 'opacity-50 cursor-not-allowed': !selectedJurusan }">
                  <span>{{ selectedKelasLabel }}</span>
                  <Icon name="lucide:chevron-down" class="w-5 h-5 transition-transform" :class="kelasDropdownOpen ? 'rotate-180' : ''" />
                </button>
                <div v-if="kelasDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="kelas in filteredKelasList" :key="kelas" @click="selectKelas(kelas)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b last:border-b-0">
                    {{ kelas }}
                  </button>
                  <p v-if="!filteredKelasList.length" class="px-4 py-3 text-xs text-gray-400">
                    Pilih jurusan terlebih dahulu
                  </p>
                </div>
              </div>

              <!-- Pilih Tanggal -->
              <div class="relative">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal</label>
                <button @click="toggleCalendar"
                  class="w-full bg-gray-50 hover:bg-blue-50 text-gray-800 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-200">
                  <span>{{ selectedDateLabel }}</span>
                  <Icon name="lucide:calendar" class="w-5 h-5 text-gray-500" />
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



            </div>
          </div>

          <!-- Absensi Table Section -->
          <div v-if="isLoaded" class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 mb-8">
            <div class="p-5 border-b border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
              <div>
                <h3 class="text-lg font-bold text-gray-800">Data Absensi {{ selectedKelas }} - {{ selectedDateLabel }}</h3>
              </div>
              <div class="flex items-center gap-2">
                <span v-if="statusFilter !== 'Semua'" class="px-3 py-1 bg-indigo-100 text-[#0A1175] text-xs font-bold rounded-full border border-indigo-200">
                  Filter: {{ statusFilter }}
                </span>
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full border border-blue-200">
                  {{ filteredSiswaData.length }} Siswa
                </span>
              </div>
            </div>

            <div v-if="filteredSiswaData.length > 0" class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">No</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">NIS</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Nama Siswa</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Jam Masuk</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Jam Keluar</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Status Kehadiran</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="(siswa, index) in filteredSiswaData" :key="siswa.id || index"
                    class="hover:bg-blue-50/30 transition-all">
                    <td class="py-4 px-5 text-gray-500 font-medium text-center">
                      {{ index + 1 }}
                    </td>
                    <td class="py-4 px-5 text-gray-600 font-medium">
                      {{ siswa.nis }}
                    </td>
                    <td class="py-4 px-5 font-bold text-gray-800">
                      {{ siswa.nama }}
                    </td>
                    <td class="py-4 px-5 text-center text-gray-600 font-medium">
                      {{ siswa.waktu_absen !== '-' ? siswa.waktu_absen : '--:--:--' }}
                    </td>
                    <td class="py-4 px-5 text-center text-gray-600 font-medium">
                      {{ siswa.jamKeluar && siswa.jamKeluar !== '-' ? siswa.jamKeluar : '--:--:--' }}
                    </td>
                    <td class="py-4 px-5 text-center">
                      <span v-if="siswa.status === 'Hadir' || siswa.status === 'hadir'" class="px-3 py-1 rounded-full text-xs font-bold border inline-block bg-green-100 text-green-700 border-green-200 min-w-[90px]">
                        Hadir
                      </span>
                      <span v-else-if="siswa.status === 'Telat' || siswa.status === 'telat' || siswa.status === 'Terlambat' || siswa.status === 'terlambat'" class="px-3 py-1 rounded-full text-xs font-bold border inline-block bg-purple-100 text-purple-700 border-purple-200 min-w-[90px]">
                        Terlambat
                      </span>
                      <span v-else-if="siswa.status === 'Sakit' || siswa.status === 'sakit'" class="px-3 py-1 rounded-full text-xs font-bold border inline-block bg-yellow-100 text-yellow-700 border-yellow-200 min-w-[90px]">
                        Sakit
                      </span>
                      <span v-else-if="siswa.status === 'Izin' || siswa.status === 'izin'" class="px-3 py-1 rounded-full text-xs font-bold border inline-block bg-blue-100 text-blue-700 border-blue-200 min-w-[90px]">
                        Izin
                      </span>
                      <span v-else-if="siswa.status === 'Alpha' || siswa.status === 'alpha'" class="px-3 py-1 rounded-full text-xs font-bold border inline-block bg-red-100 text-red-700 border-red-200 min-w-[90px]">
                        Alpha
                      </span>
                      <span v-else class="px-3 py-1 rounded-full text-xs font-bold border inline-block bg-gray-100 text-gray-500 border-gray-300 min-w-[90px]">
                        Belum Absen
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- EMPTY STATE KHUSUS JIKA FILTER KOSONG (PESAN MEMBANGGAKAN) -->
            <div v-else class="p-12 lg:p-20 text-center bg-gradient-to-b from-white to-blue-50/50">
              <div class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center"
                :class="{
                  'bg-emerald-100 text-emerald-600': statusFilter === 'Sakit' || statusFilter === 'Izin' || statusFilter === 'Alpha',
                  'bg-blue-100 text-blue-600': statusFilter === 'Hadir' || statusFilter === 'Semua'
                }">
                <Icon v-if="statusFilter === 'Sakit'" name="lucide:heart-pulse" class="w-10 h-10" />
                <Icon v-else-if="statusFilter === 'Izin'" name="lucide:award" class="w-10 h-10" />
                <Icon v-else-if="statusFilter === 'Alpha'" name="lucide:shield-check" class="w-10 h-10" />
                <Icon v-else name="lucide:info" class="w-10 h-10" />
              </div>

              <h4 class="text-2xl font-black text-[#0A1175] mb-3">
                <span v-if="statusFilter === 'Sakit'">Alhamdulillah, Siswa/i Sehat Semua!</span>
                <span v-else-if="statusFilter === 'Izin'">Semangat Belajar Maksimal!</span>
                <span v-else-if="statusFilter === 'Alpha'">Disiplin Tanpa Cela!</span>
                <span v-else>Belum Ada Catatan Kehadiran</span>
              </h4>

              <p class="text-lg font-medium text-gray-700 max-w-xl mx-auto leading-relaxed">
                <span v-if="statusFilter === 'Sakit'">
                  Alhamdulillah! Seluruh siswa/i SMK Negeri 71 Jakarta dalam keadaan sehat walafiat. Tidak ada satupun yang tercatat sakit pada hari ini.
                </span>
                <span v-else-if="statusFilter === 'Izin'">
                  Hebat! Seluruh siswa/i SMK Negeri 71 Jakarta hadir dan berpartisipasi penuh dalam kegiatan pembelajaran. Tidak ada siswa yang mengajukan izin.
                </span>
                <span v-else-if="statusFilter === 'Alpha'">
                  Luar Biasa! Komitmen kedisiplinan industri ditunjukkan oleh seluruh siswa/i SMK Negeri 71 Jakarta. Angka ketidakhadiran tanpa keterangan (Alpha) nol bersih!
                </span>
                <span v-else>
                  Belum ada siswa yang tercatat dalam kategori <strong>{{ statusFilter }}</strong> untuk kelas ini pada tanggal yang Anda pilih.
                </span>
              </p>

              <button @click="statusFilter = 'Semua'" class="mt-8 px-6 py-3 bg-[#0A1175] hover:bg-[#152490] text-white font-bold rounded-xl shadow-md transition-all text-sm flex items-center gap-2 mx-auto">
                <Icon name="lucide:rotate-ccw" class="w-4 h-4" /> Kembalikan ke Tampilan Semua Siswa
              </button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="bg-white rounded-2xl shadow-lg border border-gray-100 p-12 lg:p-20 text-center">
            <Icon name="lucide:calendar" class="w-24 h-24 mx-auto mb-8 text-gray-200" />
            <h3 class="text-2xl font-black text-[#0A1175] mb-4">Belum Ada Data Absensi</h3>
            <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">Pilih jurusan, kelas, dan tanggal terlebih dahulu,
              kemudian klik "Muat Data Absensi" untuk memulai proses absensi</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
              <button
                class="bg-[#0A1175] hover:bg-[#152490] text-white font-bold py-4 px-8 rounded-xl shadow-md transition-all text-lg">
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
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'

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
const jurusanList = ['Animasi', 'DKV', 'RPL']
const kelasByJurusan = {
  Animasi: ['X ANM 1', 'X ANM 2', 'XI ANM 1', 'XI ANM 2', 'XII ANM 1', 'XII ANM 2'],
  DKV: ['X DKV 1', 'X DKV 2', 'XI DKV 1', 'XI DKV 2', 'XII DKV 1', 'XII DKV 2'],
  RPL: ['X RPL 1', 'X RPL 2', 'XI RPL 1', 'XI RPL 2', 'XII RPL 1', 'XII RPL 2']
}

// Data Absensi yang akan diisi dari API
const siswaData = ref([])
const statusFilter = ref('Semua')

const filteredSiswaData = computed(() => {
    if (!siswaData.value) return []
    if (statusFilter.value === 'Semua') return siswaData.value

    return siswaData.value.filter(siswa => {
        const st = (siswa.status || '').toLowerCase().trim()
        if (statusFilter.value === 'Hadir') return st === 'hadir' || st === 'telat' || st === 'terlambat'
        if (statusFilter.value === 'Sakit') return st === 'sakit'
        if (statusFilter.value === 'Izin') return st === 'izin'
        if (statusFilter.value === 'Alpha') return st === 'alpha' || st === 'ba' || st === 'belum absen'
        return true
    })
})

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
// ----------------------------------------------------
// FUNGSI UTAMA: LOAD DATA DARI LARAVEL
// ----------------------------------------------------

const loadAbsensi = async (isSilent = false) => {
    if (!selectedKelas.value || !selectedDate.value) {
        if (!isSilent) alert('Harap pilih Kelas dan Tanggal terlebih dahulu.')
        return
    }

    if (!isSilent) {
        isLoaded.value = false
        siswaData.value = []
        absensiStats.value = {}
        statusFilter.value = 'Semua'
    }

    // 1. Buat Query String
    const params = new URLSearchParams({
        kelas: selectedKelas.value,
        tanggal: selectedDate.value // Format YYYY-MM-DD
    }).toString()
    
    const endpoint = `/api/absensi-kelas?${params}`

    try {
        if (!isSilent) console.log(`📡 Memuat data dari: ${endpoint}`)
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
            if (!isSilent) alert(response.message || 'Gagal memuat data absensi.')
        }

    } catch (error) {
        console.error('❌ Error memuat absensi:', error)
        if (!isSilent) alert('Terjadi kesalahan koneksi atau server saat memuat data.')
        if (!isSilent) isLoaded.value = false
    }
}

// Polling interval untuk update data otomatis secara senyap
let pollInterval = null

const filterByStatus = (status) => {
    if (!isLoaded.value) {
        alert('Data kelas belum dimuat. Sistem sedang memuat otomatis atau silakan pilih kelas dan klik "Muat Data Absensi".')
        return
    }
    statusFilter.value = status
}

onMounted(() => {
    selectedDate.value = today.toISOString().slice(0, 10)
    
    // Otomatis pilih kelas X RPL 1 sebagai default saat pertama kali dibuka
    selectedJurusan.value = 'RPL'
    selectedKelas.value = 'X RPL 1'
    loadAbsensi(false)
    
    pollInterval = setInterval(() => {
        if (isLoaded.value && selectedKelas.value && selectedDate.value) {
            loadAbsensi(true) // Silent reload
        }
    }, 5000)
})

onUnmounted(() => {
    if (pollInterval) clearInterval(pollInterval)
})

watch([selectedKelas, selectedDate], () => {
    if (selectedKelas.value && selectedDate.value) {
        loadAbsensi()
    }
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