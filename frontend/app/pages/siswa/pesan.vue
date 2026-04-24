<template>
  <div class="min-h-screen bg-[#DFF7FF] flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <!-- Success Card -->
      <div class="bg-white rounded-3xl shadow-2xl p-10 text-center">
        <!-- Success Icon -->
        <div class="flex justify-center mb-6">
          <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center animate-bounce-slow">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
        </div>

        <!-- Title -->
        <h1 class="text-3xl font-extrabold text-gray-800 mb-4">Data Berhasil Dikirim</h1>

        <!-- Message -->
        <p class="text-gray-600 text-base leading-relaxed mb-2">
          Terima kasih, data Anda sudah tersimpan.
        </p>
        <p class="text-gray-600 text-base leading-relaxed">
          Formulir ini hanya dapat dikirim satu kali.
        </p>

        <!-- Back Button (Optional) -->
        <button 
          @click="handleBack"
          class="mt-8 px-8 py-3 bg-[#0A1175] hover:bg-[#152490] text-white font-semibold rounded-xl transition duration-200 shadow-lg hover:shadow-xl"
        >
          Kembali
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const handleBack = () => {
  // Redirect ke halaman utama atau dashboard
  router.push('/')
}
</script>

<style scoped>
/* Custom animation untuk bounce lambat */
@keyframes bounce-slow {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

.animate-bounce-slow {
  animation: bounce-slow 2s ease-in-out infinite;
}
</style>
