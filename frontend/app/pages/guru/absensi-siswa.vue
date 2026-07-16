<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- Sidebar Desktop (FIXED POSITION) -->
    <aside class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40">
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
      <nav class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <button @click="toggleMobileMenu" class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg">
          <Icon name="lucide:menu" class="w-6 h-6" />
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Absensi Siswa</h1>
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
      <div v-if="mobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
      <aside :class="['fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full']">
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
        <div class="max-w-7xl mx-auto">
          <div class="mb-6 text-center sm:text-left">
            <h2 class="text-2xl lg:text-3xl font-black text-[#0A1175] mb-2">Data Kehadiran Kelas</h2>
            <p class="text-sm lg:text-base text-gray-700 font-medium">
              Silahkan Pilih Jurusan, Kelas, dan Tanggal untuk melihat absensi.
            </p>
          </div>

          <!-- Stats Cards Absensi (KLIK UNTUK MEMFILTER TABEL) -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa -->
            <div @click="filterByStatus('Semua')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', activeStatusFilter === 'Semua' ? 'bg-indigo-700 border-white ring-4 ring-indigo-400 scale-[1.02]' : 'bg-indigo-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 4h18l-7 9v7l-4 2v-9L3 4z"/></svg> Total Siswa (Semua)
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.total_siswa || siswaData.length || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
              </div>
              <p class="text-xs font-medium text-indigo-100 italic">Klik untuk lihat semua siswa</p>
            </div>

            <!-- Hadir -->
            <div @click="filterByStatus('Hadir')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', activeStatusFilter === 'Hadir' ? 'bg-emerald-700 border-white ring-4 ring-emerald-400 scale-[1.02]' : 'bg-emerald-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Hadir & Telat
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.hadir || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
              </div>
              <p class="text-xs font-medium text-emerald-100 italic">Klik untuk rincian siswa hadir</p>
            </div>

            <!-- Sakit -->
            <div @click="filterByStatus('Sakit')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', activeStatusFilter === 'Sakit' ? 'bg-amber-600 border-white ring-4 ring-amber-300 scale-[1.02]' : 'bg-amber-500 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg> Sakit
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.sakit || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
              </div>
              <p class="text-xs font-medium text-amber-100 italic">Klik untuk rincian siswa sakit</p>
            </div>

            <!-- Izin -->
            <div @click="filterByStatus('Izin')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', activeStatusFilter === 'Izin' ? 'bg-blue-700 border-white ring-4 ring-blue-400 scale-[1.02]' : 'bg-blue-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Izin
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.izin || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
              </div>
              <p class="text-xs font-medium text-blue-100 italic">Klik untuk rincian siswa izin</p>
            </div>

            <!-- Alpha / BA -->
            <div @click="filterByStatus('Alpha')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', activeStatusFilter === 'Alpha' ? 'bg-red-700 border-white ring-4 ring-red-400 scale-[1.02]' : 'bg-red-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/></svg> Belum Absen / Alpha
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.alpha || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/></svg>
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
                <div v-if="calendarOpen" class="absolute right-0 sm:left-0 z-50 mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-4 w-[280px] sm:w-80">
                  <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth" class="p-2 hover:bg-gray-100 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg></button>
                    <span class="font-bold text-gray-800">{{ currentMonthYear }}</span>
                    <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
                  </div>
                  <div class="grid grid-cols-7 gap-1 text-center text-xs sm:text-sm">
                    <div v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']" :key="day" class="font-bold text-gray-500 py-2">{{ day }}</div>
                    <button
                      v-for="date in calendarDates"
                      :key="date.full"
                      @click="selectDate(date)"
                      :class="['py-2 rounded-lg transition-all font-semibold', date.isToday ? 'bg-blue-600 text-white hover:bg-blue-700' : 'hover:bg-blue-100 text-gray-700', !date.isCurrentMonth ? 'text-gray-300 cursor-default hover:bg-transparent' : 'cursor-pointer']"
                    >
                      {{ date.day }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Table Section -->
          <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="p-5 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
              <h3 class="text-lg font-bold text-gray-800">Daftar Kehadiran Siswa</h3>
              <span v-if="isFiltered" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full border border-blue-200">{{ filteredSiswaData.length }} Siswa</span>
            </div>

            <!-- Mobile View (Cards) -->
            <div class="block sm:hidden">
              <div v-if="isLoading" class="p-8 text-center text-gray-500 font-bold">Memuat data...</div>
              <div v-else-if="!isFiltered" class="p-8 text-center text-gray-500">
                 <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                 <p class="font-semibold">Pilih filter terlebih dahulu</p>
              </div>
              <div v-else class="divide-y divide-gray-100">
                <div v-if="filteredSiswaData.length === 0" class="p-8 text-center bg-gradient-to-b from-white to-blue-50/50">
                  <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-xl">✓</div>
                  <h4 class="text-xl font-black text-[#0A1175] mb-2">
                    <span v-if="activeStatusFilter === 'Sakit'">Siswa/i Sehat Semua!</span>
                    <span v-else-if="activeStatusFilter === 'Izin'">Semangat Belajar Penuh!</span>
                    <span v-else-if="activeStatusFilter === 'Alpha'">Disiplin Tanpa Cacat!</span>
                    <span v-else>Tidak Ada Data</span>
                  </h4>
                  <p class="text-xs font-medium text-gray-600 mb-4">
                    Tidak ada siswa yang tercatat dengan status {{ activeStatusFilter }} hari ini.
                  </p>
                  <button @click="activeStatusFilter = 'Semua'" class="px-4 py-2 bg-[#0A1175] text-white font-bold rounded-lg text-xs">Reset Tampilan</button>
                </div>
                <div v-for="(siswa, index) in filteredSiswaData" :key="index" class="p-4 hover:bg-gray-50 transition-colors">
                  <div class="flex justify-between items-start mb-2">
                    <div class="flex items-start gap-3">
                      <div class="w-7 h-7 bg-blue-100 text-blue-800 rounded-full flex items-center justify-center font-bold text-xs mt-0.5 flex-shrink-0">
                        {{ siswa.no_absen }}
                      </div>
                      <div>
                        <p class="font-bold text-gray-800 leading-tight">{{ siswa.nama }}</p>
                        <p class="text-xs text-gray-500 font-medium mt-1">NIS: {{ siswa.nis }}</p>
                      </div>
                    </div>
                    <span :class="['px-2.5 py-1 rounded-full text-[10px] uppercase font-bold border ml-2 flex-shrink-0', 
                          siswa.status === 'Hadir' ? 'bg-green-100 text-green-700 border-green-200' : 
                          siswa.status === 'Sakit' ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : 
                          siswa.status === 'Izin' ? 'bg-blue-100 text-blue-700 border-blue-200' : 
                          (siswa.status === 'Telat' || siswa.status === 'Terlambat') ? 'bg-purple-100 text-purple-700 border-purple-200' : 
                          siswa.status === 'Alpha' ? 'bg-red-100 text-red-700 border-red-200' : 'bg-gray-100 text-gray-500 border-gray-300']">
                      {{ siswa.status }}
                    </span>
                  </div>
                  <div class="flex justify-between items-center text-xs text-gray-500 mt-2 pl-10">
                    <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ siswa.waktu_absen || '-' }}</span>
                    <span v-if="siswa.keterangan && siswa.keterangan !== '-'" class="italic truncate max-w-[150px] bg-gray-100 px-2 py-0.5 rounded border border-gray-200 text-gray-600">Ket: {{ siswa.keterangan }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Desktop View (Table) -->
            <div class="hidden sm:block overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">No</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">NIS</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Nama Siswa</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Status</th>
                    <th class="text-center py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Waktu</th>
                    <th class="text-left py-4 px-5 font-bold text-gray-600 uppercase text-xs tracking-wider">Keterangan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-if="isLoading">
                    <td colspan="6" class="text-center py-10 text-gray-500 font-bold">Memuat data absensi...</td>
                  </tr>
                  <tr v-else-if="!isFiltered">
                    <td colspan="6" class="text-center py-10 text-gray-500">
                      <p class="text-lg font-semibold">Belum ada data yang ditampilkan</p>
                      <p class="text-sm">Gunakan filter di atas untuk mencari absensi kelas tertentu.</p>
                    </td>
                  </tr>
                  <tr v-else-if="filteredSiswaData.length === 0">
                    <td colspan="6" class="p-12 lg:p-20 text-center bg-gradient-to-b from-white to-blue-50/50">
                      <div class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center bg-blue-100 text-blue-600">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                      </div>
                      <h4 class="text-2xl font-black text-[#0A1175] mb-3">
                        <span v-if="activeStatusFilter === 'Sakit'">Alhamdulillah, Siswa/i Sehat Semua!</span>
                        <span v-else-if="activeStatusFilter === 'Izin'">Semangat Belajar Maksimal!</span>
                        <span v-else-if="activeStatusFilter === 'Alpha'">Disiplin Tanpa Cela!</span>
                        <span v-else>Tidak Ada Data Siswa</span>
                      </h4>
                      <p class="text-lg font-medium text-gray-700 max-w-xl mx-auto leading-relaxed">
                        <span v-if="activeStatusFilter === 'Sakit'">Alhamdulillah! Seluruh siswa/i di kelas ini dalam keadaan sehat walafiat. Tidak ada satupun yang tercatat sakit.</span>
                        <span v-else-if="activeStatusFilter === 'Izin'">Hebat! Seluruh siswa/i di kelas ini berpartisipasi penuh dalam kegiatan pembelajaran. Tidak ada siswa yang mengajukan izin.</span>
                        <span v-else-if="activeStatusFilter === 'Alpha'">Luar Biasa! Komitmen kedisiplinan industri ditunjukkan oleh seluruh siswa/i. Angka ketidakhadiran tanpa keterangan (Alpha) nol bersih!</span>
                        <span v-else>Tidak ada siswa yang cocok dengan kriteria filter saat ini.</span>
                      </p>
                      <button @click="activeStatusFilter = 'Semua'" class="mt-8 px-6 py-3 bg-[#0A1175] hover:bg-[#152490] text-white font-bold rounded-xl shadow-md transition-all text-sm inline-flex items-center gap-2 mx-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Reset Tampilan
                      </button>
                    </td>
                  </tr>
                  <tr v-for="(siswa, index) in filteredSiswaData" :key="index" class="hover:bg-blue-50/30 transition-all">
                    <td class="py-4 px-5 text-gray-500 font-medium">{{ siswa.no_absen }}</td>
                    <td class="py-4 px-5 text-gray-600 font-medium">{{ siswa.nis }}</td>
                    <td class="py-4 px-5 font-bold text-gray-800">{{ siswa.nama }}</td>
                    <td class="py-4 px-5 text-center">
                      <span :class="['px-3 py-1 rounded-full text-xs font-bold border inline-block', 
                          siswa.status === 'Hadir' ? 'bg-green-100 text-green-700 border-green-200' : 
                          siswa.status === 'Sakit' ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : 
                          siswa.status === 'Izin' ? 'bg-blue-100 text-blue-700 border-blue-200' : 
                          (siswa.status === 'Telat' || siswa.status === 'Terlambat') ? 'bg-purple-100 text-purple-700 border-purple-200' : 
                          siswa.status === 'Alpha' ? 'bg-red-100 text-red-700 border-red-200' : 'bg-gray-100 text-gray-500 border-gray-300']">
                        {{ siswa.status }}
                      </span>
                    </td>
                    <td class="py-4 px-5 text-center text-gray-600 font-medium">{{ siswa.waktu_absen || '-' }}</td>
                    <td class="py-4 px-5 text-gray-600 text-xs italic">{{ siswa.keterangan || '-' }}</td>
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
import { useRouter } from 'vue-router'

