<template>
  <div class="flex flex-col min-h-screen" :class="[themeClass, fontClass]">
    <!-- Header -->
    <Header :isAuthenticated="isAuthenticated" @logout="handleLogout" />

    <!-- Contenido principal -->
    <div class="viajes-page max-w-4xl mx-auto p-6 flex-grow">
      <h1 class="text-3xl font-bold mb-6">Historial de Viajes</h1>

      <div v-if="viajes.length > 0">
        <div
          v-for="(viaje, index) in viajes"
          :key="viaje.id"
          class="mb-8 p-4 border rounded shadow-sm bg-white dark:bg-gray-400"
        >
          <h2 class="text-xl font-semibold mb-2">
            {{ viaje.ruta.origen.nombre }} - {{ viaje.ruta.destino.nombre }}
          </h2>

          <div class="mb-2">
            <img
              v-if="viaje.vehiculo && viaje.vehiculo.foto"
              :src="viaje.vehiculo.foto"
              alt="Foto del vehículo"
              class="w-full max-w-md rounded shadow"
            />
            <p v-else class="text-gray-700 italic">Sin imagen disponible</p>
          </div>

          <p class="text-gray-700"><strong>Fecha salida:</strong> {{ viaje.fecha_salida }}</p>
          <p class="text-gray-700"><strong>Precio pagado:</strong> Bs {{ viaje.precio_pagado }}</p>
          <p class="text-gray-700"><strong>Estado:</strong> {{ viaje.estado }}</p>
        </div>
      </div>
      <p v-else class="text-gray-500 italic">No hay viajes registrados.</p>
    </div>

    <!-- Footer -->
    <Footer :visits="visits" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Header from './Header.vue'
import Footer from './Footer.vue'

const { props } = usePage()

const viajes = ref(props.viajes || [])
const visits = ref(props.pageView ?? 0)
const isAuthenticated = computed(() => !!props.auth?.user)

const themeClass = ref('')
const fontClass = ref('')

const applyTheme = (selected) => {
  switch (selected) {
    case 'niño':
      themeClass.value = 'bg-blue-200 dark:bg-blue-900 text-gray-800 dark:text-white'
      fontClass.value = 'font-niño'
      break
    case 'adolescente':
      themeClass.value = 'bg-purple-300 dark:bg-purple-800 text-white'
      fontClass.value = 'font-adolescente'
      break
    case 'adulto':
      themeClass.value = 'bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-white'
      fontClass.value = 'font-adulto'
      break
    default:
      themeClass.value = ''
      fontClass.value = ''
  }
}

onMounted(() => {
  const savedTheme = localStorage.getItem('theme') || 'adulto'
  applyTheme(savedTheme)
})

// Lógica para manejar el tema
const HSThemeAppearance = {
  init() {
    const defaultTheme = 'default'
    let theme = localStorage.getItem('hs_theme') || defaultTheme
    this.setAppearance(theme)
  },
  setAppearance(theme) {
    if (theme === 'auto') {
      theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default'
    }
    document.querySelector('html').classList.remove('dark', 'default')
    document.querySelector('html').classList.add(theme)
    localStorage.setItem('hs_theme', theme)
  },
  setThemeBasedOnTime() {
    const currentHour = new Date().getHours()
    const theme = currentHour >= 19 || currentHour < 6 ? 'dark' : 'default'
    this.setAppearance(theme)
  }
}

HSThemeAppearance.init()
setInterval(() => HSThemeAppearance.setThemeBasedOnTime(), 3000)
HSThemeAppearance.setThemeBasedOnTime()
</script>

<style scoped>
.font-niño {
  font-family: 'Comic Sans MS', cursive;
}
.font-adolescente {
  font-family: 'Dancing Script', cursive;
}
.font-adulto {
  font-family: 'Roboto', sans-serif;
}
</style>
