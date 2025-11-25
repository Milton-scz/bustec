<template>
  <div class="flex flex-col min-h-screen">
    <Header
      :isAuthenticated="isAuthenticated"
      @search="handleSearch"
      @themeChanged="applyTheme"
    />
    <div class="viajes-page max-w-4xl mx-auto p-6 flex-grow">
      <ViajesList
        :viajes="viajes"
        :isAuthenticated="isAuthenticated"
        @comprar="comprarViaje"
      />
    </div>
    <Footer :visits="visits" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';

import Header from './Header.vue';
import ViajesList from './ViajesList.vue';
import Footer from './Footer.vue';

const visits = ref(0);
const { props } = usePage();
const isAuthenticated = computed(() => !!props.auth?.user);

const viajes = ref(props.viajes || []);

const comprarViaje = (id) => {
  if (!isAuthenticated.value) {
    alert('Debes iniciar sesión para comprar un viaje.');
    window.location.href = '/login';
  } else {
    window.location.href = `/landing/viajes/${id}`;
  }
};

const handleLogout = () => {
  setTimeout(() => {
    window.location.reload();
  }, 300);
};

const updateVisits = async () => {
  try {
    const response = await axios.post('/page-visit', {
      page_url: window.location.pathname
    });
    visits.value = response.data.visits;
  } catch (error) {
    console.error('Error al actualizar visitas:', error);
  }
};

const handleSearch = async (searchTerm) => {
  try {
    const response = await axios.get(route('landing.viajes.search'), {
      params: { search: searchTerm },
    });
    viajes.value = response.data.viajes || [];
  } catch (error) {
    console.error('Error buscando viajes:', error);
  }
};

const themeClass = ref('');
const fontClass = ref('');

const applyTheme = (selected) => {
  switch (selected) {
    case 'niño':
      themeClass.value = 'bg-blue-200 dark:bg-blue-900 text-gray-800 dark:text-white';
      fontClass.value = 'font-niño';
      break;
    case 'adolescente':
      themeClass.value = 'bg-purple-300 dark:bg-purple-800 text-white';
      fontClass.value = 'font-adolescente';
      break;
    case 'adulto':
      themeClass.value = 'bg-gray-200 dark:bg-gray-800 text-gray-900 dark:text-white';
      fontClass.value = 'font-adulto';
      break;
    default:
      themeClass.value = '';
      fontClass.value = '';
  }
};

onMounted(() => {
  updateVisits();
  const savedTheme = localStorage.getItem('theme') || 'adulto';
  applyTheme(savedTheme);
});

// Lógica para manejar tema automático por hora
const HSThemeAppearance = {
  init() {
    const defaultTheme = 'default';
    let theme = localStorage.getItem('hs_theme') || defaultTheme;
    this.setAppearance(theme);
  },
  setAppearance(theme) {
    if (theme === 'auto') {
      theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default';
    }
    document.querySelector('html').classList.remove('dark', 'default');
    document.querySelector('html').classList.add(theme);
    localStorage.setItem('hs_theme', theme);
  },
  setThemeBasedOnTime() {
    const currentHour = new Date().getHours();
    const theme = currentHour >= 19 || currentHour < 6 ? 'dark' : 'default';
    this.setAppearance(theme);
  }
};

HSThemeAppearance.init();
setInterval(() => HSThemeAppearance.setThemeBasedOnTime(), 3000);
HSThemeAppearance.setThemeBasedOnTime();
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
