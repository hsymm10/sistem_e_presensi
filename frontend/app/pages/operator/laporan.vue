<template>
  <div class="flex min-h-screen bg-[#DFF7FF]">
    <!-- SIDEBAR DESKTOP -->
    <aside
      class="bg-[#0A1175] fixed left-0 top-0 bottom-0 w-[260px] flex-col justify-between hidden lg:flex overflow-y-auto z-40"
    >
      <div class="pt-8 pb-4 px-5">
        <div class="flex flex-col items-center">
          <img src="/logo_sklh.png" alt="Logo" class="w-24 h-24 mb-3 rounded-lg" />
          <h1 class="text-white text-2xl font-extrabold text-center leading-tight">
            E-Absensi Siswa
          </h1>
          <p class="text-blue-200 text-lg font-semibold mt-2">SMK N 71 Jakarta</p>
        </div>
      </div>

      <nav class="flex-1 pt-6 space-y-1.5 pr-0 relative">
        <NuxtLink
          to="/operator/dashboard"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg
            class="w-6 h-6 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"
            />
          </svg>
          <span>Dashboard</span>
        </NuxtLink>

        <NuxtLink
          to="/operator/absensi-kelas"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg
            class="w-6 h-6 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <rect x="3" y="4" width="18" height="18" rx="2" />
            <path d="M16 2v4M8 2v4M3 10h18" />
          </svg>
          <span>Absensi Kelas</span>
        </NuxtLink>

        <NuxtLink
          to="/operator/generate-qr"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg
            class="w-6 h-6 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
          </svg>
          <span>Generate QR Code</span>
        </NuxtLink>

        <NuxtLink
          to="/operator/data-siswa"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg
            class="w-6 h-6 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
            />
          </svg>
          <span>Data Siswa</span>
        </NuxtLink>

        <NuxtLink
          to="/operator/laporan"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium relative z-20"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg
            class="w-6 h-6 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z" />
          </svg>
          <span>Laporan</span>
        </NuxtLink>

        <NuxtLink
          to="/operator/data-guru"
          class="flex items-center gap-3 text-white py-3 pl-8 pr-5 rounded-l-full hover:bg-[#152490] transition-all text-lg font-medium"
          active-class="menu-active bg-[#DFF7FF] text-[#0A1175] font-extrabold"
        >
          <svg
            class="w-6 h-6 flex-shrink-0"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path d="M12 2l3.09 6.26L22 9.27l-5 15.56-7.91-4.71L2 22.27l5-15.56L2 9.27l6.91-1.01L12 2z" />
            <path
              d="M22 12h-4c0-4.41-3.59-8-8-8s-8 3.59-8 8h4c0-3.31 2.69-6 6-6s6 2.69 6 6h4z"
            />
          </svg>
          <span>Data Guru</span>
        </NuxtLink>
      </nav>

      <div class="px-5 pb-7">
        <button
          @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-full transition-all text-lg"
        >
          <svg
            class="w-6 h-6"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            viewBox="0 0 24 24"
          >
            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
          </svg>
          Logout
        </button>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 flex flex-col lg:ml-[260px]">
      <!-- NAVBAR -->
      <nav
        class="bg-white shadow-md px-4 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30"
      >
        <button
          @click="toggleMobileMenu"
          class="lg:hidden text-gray-700 p-2 hover:bg-gray-100 rounded-lg"
        >
          <svg
            class="w-6 h-6"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <h1 class="text-lg font-bold text-gray-800 lg:hidden">Laporan</h1>
        <div class="flex items-center gap-3 ml-auto">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-bold text-gray-800">Operator</p>
            <p class="text-xs text-gray-500">Admin</p>
          </div>
          <div
            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-600"
          >
            <img src="/operator.png" alt="Operator" class="w-full h-full object-cover" />
          </div>
        </div>
      </nav>

      <!-- MOBILE SIDEBAR -->
      <div
        v-if="mobileMenuOpen"
        @click="toggleMobileMenu"
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
      ></div>
      <aside
        :class="[
          'fixed inset-y-0 left-0 bg-[#0A1175] w-[280px] flex flex-col justify-between z-50 transform transition-transform duration-300 lg:hidden',
          mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'
        ]"
      >
        <div>
          <div class="pt-8 pb-4 px-5 border-b border-blue-800">
            <div class="flex justify-between items-start mb-4">
              <div class="flex flex-col items-start flex-1">
                <img src="/logo_sklh.png" alt="Logo" class="w-16 h-16 mb-3 rounded-lg" />
                <h1 class="text-white text-xl font-extrabold">E-Absensi Siswa</h1>
                <p class="text-blue-200 text-sm font-semibold mt-1">SMK N 71 Jakarta</p>
              </div>
              <button @click="toggleMobileMenu" class="text-white p-2 hover:bg-blue-800 rounded-lg">
                <svg
                  class="w-6 h-6"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <nav class="pt-6 px-4 space-y-2">
            <NuxtLink
              to="/operator/dashboard"
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg
                class="w-5 h-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path
                  d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10"
                />
              </svg>
              <span>Dashboard</span>
            </NuxtLink>

            <NuxtLink
              to="/operator/absensi-kelas"
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg
                class="w-5 h-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <path d="M16 2v4M8 2v4M3 10h18" />
              </svg>
              <span>Absensi Kelas</span>
            </NuxtLink>

            <NuxtLink
              to="/operator/generate-qr"
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg
                class="w-5 h-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <rect x="3" y="3" width="7" height="7" />
                <rect x="14" y="3" width="7" height="7" />
                <rect x="14" y="14" width="7" height="7" />
                <rect x="3" y="14" width="7" height="7" />
              </svg>
              <span>Generate QR Code</span>
            </NuxtLink>

            <NuxtLink
              to="/operator/data-siswa"
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg
                class="w-5 h-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                />
              </svg>
              <span>Data Siswa</span>
            </NuxtLink>

            <NuxtLink
              to="/operator/laporan"
              @click="toggleMobileMenu"
              class="flex items-center gap-3 text-white py-3 px-4 rounded-xl hover:bg-blue-800 transition-all text-base font-medium"
              active-class="bg-[#DFF7FF] text-[#0A1175] font-bold"
            >
              <svg
                class="w-5 h-5 flex-shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path d="M9 17v-6M13 17v-8M17 17V7M3 3h18v18H3z" />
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
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              viewBox="0 0 24 24"
            >
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
            </svg>
            Logout
          </button>
        </div>
      </aside>

      <!-- CONTENT -->
      <div class="flex-1 p-4 lg:p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
          <!-- Header -->
          <div class="mb-6">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">
              Laporan Absensi Siswa
            </h2>
            <p class="text-sm lg:text-base text-gray-600">
              Silahkan Pilih Jurusan, Kelas, dan Tanggal Terlebih Dahulu
            </p>
          </div>

          <!-- FILTER -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Filter Laporan</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
              <!-- Jurusan -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Jurusan</label>
                <button
                  @click="toggleJurusanDropdown"
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                >
                  <span>{{ selectedJurusan || 'Pilih Jurusan' }}</span>
                  <svg
                    class="w-5 h-5 transition-transform"
                    :class="jurusanDropdownOpen ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <div
                  v-if="jurusanDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden"
                >
                  <button
                    v-for="jurusan in jurusanList"
                    :key="jurusan"
                    @click="selectJurusan(jurusan)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-medium border-b last:border-b-0"
                  >
                    {{ jurusan }}
                  </button>
                </div>
              </div>

              <!-- Kelas -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas</label>
                <button
                  @click="handleOpenKelas"
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                  :class="{ 'opacity-50 cursor-not-allowed': !selectedJurusan }"
                >
                  <span>{{ selectedKelas || 'Pilih Kelas' }}</span>
                  <svg
                    class="w-5 h-5 transition-transform"
                    :class="kelasDropdownOpen ? 'rotate-180' : ''"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <path d="M19 9l-7 7-7-7" />
                  </svg>
                </button>

                <div
                  v-if="kelasDropdownOpen"
                  class="absolute z-50 w-full mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden max-h-48 overflow-y-auto"
                >
                  <button
                    v-for="kelas in filteredKelasList"
                    :key="kelas"
                    @click="selectKelas(kelas)"
                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-all text-gray-700 font-medium border-b last:border-b-0"
                  >
                    {{ kelas }}
                  </button>
                  <p
                    v-if="!filteredKelasList.length && selectedJurusan"
                    class="px-4 py-3 text-xs text-gray-400"
                  >
                    Tidak ada kelas untuk jurusan ini
                  </p>
                </div>
              </div>

              <!-- Tanggal -->
              <div class="relative">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Tanggal</label>
                <button
                  @click="toggleCalendar"
                  class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-all border border-gray-300"
                >
                  <span>{{ selectedDate || 'Pilih Tanggal' }}</span>
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                  </svg>
                </button>

                <div
                  v-if="calendarOpen"
                  class="absolute z-50 mt-2 bg-white rounded-xl shadow-2xl border border-gray-200 p-4 w-80"
                >
                  <div class="flex items-center justify-between mb-4">
                    <button @click="prevMonth" class="p-2 hover:bg-gray-100 rounded-lg">
                      <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                      >
                        <path d="M15 19l-7-7 7-7" />
                      </svg>
                    </button>
                    <span class="font-bold text-gray-800">{{ currentMonthYear }}</span>
                    <button @click="nextMonth" class="p-2 hover:bg-gray-100 rounded-lg">
                      <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                      >
                        <path d="M9 5l7 7-7 7" />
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

            <!-- FILTER BTN -->
            <div class="flex justify-end">
              <button
                @click="applyFilter"
                class="bg-[#0A1175] hover:bg-[#152490] text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg flex items-center gap-2"
              >
                <svg
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                >
                  <path
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"
                  />
                </svg>
                Filter
              </button>
            </div>
          </div>

          <!-- DOWNLOAD -->
          <div v-if="isFiltered" class="flex gap-3 mb-6 justify-end flex-wrap">
            <button
              @click="downloadPDF"
              class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg flex items-center gap-2"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"
                />
                <path d="M3 8a2 2 0 012-2v10h8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z" />
              </svg>
              Download PDF
            </button>
            <button
              @click="downloadExcel"
              class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg flex items-center gap-2"
            >
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm6-9a1 1 0 10-2 0v5a1 1 0 102 0V8z"
                />
              </svg>
              Download Excel
            </button>
          </div>

          <!-- TABLE -->
          <div class="bg-white rounded-3xl shadow-xl p-4 lg:p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Data Laporan Absensi</h3>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="bg-[#0A1175] text-white">
                    <th class="text-left py-3 px-4 font-bold rounded-tl-xl">No</th>
                    <th class="text-left py-3 px-4 font-bold">NIS</th>
                    <th class="text-left py-3 px-4 font-bold">Nama Siswa</th>
                    <th class="text-left py-3 px-4 font-bold">Kelas</th>
                    <th class="text-left py-3 px-4 font-bold">Jurusan</th>
                    <th class="text-center py-3 px-4 font-bold">Hadir</th>
                    <th class="text-center py-3 px-4 font-bold">Sakit</th>
                    <th class="text-center py-3 px-4 font-bold">Izin</th>
                    <th class="text-center py-3 px-4 font-bold rounded-tr-xl">Alpha</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="!isFiltered" class="border-b">
                    <td colspan="9" class="text-center py-8 text-gray-500">
                      <p class="text-lg font-semibold">Belum ada data</p>
                      <p class="text-sm">Pilih filter terlebih dahulu</p>
                    </td>
                  </tr>
                  <tr
                    v-for="(siswa, index) in siswaData"
                    :key="index"
                    class="border-b hover:bg-gray-50"
                  >
                    <td class="py-3 px-4">{{ index + 1 }}</td>
                    <td class="py-3 px-4 font-medium">{{ siswa.nis }}</td>
                    <td class="py-3 px-4">{{ siswa.nama }}</td>
                    <td class="py-3 px-4">{{ siswa.kelas }}</td>
                    <td class="py-3 px-4">{{ siswa.jurusan }}</td>
                    <td class="py-3 px-4 text-center text-green-600 font-bold">
                      {{ siswa.hadir }}
                    </td>
                    <td class="py-3 px-4 text-center text-yellow-600 font-bold">
                      {{ siswa.sakit }}
                    </td>
                    <td class="py-3 px-4 text-center text-blue-600 font-bold">
                      {{ siswa.izin }}
                    </td>
                    <td class="py-3 px-4 text-center text-red-600 font-bold">
                      {{ siswa.alpha }}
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
import { ref, computed } from 'vue'

const mobileMenuOpen = ref(false)
const jurusanDropdownOpen = ref(false)
const kelasDropdownOpen = ref(false)
const calendarOpen = ref(false)

const selectedJurusan = ref('')
const selectedKelas = ref('')
const selectedDate = ref('')
const isFiltered = ref(false)

const jurusanList = ['Animasi', 'DKV', 'RPL']

const kelasMap = {
  RPL: ['X RPL 1', 'X RPL 2', 'XI RPL 1', 'XI RPL 2', 'XII RPL 1', 'XII RPL 2'],
  Animasi: [
    'X Animasi 1',
    'X Animasi 2',
    'XI Animasi 1',
    'XI Animasi 2',
    'XII Animasi 1',
    'XII Animasi 2'
  ],
  DKV: ['X DKV 1', 'X DKV 2', 'XI DKV 1', 'XI DKV 2', 'XII DKV 1', 'XII DKV 2']
}

const currentMonth = ref(new Date().getMonth())
const currentYear = ref(new Date().getFullYear())

const siswaData = ref([])

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const toggleJurusanDropdown = () => {
  jurusanDropdownOpen.value = !jurusanDropdownOpen.value
  kelasDropdownOpen.value = false
  calendarOpen.value = false
}

const handleOpenKelas = () => {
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
  selectedKelas.value = ''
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
  selectedDate.value = date.formatted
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

  // prev month
  for (let i = firstDay - 1; i >= 0; i--) {
    const day = daysInPrevMonth - i
    dates.push({
      day,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${currentMonth.value}-${day}`,
      formatted: `${day}/${currentMonth.value}/${currentYear.value}`
    })
  }

  // current month
  for (let i = 1; i <= daysInMonth; i++) {
    const isToday =
      today.getDate() === i &&
      today.getMonth() === currentMonth.value &&
      today.getFullYear() === currentYear.value
    dates.push({
      day: i,
      isCurrentMonth: true,
      isToday,
      full: `${currentYear.value}-${currentMonth.value + 1}-${i}`,
      formatted: `${i}/${currentMonth.value + 1}/${currentYear.value}`
    })
  }

  // next month fill
  const remainingDays = 42 - dates.length
  for (let i = 1; i <= remainingDays; i++) {
    dates.push({
      day: i,
      isCurrentMonth: false,
      isToday: false,
      full: `${currentYear.value}-${currentMonth.value + 2}-${i}`,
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

const applyFilter = () => {
  isFiltered.value = true
  siswaData.value = [
    {
      nis: '054',
      nama: 'Xorani Tigar Arya Purnama',
      kelas: 'X-BPL-2',
      jurusan: 'Rekayasa Perangkat Lunak',
      hadir: 28,
      sakit: 2,
      izin: 0,
      alpha: 0
    },
    {
      nis: '055',
      nama: 'Budi Santoso',
      kelas: 'X-BPL-2',
      jurusan: 'Rekayasa Perangkat Lunak',
      hadir: 28,
      sakit: 1,
      izin: 0,
      alpha: 1
    },
    {
      nis: '056',
      nama: 'Arif Setiyo Nugroho',
      kelas: 'X-BPL-2',
      jurusan: 'Rekayasa Perangkat Lunak',
      hadir: 28,
      sakit: 1,
      izin: 1,
      alpha: 0
    },
    {
      nis: '057',
      nama: 'Aryasp',
      kelas: 'X-BPL-2',
      jurusan: 'Rekayasa Perangkat Lunak',
      hadir: 30,
      sakit: 0,
      izin: 0,
      alpha: 0
    },
    {
      nis: '058',
      nama: 'Asria Saputri',
      kelas: 'X-BPL-2',
      jurusan: 'Rekayasa Perangkat Lunak',
      hadir: 27,
      sakit: 2,
      izin: 1,
      alpha: 0
    },
    {
      nis: '059',
      nama: 'Citra Handayani',
      kelas: 'X-BPL-2',
      jurusan: 'Rekayasa Perangkat Lunak',
      hadir: 29,
      sakit: 0,
      izin: 1,
      alpha: 0
    }
  ]
}

const downloadExcel = () => {
  let csvContent = 'No,NIS,Nama Siswa,Kelas,Jurusan,Hadir,Sakit,Izin,Alpha\n'
  siswaData.value.forEach((siswa, index) => {
    csvContent += `${index + 1},"${siswa.nis}","${siswa.nama}","${siswa.kelas}","${siswa.jurusan}",${siswa.hadir},${siswa.sakit},${siswa.izin},${siswa.alpha}\n`
  })
  const encodedUri = encodeURI('data:text/csv;charset=utf-8,' + csvContent)
  const link = document.createElement('a')
  link.setAttribute('href', encodedUri)
  link.setAttribute('download', `Laporan_Absensi_${new Date().toISOString().split('T')[0]}.csv`)
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

const downloadPDF = () => {
  const printWindow = window.open('', '_blank')
  const tanggalFormat = new Date().toLocaleDateString('id-ID')

  let tableRows = ''
  siswaData.value.forEach((siswa, index) => {
    tableRows += `<tr>
      <td>${index + 1}</td>
      <td>${siswa.nis}</td>
      <td>${siswa.nama}</td>
      <td>${siswa.kelas}</td>
      <td>${siswa.jurusan}</td>
      <td>${siswa.hadir}</td>
      <td>${siswa.sakit}</td>
      <td>${siswa.izin}</td>
      <td>${siswa.alpha}</td>
    </tr>`
  })

  const style =
    'body{font-family:Arial,sans-serif;padding:40px}h1{font-size:16px;color:#0A1175;margin:5px 0}p{font-size:12px;color:#666;margin:3px 0}h2{text-align:center;font-size:14px;font-weight:bold;color:#0A1175;margin:20px 0}.header{text-align:center;border-bottom:3px solid #0A1175;padding-bottom:20px;margin-bottom:30px}.info{font-size:12px;margin-bottom:20px;display:grid;grid-template-columns:1fr 1fr;gap:20px}table{width:100%;border-collapse:collapse;font-size:11px}th{background:#0A1175;color:white;padding:10px;text-align:left;border:1px solid #0A1175}td{padding:8px;border:1px solid #ddd}tr:nth-child(even){background:#f9f9f9}.signature{margin-top:50px;display:grid;grid-template-columns:1fr 1fr;gap:40px;font-size:11px;text-align:center}.sig-name{margin-top:40px;font-weight:bold}'

  const script =
    'window.addEventListener(String.fromCharCode(108,111,97,100),function(){setTimeout(function(){window.print()},250)})'

  const htmlContent = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Laporan Absensi</title><style>${style}</style></head><body><div class="header"><h1>PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA</h1><h1>DINAS PENDIDIKAN</h1><h1>Sekolah Menengah Kejuruan (SMK) Negeri 71 Jakarta</h1><p>Jl. Komplek Kehakiman Blok E Gambir, Jakarta Pusat</p></div><h2>Absensi Siswa Tahun 2025/2026</h2><div class="info"><div><strong>Kelas:</strong> ${selectedKelas.value || '-'}</div><div><strong>Wali Kelas:</strong> Mudiya Sirngaih, S.Kom</div><div><strong>Jurusan:</strong> ${selectedJurusan.value || '-'}</div><div><strong>Tanggal:</strong> ${selectedDate.value || tanggalFormat}</div></div><table><thead><tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Jurusan</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpha</th></tr></thead><tbody>${tableRows}</tbody></table><div class="signature"><div><p>Mengetahui:</p><div class="sig-name">Kepala Sekolah</div><p style="font-size:10px;margin-top:5px;">NIP 19680922200903001</p></div><div><p>Mengetahui:</p><div class="sig-name">Wali Kelas</div><p style="font-size:10px;margin-top:5px;">NIP 19600401202503009</p></div></div><${'script'}>${script}<${'/script'}></body></html>`

  printWindow.document.write(htmlContent)
  printWindow.document.close()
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
