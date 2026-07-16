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
          to="/guru_piket/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:layout-dashboard" class="w-6 h-6 flex-shrink-0" />
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink
          to="/guru_piket/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:calendar" class="w-6 h-6 flex-shrink-0" />
          <span>Absensi Siswa</span>
        </NuxtLink>

        <NuxtLink
          to="/guru_piket/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:qr-code" class="w-6 h-6 flex-shrink-0" />
          <span>Generate QR Code</span>
        </NuxtLink>

        <NuxtLink
          to="/guru_piket/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:file-text" class="w-6 h-6 flex-shrink-0" />
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/izin-keluar"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:log-out" class="w-6 h-6 flex-shrink-0 rotate-180" />
          <span>Izin Keluar</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/mode-telat"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <Icon name="lucide:zap" class="w-6 h-6 flex-shrink-0" />
          <span>Mode Telat</span>
        </NuxtLink>

        <NuxtLink 
          to="/guru_piket/statistik"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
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

    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- Navbar -->
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Absensi Siswa</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Guru Piket</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/guru-piket.png" alt="Guru Piket" class="w-full h-full object-cover"/>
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
            <NuxtLink to="/guru_piket/dashboard" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:layout-dashboard" class="w-5 h-5 flex-shrink-0" />
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/absensi-siswa" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:calendar" class="w-5 h-5 flex-shrink-0" />
              <span>Absensi Siswa</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/generate-qr" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:qr-code" class="w-5 h-5 flex-shrink-0" />
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/laporan" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:file-text" class="w-5 h-5 flex-shrink-0" />
              <span>Laporan</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/izin-keluar" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:log-out" class="w-5 h-5 flex-shrink-0 rotate-180" />
              <span>Izin Keluar</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/mode-telat" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:zap" class="w-5 h-5 flex-shrink-0" />
              <span>Mode Telat</span>
            </NuxtLink>

            <NuxtLink to="/guru_piket/statistik" @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold">
              <Icon name="lucide:bar-chart-3" class="w-5 h-5 flex-shrink-0" />
              <span>Statistik Kehadiran</span>
            </NuxtLink>
          </nav>
        </div>

        <div class="px-4 pb-7">
          <button @click="handleLogout"
            class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all text-base">
            <Icon name="lucide:log-out" class="w-5 h-5" />
            Logout
          </button>
        </div>
      </aside>

      <!-- Content Area -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Data Absensi Siswa</h2>
            <p class="text-sm lg:text-base text-gray-600">
              Silahkan Pilih Jurusan, Kelas, Tanggal/Bulan/Tahun Terlebih Dahulu
            </p>
          </div>

          <!-- Stats Cards Absensi (KLIK UNTUK MEMFILTER TABEL) -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa -->
            <div @click="filterByStatus('Semua')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Semua' ? 'bg-indigo-700 border-white ring-4 ring-indigo-400 scale-[1.02]' : 'bg-indigo-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <Icon name="lucide:filter" class="w-3.5 h-3.5" /> Total Siswa (Semua)
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.total_siswa || siswaData.length || 0 }}</h3>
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
          <div class="bg-white rounded-3xl shadow-xl p-5 lg:p-6 mb-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
              </svg>
              Filter Pencarian
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
              <!-- Pilih Jurusan -->
              <div class="relative">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jurusan</label>
                <button
                  @click="toggleJurusanDropdown"
                  class="w-full bg-gray-50 hover:bg-blue-50 text-gray-800 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-200"
                >
                  <span>{{ selectedJurusan || 'Pilih Jurusan' }}</span>
                  <svg class="w-5 h-5 transition-transform" :class="jurusanDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div v-if="jurusanDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden">
                  <button v-for="jurusan in jurusanList" :key="jurusan" @click="selectJurusan(jurusan)" class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b last:border-b-0">{{ jurusan }}</button>
                </div>
              </div>

              <!-- Pilih Kelas -->
              <div class="relative">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kelas</label>
                <button
                  @click="toggleKelasDropdown"
                  class="w-full bg-gray-50 hover:bg-blue-50 text-gray-800 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-200"
                  :class="{ 'opacity-50 cursor-not-allowed': !selectedJurusan }"
                >
                  <span>{{ selectedKelas || 'Pilih Kelas' }}</span>
                  <svg class="w-5 h-5 transition-transform" :class="kelasDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div v-if="kelasDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto">
                  <button v-for="kelas in filteredKelasList" :key="kelas" @click="selectKelas(kelas)" class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-bold border-b last:border-b-0">{{ kelas }}</button>
                  <p v-if="!filteredKelasList.length && selectedJurusan" class="px-4 py-3 text-xs text-gray-400">Tidak ada kelas</p>
                </div>
              </div>

              <!-- Pilih Tanggal -->
              <div class="relative">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal</label>
                <button
                  @click="toggleCalendar"
                  class="w-full bg-gray-50 hover:bg-blue-50 text-gray-800 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-200"
                >
                  <span>{{ selectedDate || 'Pilih Tanggal' }}</span>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                </button>
                <div
                  v-if="calendarOpen"
                  class="absolute z-50 mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-4 w-80"
                >
                  <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth" class="p-2 hover:bg-gray-100 rounded-lg">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7"/>
                      </svg>
                    </button>
                    <span class="font-bold text-gray-800">{{ currentMonthYear }}</span>
                    <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded-lg">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5l7 7-7 7"/>
                      </svg>
                    </button>
                  </div>
                  <div class="grid grid-cols-7 gap-1 text-center text-sm">
                    <div
                      v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']"
                      :key="day"
                      class="font-semibold text-gray-600 py-2"
                    >
                      {{ day }}
                    </div>
                    <button
                      v-for="date in calendarDates"
                      :key="date.full"
                      @click="selectDate(date)"
                      :class="[
                        'py-2 rounded-lg transition-all',
                        date.isToday ? 'bg-blue-500 text-white hover:bg-blue-600' : 'hover:bg-blue-100',
                        !date.isCurrentMonth ? 'text-gray-300 cursor-default hover:bg-transparent' : 'text-gray-700 cursor-pointer'
                      ]"
                    >
                      {{ date.day }}
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div class="flex justify-end gap-3">
               <button
                @click="exportPdf"
                class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-md flex items-center gap-2"
                :disabled="!isFiltered"
                :class="{ 'opacity-50 cursor-not-allowed': !isFiltered }"
              >
                <Icon name="lucide:file-down" class="w-5 h-5" />
                PDF
              </button>
            </div>
          </div>

          <!-- Table Section -->
          <!-- Table Section -->
          <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="p-5 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
              <h3 class="text-lg font-bold text-gray-800">Daftar Kehadiran Siswa</h3>
              <span v-if="isFiltered" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full border border-blue-200">{{ filteredSiswaData.length }} Siswa</span>
            </div>
            
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">No</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">NIS</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Nama Siswa</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Kelas</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Jurusan</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Status</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Jam Masuk</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Jam Keluar</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Keterangan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-if="isLoading" class="border-b">
                    <td colspan="9" class="text-center py-10 text-gray-500 font-bold">Memuat data...</td>
                  </tr>
                  <tr v-else-if="!isFiltered" class="border-b">
                    <td colspan="9" class="text-center py-8 text-gray-500">
                      <Icon name="lucide:file-search" class="w-16 h-16 mx-auto mb-3 text-gray-300" />
                      <p class="text-lg font-semibold">Belum ada data yang ditampilkan</p>
                      <p class="text-sm">Silahkan pilih filter terlebih dahulu</p>
                    </td>
                  </tr>
                  <tr v-else-if="filteredSiswaData.length === 0" class="border-b">
                    <td colspan="9" class="p-12 lg:p-20 text-center bg-gradient-to-b from-white to-blue-50/50">
                      <div class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center bg-blue-100 text-blue-600">
                        <Icon name="lucide:award" class="w-10 h-10" />
                      </div>
                      <h4 class="text-2xl font-black text-[#0A1175] mb-3">
                        <span v-if="statusFilter === 'Sakit'">Alhamdulillah, Siswa/i Sehat Semua!</span>
                        <span v-else-if="statusFilter === 'Izin'">Semangat Belajar Maksimal!</span>
                        <span v-else-if="statusFilter === 'Alpha'">Disiplin Tanpa Cela!</span>
                        <span v-else>Tidak Ada Data Siswa</span>
                      </h4>
                      <p class="text-lg font-medium text-gray-700 max-w-xl mx-auto leading-relaxed">
                        <span v-if="statusFilter === 'Sakit'">Alhamdulillah! Seluruh siswa/i di kelas ini dalam keadaan sehat walafiat. Tidak ada satupun yang tercatat sakit.</span>
                        <span v-else-if="statusFilter === 'Izin'">Hebat! Seluruh siswa/i di kelas ini berpartisipasi penuh dalam kegiatan pembelajaran. Tidak ada siswa yang mengajukan izin.</span>
                        <span v-else-if="statusFilter === 'Alpha'">Luar Biasa! Komitmen kedisiplinan industri ditunjukkan oleh seluruh siswa/i. Angka ketidakhadiran tanpa keterangan (Alpha) nol bersih!</span>
                        <span v-else>Tidak ada siswa yang cocok dengan kriteria filter saat ini.</span>
                      </p>
                      <button @click="statusFilter = 'Semua'" class="mt-8 px-6 py-3 bg-[#0A1175] hover:bg-[#152490] text-white font-bold rounded-xl shadow-md transition-all text-sm inline-flex items-center gap-2 mx-auto">
                        <Icon name="lucide:rotate-ccw" class="w-4 h-4" /> Reset Tampilan
                      </button>
                    </td>
                  </tr>
                  <tr
                    v-for="(siswa, index) in filteredSiswaData"
                    :key="index"
                    class="hover:bg-blue-50/30 transition-all"
                  >
                    <td class="py-4 px-5 text-gray-500 font-medium">{{ index + 1 }}</td>
                    <td class="py-4 px-5 text-gray-600 font-medium">{{ siswa.nis }}</td>
                    <td class="py-4 px-5 font-bold text-gray-800">{{ siswa.nama }}</td>
                    <td class="py-4 px-5 text-gray-800">{{ siswa.kelas }}</td>
                    <td class="py-4 px-5 text-gray-600">{{ siswa.jurusan || '-' }}</td>
                    <td class="py-4 px-5 text-center">
                      <span
                        :class="[
                          'px-3 py-1 rounded-full text-xs font-bold border inline-block',
                          siswa.status === 'Hadir'
                            ? 'bg-green-100 text-green-700 border-green-200'
                            : siswa.status === 'Sakit'
                            ? 'bg-yellow-100 text-yellow-700 border-yellow-200'
                            : siswa.status === 'Izin'
                            ? 'bg-blue-100 text-blue-700 border-blue-200'
                            : (siswa.status === 'Telat' || siswa.status === 'telat' || siswa.status === 'Terlambat' || siswa.status === 'terlambat')
                            ? 'bg-purple-100 text-purple-700 border-purple-200'
                            : siswa.status === 'Belum Absen' || siswa.status === 'BA'
                            ? 'bg-gray-100 text-gray-500 border-gray-300'
                            : 'bg-red-100 text-red-700 border-red-200'
                        ]"
                      >
                        {{ siswa.status }}
                      </span>
                    </td>
                    <td class="py-4 px-5 text-center text-gray-600 font-medium">{{ siswa.waktu_absen || '-' }}</td>
                    <td class="py-4 px-5 text-center text-gray-600 font-medium">{{ siswa.jamKeluar && siswa.jamKeluar !== '-' ? siswa.jamKeluar : '-' }}</td>
                    <td class="py-4 px-5 text-center text-gray-600 text-xs italic max-w-[200px] truncate">{{ siswa.keterangan || '-' }}</td>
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
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'