const router = useRouter()
const mobileMenuOpen = ref(false)
const jurusanDropdownOpen = ref(false)
const kelasDropdownOpen = ref(false)
const calendarOpen = ref(false)

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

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
const userObj = ref(null)

const activeStatusFilter = ref('Semua')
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
  activeStatusFilter.value = status
}

const filteredSiswaData = computed(() => {
  if (!siswaData.value) return []
  if (activeStatusFilter.value === 'Semua') return siswaData.value
  return siswaData.value.filter(s => {
    const st = (s.status || '').toLowerCase()
    if (activeStatusFilter.value === 'Hadir') return st === 'hadir' || st === 'telat' || st === 'terlambat'
    if (activeStatusFilter.value === 'Sakit') return st === 'sakit'
    if (activeStatusFilter.value === 'Izin') return st === 'izin'
    if (activeStatusFilter.value === 'Alpha') return st === 'alpha' || st === 'ba' || st === 'belum absen'
    return true
  })
})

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
      siswaData.value = (result.data || []).map((s, idx) => ({ ...s, no_absen: idx + 1 }))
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
  selectedJurusan.value = 'RPL'
  selectedKelas.value = storedUser.kelas || 'XI RPL 2'
  applyFilter()
  timer = setInterval(pollData, 5000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})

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
  const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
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
      day, isCurrentMonth: false, isToday: false,
      full: `${currentYear.value}-${String(currentMonth.value).padStart(2, '0')}-${String(day).padStart(2, '0')}`,
    })
  }

  for (let i = 1; i <= daysInMonth; i++) {
    const isToday = today.getDate() === i && today.getMonth() === currentMonth.value && today.getFullYear() === currentYear.value
    dates.push({
      day: i, isCurrentMonth: true, isToday,
      full: `${currentYear.value}-${String(currentMonth.value + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`,
    })
  }

  const remainingDays = 42 - dates.length
  for (let i = 1; i <= remainingDays; i++) {
    dates.push({
      day: i, isCurrentMonth: false, isToday: false,
      full: `${currentYear.value}-${String(currentMonth.value + 2).padStart(2, '0')}-${String(i).padStart(2, '0')}`,
    })
  }

  return dates
})

const prevMonth = () => {
  if (currentMonth.value === 0) {
    currentMonth.value = 11; currentYear.value--
  } else {
    currentMonth.value--
  }
}

const nextMonth = () => {
  if (currentMonth.value === 11) {
    currentMonth.value = 0; currentYear.value++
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
      siswaData.value = (result.data || []).map((s, idx) => ({ ...s, no_absen: idx + 1 }))
      if (result.statistics) {
        absensiStats.value = result.statistics
      }
    } else {
      siswaData.value = []
    }
    isFiltered.value = true
  } catch (error) {
    console.error('Error filtering:', error)
    siswaData.value = []
    isFiltered.value = true
  } finally {
    isLoading.value = false
  }
}

watch([selectedKelas, selectedDate], () => {
  if (selectedKelas.value && selectedDate.value) {
    applyFilter()
  }
})

const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    router.push('/login/pilih')
  }
}
</script>

<style scoped>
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
