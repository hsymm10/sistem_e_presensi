export default defineNuxtConfig({
  devServer: {
    port: 3000,
    host: '0.0.0.0'
  },

    // Proxy API ke Laravel backend
  nitro: {
    routeRules: {
      '/api/**': { 
        proxy: 'http://127.0.0.1:8001/api/**'  // Laravel port 8001
      }
    }
  },

  runtimeConfig: {
    public: {

      apiBase: "http://127.0.0.1:8001/api",
    },
  },


  css: ['~/assets/css/main.css'],

  postcss: {
    plugins: {
      tailwindcss: {},
      autoprefixer: {},
    },
  },

  compatibilityDate: '2025-10-26'
});