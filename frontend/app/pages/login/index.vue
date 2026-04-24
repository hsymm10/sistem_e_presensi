<template>
  <div class="min-h-screen flex items-center justify-center bg-[#DFF7FF]">
    <transition name="fade" appear>
      <img
        v-if="showLogo"
        src="/logo_sklh.png"
        alt="Logo Sekolah"
        class="w-[320px] h-[320px] md:w-[380px] md:h-[380px] object-contain animate-pulse"
      />
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const showLogo = ref(true)

onMounted(() => {
  setTimeout(() => {
    showLogo.value = false
    // Redirect ke halaman pilih login
    navigateTo('/login/pilih')
  }, 3000) // 3 detik
})
</script>

<style scoped>
.fade-enter-active, 
.fade-leave-active {
  transition: opacity 0.7s ease-in-out;
}

.fade-enter-from, 
.fade-leave-to {
  opacity: 0;
}

/* Animasi pulse dari Tailwind */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.05);
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>