const mobileMenuOpen = ref(false)
const jurusanDropdownOpen = ref(false)
const kelasDropdownOpen = ref(false)
const calendarOpen = ref(false)

const selectedJurusan = ref('')
const selectedKelas = ref('')
const selectedDate = ref(new Date().toISOString().split('T')[0])
const isFiltered = ref(false)
const isLoading = ref(false)

const jurusanList = ['Animasi', 'DKV', 'RPL']

// kelas dipisah per-jurusan
const kelasMap = {
  RPL: ['X RPL 1', 'X RPL 2', 'XI RPL 1', 'XI RPL 2', 'XII RPL 1', 'XII RPL 2'],
  Animasi: ['X ANIM 1', 'X ANIM 2', 'XI ANIM 1', 'XI ANIM 2', 'XII ANIM 1', 'XII ANIM 2'],
  DKV: ['X DKV 1', 'X DKV 2', 'XI DKV 1', 'XI DKV 2', 'XII DKV 1', 'XII DKV 2']
}

const currentMonth = ref(new Date().getMonth())
const currentYear = ref(new Date().getFullYear())

const siswaData = ref([])
const statusFilter = ref('Semua')
const absensiStats = ref({
  total_siswa: 0,
  hadir: 0,
  sakit: 0,
  izin: 0,
  telat: 0,
  alpha: 0
})

