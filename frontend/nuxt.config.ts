export default defineNuxtConfig({
  modules: ['@nuxt/icon'],
  icon: {
    provider: 'iconify',
    serverBundle: 'remote',
  },
  devServer: {
    port: 3000,
    host: '0.0.0.0',
    https: {
      key: './certs/server.key',
      cert: './certs/server.crt'
    }
  },



  runtimeConfig: {
    public: {

      apiBase: "/api",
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