<template>
  <div class="min-h-screen bg-gradient-to-br from-[#e0f2fe] to-[#bfdbfe] flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <!-- Success Card -->
      <div class="bg-white/70 backdrop-blur-md rounded-[2.5rem] shadow-2xl p-10 text-center border border-white/50">
        <!-- Logo Sekolah -->
        <div class="mb-6">
          <div class="w-20 h-20 rounded-2xl flex items-center justify-center mb-4 mx-auto overflow-hidden">
            <img src="/logo-badge.png" alt="Logo SMK 71" class="w-full h-full object-contain" />
          </div>
        </div>

        <!-- Success Animated Circle -->
        <div class="flex justify-center mb-6">
          <div class="w-20 h-20 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg shadow-emerald-500/30 animate-bounce-slow">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
        </div>

        <!-- Title -->
        <h1 class="text-3xl font-extrabold text-[#0A1175] mb-2">Presensi Berhasil!</h1>
        <h2 class="text-lg font-bold text-gray-800 mb-6">Selamat Hadir di SMKN 71 Jakarta</h2>

        <!-- Message -->
        <div class="bg-emerald-50/80 border border-emerald-100 rounded-2xl p-4 mb-8">
          <p class="text-emerald-800 font-extrabold text-lg animate-pulse">
            🔥 Semangat Sekolah! 🔥
          </p>
          <p class="text-gray-600 text-sm mt-1 font-medium">
            Presensi Anda telah berhasil dicatat oleh sistem.
          </p>
        </div>

        <!-- Back Button to /siswa -->
        <button 
          @click="handleBack"
          class="w-full bg-[#0A1175] hover:bg-[#152490] text-white font-semibold py-3.5 px-6 rounded-full shadow-lg transition-all duration-300 hover:shadow-xl hover:scale-[1.02]"
        >
          Kembali ke Halaman Scan
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const handleBack = () => {
  // Kembali ke halaman scan siswa, BUKAN ke login admin
  router.push('/siswa')
}
</script>

<style scoped>
@keyframes bounce-slow {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-8px);
  }
}

.animate-bounce-slow {
  animation: bounce-slow 2.5s ease-in-out infinite;
}
</style>