const filterByStatus = (status) => {
  if (!isFiltered.value && !siswaData.value.length) {
    alert('Harap pilih jurusan dan kelas terlebih dahulu!')
    return
  }
  statusFilter.value = status
}

const filteredSiswaData = computed(() => {
  if (!siswaData.value) return []
  if (statusFilter.value === 'Semua') return siswaData.value
  return siswaData.value.filter(s => {
    const st = (s.status || '').toLowerCase()
    if (statusFilter.value === 'Hadir') return st === 'hadir' || st === 'telat' || st === 'terlambat'
    if (statusFilter.value === 'Sakit') return st === 'sakit'
    if (statusFilter.value === 'Izin') return st === 'izin'
    if (statusFilter.value === 'Alpha') return st === 'alpha' || st === 'ba' || st === 'belum absen'
    return true
  })
})

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const toggleJurusanDropdown = () => {
  jurusanDropdownOpen.value = !jurusanDropdownOpen.value
  kelasDropdownOpen.value = false
  calendarOpen.value = false
}

const toggleKelasDropdown = () => {
  if (!selectedJurusan.value) {
    alert('Pilih jurusan terlebih dahulu!')
    return
  }
  kelasDropdownOpen.value = !kelasDropdownOpen.value
  jurusanDropdownOpen.value = false
  calendarOpen.value = false
}

