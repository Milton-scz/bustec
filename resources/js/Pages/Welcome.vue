<template>
  <div :class="[themeClass, fontClass, fontSizeClass]">
    <Header :isAuthenticated="isAuthenticated" @logout="handleLogout" @search="handleSearch" @themeChanged="applyTheme" @fontSizeChanged="applyFontSize"/>
    <Hero :destinos="destinos" @buscarViajes="handleSearch" :fontSizeClass="fontSizeClass" />
    <ViajesList :viajes="viajesFiltrados" :isAuthenticated="isAuthenticated" @comprar="comprar" />
    <Servicios />
    <About />
    <Footer :visits="visits" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';

import Header from './LandingPage/Header.vue';
import Hero from './LandingPage/Hero.vue';
import ViajesList from './LandingPage/ViajesList.vue';
import Servicios from './LandingPage/Servicios.vue';
import About from './LandingPage/About.vue';
import Footer from './LandingPage/Footer.vue';

const { props } = usePage();

const visitas = ref(0);
const viajes = ref(props.viajes?.filter(v => v != null) || []);
const destinos = ref(props.destinos || []);
const isAuthenticated = computed(() => !!props.auth?.user);
const fontSizeClass = ref('');
const themeClass = ref('');
const fontClass = ref('');

// Viajes filtrados inicializados con todos los viajes
const viajesFiltrados = ref([...viajes.value]);

// Función para buscar viajes con filtros
const handleSearch = async (filtros) => {
  try {
    const response = await axios.get(route('landing.viajes.search'), {
      params: filtros,
    });
    viajesFiltrados.value = response.data.viajes || [];
  } catch (error) {
    console.error('Error buscando viajes:', error);
  }
};

// Funciones para tema, tamaño fuente, visitas...
const applyFontSize = (selectedSize) => {
  switch (selectedSize) {
    case 'small':
      fontSizeClass.value = 'small-text';
      break;
    case 'medium':
      fontSizeClass.value = 'medium-text';
      break;
    case 'large':
      fontSizeClass.value = 'large-text';
      break;
    default:
      fontSizeClass.value = 'medium-text';
  }
};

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

const updateVisits = async () => {
  try {
    const response = await axios.post('/page-visit', { page_url: window.location.pathname });
    visitas.value = response.data.visits;
  } catch (error) {
    console.error('Error al actualizar visitas:', error);
  }
};

onMounted(() => {
  const savedTheme = localStorage.getItem('theme') || 'adulto';
  applyTheme(savedTheme);

  const savedFontSize = localStorage.getItem('fontSize') || 'medium';
  applyFontSize(savedFontSize);

  updateVisits();
});
</script>
