<template>
  <div class="min-h-screen flex items-center justify-center p-4"
       style="background: linear-gradient(135deg, #e0f2fe 0%, #bfdbfe 100%);">
    <!-- Main Card -->
    <div class="bg-white/40 backdrop-blur-md rounded-[2.5rem] shadow-2xl max-w-4xl w-full border border-white/50 overflow-hidden">
      <div class="flex flex-col md:flex-row items-stretch">
        <!-- Left Side - Full Image -->
        <div class="md:w-1/2">
          <div class="relative h-full min-h-[420px]">
            <img 
              src="/baground.png"
              alt="Brand Background"
              class="w-full h-full object-cover"
            />
          </div>
        </div>

        <!-- Right Side - Content/Form -->
        <div class="md:w-1/2 flex flex-col items-center justify-center text-center px-8 py-12 bg-gradient-to-br from-blue-50/50 to-white/50">
          <!-- LOGO 71 -->
          <div class="mb-3">
            <div class="w-20 h-20 mx-auto flex items-center justify-center">
              <img src="/logo-badge.png" alt="Logo 71" class="w-full h-full object-contain"/>
            </div>
          </div>

          <!-- Welcome Text -->
          <h1 class="text-2xl font-bold text-gray-700 mb-2">
            Selamat Datang di
          </h1>
          <h2 class="text-2xl font-bold text-blue-600 mb-1">
            E-Presensi
          </h2>
          <h3 class="text-xl font-bold text-blue-700 mb-5">
            SMK NEGERI 71 JAKARTA
          </h3>
          <p class="text-gray-600 mb-6 text-sm">
            Silahkan Login Sebagai:
          </p>

          <!-- Login Buttons (Siap diisi gambar custom) -->
          <div class="flex flex-wrap gap-4 sm:gap-6 justify-center">
            <!-- Operator Button -->
            <NuxtLink to="/login/operator" class="flex flex-col items-center group">
              <div class="w-20 h-20 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-3 border-2 border-blue-100 overflow-hidden">
                <!-- Ganti src dengan ikon operator -->
                <img src="/operator.png" alt="Operator" class="w-12 h-12 object-contain" />
              </div>
              <span class="text-sm font-medium text-gray-700">Operator</span>
            </NuxtLink>
            <!-- Walas Button -->
            <NuxtLink to="/login/walas" class="flex flex-col items-center group">
              <div class="w-20 h-20 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-3 border-2 border-green-200 overflow-hidden">
                <!-- Ganti src dengan ikon walas -->
                <img src="/walas.png" alt="Walas" class="w-12 h-12 object-contain" />
              </div>
              <span class="text-sm font-medium text-gray-700">Walas</span>
            </NuxtLink>
            <!-- Guru Piket Button -->
            <NuxtLink to="/login/guru-piket" class="flex flex-col items-center group">
              <div class="w-20 h-20 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-3 border-2 border-gray-600 overflow-hidden">
                <img src="/guru-piket.png" alt="Guru Piket" class="w-12 h-12 object-contain" />
              </div>
              <span class="text-sm font-medium text-gray-700">Guru Piket</span>
            </NuxtLink>
            <!-- Guru Mapel Button -->
            <NuxtLink to="/login/guru" class="flex flex-col items-center group">
              <div class="w-20 h-20 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-3 border-2 border-purple-200 overflow-hidden">
                <img src="/guru-piket.png" alt="Guru Mapel" class="w-12 h-12 object-contain" />
              </div>
              <span class="text-sm font-medium text-gray-700">Guru Mapel</span>
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.backdrop-blur-md {
  backdrop-filter: blur(12px);
}
</style>