const toggleCalendar = () => {
  calendarOpen.value = !calendarOpen.value
  jurusanDropdownOpen.value = false
  kelasDropdownOpen.value = false
}

const selectJurusan = (jurusan) => {
  selectedJurusan.value = jurusan
  selectedKelas.value = '' // reset kelas saat ganti jurusan
  jurusanDropdownOpen.value = false
}

const selectKelas = (kelas) => {
  selectedKelas.value = kelas
  kelasDropdownOpen.value = false
}

// computed: otomatis berubah ketika selectedJurusan berubah
const filteredKelasList = computed(() => {
  if (!selectedJurusan.value) return []
  return kelasMap[selectedJurusan.value] || []
})

const selectDate = (date) => {
  if (!date.isCurrentMonth) return
  selectedDate.value = date.full
  calendarOpen.value = false
}

const currentMonthYear = computed(() => {
  const months = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  ]
  return `${months[currentMonth.value]} ${currentYear.value}`
})

const calendarDates = computed(() => {
  const firstDay = new Date(currentYear.value, currentMonth.value, 1).getDay()
  const daysInMonth = new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
  const daysInPrevMonth = new Date(currentYear.value, currentMonth.value, 0).getDate()
  const dates = []
  const today = new Date()

  for (let i = firstDay - 1; i >= 0; i--) {
    const day = daysInPrevMonth - i
    dates.push({
      day,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${String(currentMonth.value).padStart(2, '0')}-${String(day).padStart(2, '0')}`,
      formatted: `${day}/${currentMonth.value}/${currentYear.value}`
    })
  }

  for (let i = 1; i <= daysInMonth; i++) {
    const isToday =
      today.getDate() === i &&
      today.getMonth() === currentMonth.value &&
      today.getFullYear() === currentYear.value
    dates.push({
      day: i,
      isCurrentMonth: true,
      isToday,
      full: `${currentYear.value}-${String(currentMonth.value + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`,
      formatted: `${i}/${currentMonth.value + 1}/${currentYear.value}`
    })
  }

  const remainingDays = 42 - dates.length
  for (let i = 1; i <= remainingDays; i++) {
    dates.push({
      day: i,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${String(currentMonth.value + 2).padStart(2, '0')}-${String(i).padStart(2, '0')}`,
      formatted: `${i}/${currentMonth.value + 2}/${currentYear.value}`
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

const applyFilter = async () => {
  if (!selectedKelas.value || !selectedDate.value) {
    alert('Harap pilih kelas dan tanggal terlebih dahulu.')
    return
  }

  isLoading.value = true
  try {
    const res = await fetch(`/api/presensi?kelas=${selectedKelas.value}&tanggal=${selectedDate.value}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    const result = await res.json()
    if (result.success) {
      siswaData.value = result.data
      if (result.statistics) {
        absensiStats.value = result.statistics
      }
      isFiltered.value = true
    } else {
      alert('Gagal: ' + result.message)
    }
  } catch (error) {
    console.error('Error:', error)
    alert('Terjadi kesalahan saat memuat data')
  } finally {
    isLoading.value = false
  }
}

const pollData = async () => {
  if (!selectedKelas.value || !selectedDate.value || !isFiltered.value) return
  try {
    const res = await fetch(`/api/presensi?kelas=${selectedKelas.value}&tanggal=${selectedDate.value}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    const result = await res.json()
    if (result.success) {
      siswaData.value = result.data
      if (result.statistics) {
        absensiStats.value = result.statistics
      }
    }
  } catch (error) {
    console.error('Silent poll error:', error)
  }
}

let timer = null
onMounted(() => {
  selectedJurusan.value = 'RPL'
  selectedKelas.value = 'X RPL 1'
  applyFilter()
  timer = setInterval(pollData, 5000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})

watch([selectedKelas, selectedDate], () => {
  if (selectedKelas.value && selectedDate.value) {
    applyFilter()
  }
})

const exportPdf = () => {
  if (!selectedKelas.value || !selectedDate.value) {
    alert('Harap pilih kelas dan tanggal terlebih dahulu.')
    return
  }
  
  const url = `${useRuntimeConfig().public.apiBase}/presensi/export-pdf?kelas=${selectedKelas.value}&tanggal=${selectedDate.value}`
  window.open(url, '_blank')
}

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
