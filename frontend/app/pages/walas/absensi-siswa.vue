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
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"/>
          </svg>
          <span>Dashboard</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/absensi-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold relative z-20"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <path d="M16 2v4M8 2v4M3 10h18"/>
          </svg>
          <span>Absensi Siswa</span>
        </NuxtLink>
        
        <NuxtLink 
          to="/walas/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-bold"
          active-class="menu-active bg-[#DFF7FF] !text-[#0A1175] font-black"
        >
          <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
          </svg>
          <span>Laporan</span>
        </NuxtLink>
      </nav>
      
      <div class="px-5 pb-7">
        <button 
          @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
          </svg>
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
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Absensi Siswa</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">{{ user.name || 'Wali Kelas' }}</p>
            <p class="text-xs text-blue-600 font-bold">Wali Kelas {{ user.kelas || 'Belum Ditugaskan' }}</p>
          </div>
          <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600">
            <img src="/walas.png" alt="Wali Kelas" class="w-full h-full object-cover"/>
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
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg"/>
                <h1 class="text-white text-xl font-black">E-Presensi</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK Negeri 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>
          
          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink 
              to="/walas/dashboard" 
              @click="toggleMobileMenu"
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
              @click="toggleMobileMenu"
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
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-bold"
              active-class="bg-[#DFF7FF] !text-[#0A1175] font-bold"
            >
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z"/>
              </svg>
              <span>Laporan</span>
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
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Absensi Siswa</h2>
            <p class="text-sm lg:text-base text-gray-600">Input dan kelola absensi siswa kelas Anda</p>
          </div>

          <!-- Stats Cards Absensi (KLIK UNTUK MEMFILTER TABEL) -->
          <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Siswa -->
            <div @click="filterByStatus('Semua')"
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Semua' ? 'bg-indigo-700 border-white ring-4 ring-indigo-400 scale-[1.02]' : 'bg-indigo-600 border-transparent']">
              <div class="flex items-start justify-between mb-3">
                <div class="flex-1">
                  <p class="text-xs font-bold uppercase tracking-wider opacity-90 mb-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 4h18l-7 9v7l-4 2v-9L3 4z"/></svg> Total Siswa (Semua)
                  </p>
                  <h3 class="text-4xl font-black">{{ absensiStats.total_siswa || siswaList.length || 0 }}</h3>
                </div>
                <div class="bg-white/10 p-3 rounded-xl">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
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
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Sakit' ? 'bg-amber-600 border-white ring-4 ring-amber-300 scale-[1.02]' : 'bg-amber-500 border-transparent']">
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
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Izin' ? 'bg-blue-700 border-white ring-4 ring-blue-400 scale-[1.02]' : 'bg-blue-600 border-transparent']">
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
              :class="['rounded-2xl p-6 text-white shadow-lg hover:scale-105 transition-all cursor-pointer border-2', statusFilter === 'Alpha' ? 'bg-red-700 border-white ring-4 ring-red-400 scale-[1.02]' : 'bg-red-600 border-transparent']">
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

          <!-- Filter & Search Section -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6 mb-6">
            <div class="flex flex-col lg:flex-row gap-4 items-end">
              <!-- Pilih Tanggal -->
              <div class="relative flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                <button @click="toggleCalendar" class="w-full bg-white border border-gray-400 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all hover:bg-gray-50">
                  <span class="text-sm">{{ selectedDate || 'Hari/Bulan/Tahun' }}</span>
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                  </svg>
                </button>
                <!-- Calendar Modal -->
                <div v-if="calendarOpen" class="absolute z-50 mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-4 w-80">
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
                  <div class="grid grid-cols-7 gap-1 text-center text-sm mb-4">
                    <div v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']" :key="day" class="font-semibold text-gray-600 py-2 text-xs">
                      {{ day }}
                    </div>
                    <button v-for="date in calendarDates" :key="date.full"
                      @click="selectDate(date)"
                      :class="['py-2 rounded-lg hover:bg-blue-100 transition-all text-xs', date.isToday ? 'bg-blue-500 text-white hover:bg-blue-600' : 'text-gray-700', !date.isCurrentMonth ? 'text-gray-300' : '']">
                      {{ date.day }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Search Input -->
              <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cari</label>
                <input v-model="searchQuery" type="text" placeholder="Cari NIS/Nama Siswa..." class="w-full bg-white border border-gray-400 text-gray-700 font-semibold py-3 px-4 rounded-xl focus:outline-none focus:border-blue-500 transition-all text-sm"/>
              </div>

              <!-- Filter Button -->
              <button @click="applyFilter" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-xl transition-all">
                Filter
              </button>
            </div>

            <!-- Download Buttons -->
            <div class="flex gap-3 mt-4 flex-wrap">
              <button @click="downloadPDF" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"/>
                </svg>
                Download PDF
              </button>
            </div>
          </div>

          <!-- Attendance Table -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-bold text-gray-800">Daftar Siswa</h3>
              <div class="text-sm text-gray-600">
                Total: <span class="font-bold !text-[#0A1175]">{{ filteredSiswaList.length }}</span> Siswa
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-[#0A1175] text-white">
                    <th class="text-center py-3 px-3 font-bold rounded-tl-xl">No</th>
                    <th class="text-left py-3 px-3 font-bold">NIS</th>
                    <th class="text-left py-3 px-3 font-bold">Nama Siswa</th>
                    <th class="text-center py-3 px-3 font-bold">Status</th>
                    <th class="text-center py-3 px-3 font-bold">Jam Masuk</th>
                    <th class="text-center py-3 px-3 font-bold">Jam Keluar</th>
                    <th class="text-center py-3 px-3 font-bold">Keterangan</th>
                    <th class="text-center py-3 px-3 font-bold rounded-tr-xl">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="isLoading" class="border-b">
                    <td colspan="8" class="py-10 text-center text-gray-500 font-bold">Memuat data siswa...</td>
                  </tr>
                  <tr v-else-if="filteredSiswaList.length === 0" class="border-b">
                    <td colspan="8" class="p-12 lg:p-20 text-center bg-gradient-to-b from-white to-blue-50/50">
                      <div class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center bg-blue-100 text-blue-600">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                      </div>
                      <h4 class="text-2xl font-black text-[#0A1175] mb-3">
                        <span v-if="statusFilter === 'Sakit'">Alhamdulillah, Siswa/i Sehat Semua!</span>
                        <span v-else-if="statusFilter === 'Izin'">Semangat Belajar Maksimal!</span>
                        <span v-else-if="statusFilter === 'Alpha'">Disiplin Tanpa Cela!</span>
                        <span v-else>Tidak Ada Data Siswa</span>
                      </h4>
                      <p class="text-lg font-medium text-gray-700 max-w-xl mx-auto leading-relaxed">
                        <span v-if="statusFilter === 'Sakit'">Alhamdulillah! Seluruh siswa/i di kelas Anda dalam keadaan sehat walafiat. Tidak ada satupun yang tercatat sakit hari ini.</span>
                        <span v-else-if="statusFilter === 'Izin'">Hebat! Seluruh siswa/i di kelas Anda berpartisipasi penuh dalam kegiatan pembelajaran. Tidak ada siswa yang mengajukan izin.</span>
                        <span v-else-if="statusFilter === 'Alpha'">Luar Biasa! Komitmen kedisiplinan industri ditunjukkan oleh seluruh siswa/i. Angka ketidakhadiran tanpa keterangan (Alpha) nol bersih!</span>
                        <span v-else>Tidak ada siswa yang cocok dengan kriteria pencarian atau filter saat ini.</span>
                      </p>
                      <button @click="statusFilter = 'Semua'; searchQuery = ''" class="mt-8 px-6 py-3 bg-[#0A1175] hover:bg-[#152490] text-white font-bold rounded-xl shadow-md transition-all text-sm inline-flex items-center gap-2 mx-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Reset Tampilan
                      </button>
                    </td>
                  </tr>
                  <tr v-for="(siswa, index) in filteredSiswaList" :key="index" class="border-b hover:bg-gray-50">
                    <td class="py-3 px-3 text-center">{{ index + 1 }}</td>
                    <td class="py-3 px-3 font-bold">{{ siswa.nis }}</td>
                    <td class="py-3 px-3">{{ siswa.nama }}</td>
                    <td class="py-3 px-3 text-center">
                      <div :class="['text-xs font-bold py-2 px-3 rounded-lg inline-block', getStatusColor(siswa.status)]">
                        {{ siswa.status }}
                      </div>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="text-xs font-semibold">{{ siswa.waktu_absen || '-' }}</span>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <span class="text-xs font-semibold">{{ siswa.jamKeluar || '-' }}</span>
                    </td>
                    <td class="py-3 px-3 text-center max-w-[150px] truncate">
                      <span class="text-xs text-gray-600">{{ siswa.keterangan || '-' }}</span>
                    </td>
                    <td class="py-3 px-3 text-center">
                      <button 
                        @click="openModal(index)" 
                        :disabled="siswa.status === 'Hadir' || siswa.status === 'Telat' || siswa.status === 'Terlambat'"
                        :class="['p-2 rounded transition', (siswa.status === 'Hadir' || siswa.status === 'Telat' || siswa.status === 'Terlambat') ? 'text-gray-300 cursor-not-allowed' : 'text-blue-600 hover:bg-blue-100']"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>


          </div>
        </div>
      </div>
    </main>

    <!-- Modal Isi Keterangan -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-3xl shadow-2xl p-6 w-full max-w-md max-h-[90vh] overflow-y-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Isi Keterangan</h2>

        <!-- Form Fields -->
        <div class="space-y-4">
          <!-- NIS -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">NIS:</label>
            <input type="text" v-model="editingSiswa.nis" disabled class="w-full bg-gray-100 border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-bold"/>
          </div>

          <!-- Nama Siswa -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Siswa:</label>
            <input type="text" v-model="editingSiswa.nama" disabled class="w-full bg-gray-100 border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-bold"/>
          </div>

          <!-- Jenis Keterangan -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Keterangan:</label>
            <div class="relative">
              <button @click="toggleStatusDropdown" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-semibold text-left flex items-center justify-between">
                <span>{{ editingSiswa.status }}</span>
                <svg class="w-5 h-5 transition-transform" :class="statusDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <div v-if="statusDropdownOpen" class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-lg border border-gray-300 overflow-hidden">
                <button @click="selectStatus('Hadir')" class="w-full text-left px-4 py-3 hover:bg-green-50 text-gray-700 font-bold border-b text-sm">Hadir</button>
                <button @click="selectStatus('Sakit')" class="w-full text-left px-4 py-3 hover:bg-yellow-50 text-gray-700 font-bold border-b text-sm">Sakit</button>
                <button @click="selectStatus('Izin')" class="w-full text-left px-4 py-3 hover:bg-blue-50 text-gray-700 font-bold border-b text-sm">Izin</button>
                <button @click="selectStatus('Terlambat')" class="w-full text-left px-4 py-3 hover:bg-gray-50 text-gray-700 font-bold border-b text-sm">Terlambat</button>
                <button @click="selectStatus('Alpha')" class="w-full text-left px-4 py-3 hover:bg-red-50 text-gray-700 font-bold text-sm">Alpha</button>
              </div>
            </div>
          </div>

          <!-- Jam Masuk (untuk Hadir dan Terlambat) -->
          <div v-if="editingSiswa.status === 'Hadir' || editingSiswa.status === 'Terlambat'">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Masuk:</label>
            <input v-model="editingSiswa.jamMasuk" type="time" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-bold focus:outline-none focus:border-blue-500"/>
          </div>

          <!-- Jam Keluar (untuk Hadir dan Terlambat) -->
          <div v-if="editingSiswa.status === 'Hadir' || editingSiswa.status === 'Terlambat'">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Keluar:</label>
            <input v-model="editingSiswa.jamKeluar" type="time" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-bold focus:outline-none focus:border-blue-500"/>
          </div>

          <!-- Keterangan -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan:</label>
            <textarea v-model="editingSiswa.keterangan" placeholder="Masukan Keterangan Disini" class="w-full bg-white border border-gray-300 rounded-xl py-3 px-4 text-gray-700 font-bold h-24 resize-none focus:outline-none focus:border-blue-500"/>
          </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 mt-6">
          <button @click="closeModal" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition-all">
            Kembali
          </button>
          <button @click="submitModal" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all">
            Submit
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const mobileMenuOpen = ref(false)
const calendarOpen = ref(false)
const selectedDate = ref(new Date().toISOString().split('T')[0])
const searchQuery = ref('')
const showModal = ref(false)
const statusDropdownOpen = ref(false)
const currentEditIndex = ref(null)
const isLoading = ref(false)
const user = ref({})

const currentMonth = ref(new Date().getMonth())
const currentYear = ref(new Date().getFullYear())

const editingSiswa = ref({
  nis: '',
  nama: '',
  status: 'Sakit',
  keterangan: ''
})

const siswaList = ref([])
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
  statusFilter.value = status
}

const fetchSiswa = async () => {
  isLoading.value = true
  try {
    const res = await fetch(`/api/presensi?kelas=${user.value.kelas || ''}&tanggal=${selectedDate.value}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    const result = await res.json()
    if (result.success) {
      siswaList.value = result.data
      if (result.statistics) {
        absensiStats.value = result.statistics
      }
    }
  } catch (error) {
    console.error('Error fetching siswa:', error)
  } finally {
    isLoading.value = false
  }
}

const getStatusColor = (status) => {
  switch(status) {
    case 'Hadir':
      return 'bg-green-100 text-green-700 border border-green-200'
    case 'Sakit':
      return 'bg-yellow-100 text-yellow-700 border border-yellow-200'
    case 'Izin':
      return 'bg-blue-100 text-blue-700 border border-blue-200'
    case 'Telat':
    case 'Terlambat':
      return 'bg-purple-100 text-purple-700 border border-purple-200'
    case 'Alpha':
      return 'bg-red-100 text-red-700 border border-red-200'
    default:
      return 'bg-gray-100 text-gray-500 border border-gray-200'
  }
}

const filteredSiswaList = computed(() => {
  return siswaList.value.filter(siswa => {
    const matchesSearch = siswa.nis.includes(searchQuery.value) || 
                         siswa.nama.toLowerCase().includes(searchQuery.value.toLowerCase())
    if (!matchesSearch) return false

    if (statusFilter.value === 'Semua') return true

    const st = (siswa.status || '').toLowerCase()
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

const toggleCalendar = () => {
  calendarOpen.value = !calendarOpen.value
}

const selectDate = (date) => {
  if (date.isCurrentMonth) {
    selectedDate.value = date.full
    calendarOpen.value = false
    fetchSiswa()
  }
}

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
      day,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${String(currentMonth.value).padStart(2, '0')}-${String(day).padStart(2, '0')}`,
      formatted: `${day}/${currentMonth.value}/${currentYear.value}`
    })
  }
  
  for (let i = 1; i <= daysInMonth; i++) {
    const isToday = today.getDate() === i && today.getMonth() === currentMonth.value && today.getFullYear() === currentYear.value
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

const openModal = (index) => {
  currentEditIndex.value = index
  const siswa = filteredSiswaList.value[index]
  editingSiswa.value = {
    nis: siswa.nis,
    nama: siswa.nama,
    status: (siswa.status === 'Belum Absen' || siswa.status === 'Alpha') ? 'Sakit' : siswa.status,
    keterangan: siswa.keterangan === '-' ? '' : siswa.keterangan
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  statusDropdownOpen.value = false
}

const toggleStatusDropdown = () => {
  statusDropdownOpen.value = !statusDropdownOpen.value
}

const selectStatus = (status) => {
  editingSiswa.value.status = status
  if (status !== 'Hadir' && status !== 'Terlambat') {
    editingSiswa.value.jamMasuk = ''
    editingSiswa.value.jamKeluar = ''
  }
  statusDropdownOpen.value = false
}

const submitModal = async () => {
  try {
    const res = await fetch('/api/walas/update-status', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      },
      body: JSON.stringify({
        nis: editingSiswa.value.nis,
        status: editingSiswa.value.status,
        keterangan: editingSiswa.value.keterangan,
        tanggal: selectedDate.value,
        jam_masuk: editingSiswa.value.jamMasuk,
        jam_keluar: editingSiswa.value.jamKeluar
      })
    })
    const result = await res.json()
    if (result.success) {
      alert(`Data absensi ${editingSiswa.value.nama} berhasil diperbarui!`)
      fetchSiswa()
      closeModal()
    } else {
      alert('Error: ' + result.message)
    }
  } catch (error) {
    console.error('Error updating status:', error)
  }
}

const downloadPDF = () => {
  if (!user.value.kelas || !selectedDate.value) {
    alert('Harap pastikan kelas dan tanggal telah dipilih.')
    return
  }
  const url = `${useRuntimeConfig().public.apiBase}/presensi/export-pdf?kelas=${encodeURIComponent(user.value.kelas)}&tanggal=${selectedDate.value}`
  window.open(url, '_blank')
}

const applyFilter = () => {
  fetchSiswa()
}


const handleLogout = () => {
  if (confirm('Yakin ingin logout?')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login')
  }
}

const pollData = async () => {
  if (showModal.value || isLoading.value || !user.value.kelas) return
  try {
    const res = await fetch(`/api/presensi?kelas=${user.value.kelas || ''}&tanggal=${selectedDate.value}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })
    const result = await res.json()
    if (result.success) {
      siswaList.value = result.data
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
  const storedUser = JSON.parse(localStorage.getItem('user') || '{}')
  const userRoles = typeof storedUser.roles === 'string' ? storedUser.roles : JSON.stringify(storedUser.roles || [])
  if (!localStorage.getItem('token') || !userRoles.includes('walas')) {
    localStorage.removeItem('user')
    localStorage.removeItem('token')
    navigateTo('/login/pilih')
    return
  }
  user.value = storedUser
  fetchSiswa()
  timer = setInterval(pollData, 5000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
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

.animate-fade-in {
  animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
