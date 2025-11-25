<template>
 <header :class="['py-4 px-8 shadow-md flex items-center', themeClass, fontClass, fontSizeClass]">

    <div class="logo flex items-center space-x-2">
      <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800"
                                    />
      <span class="text-lg font-bold tracking-wide">BUSTEC</span>
    </div>

    <ul class="flex items-center ml-8 space-x-4">
      <li v-if="isAuthenticated">
        <a :href="route('landing.viajes.all')" class="text-lg font-semibold hover:text-orange-500 transition">Viajes</a>
      </li>
      <li v-if="isAuthenticated">
        <a :href="route('landing.historial')" class="text-lg font-semibold hover:text-orange-500 transition">Historial</a>
      </li>
    </ul>

    <div class="flex-grow flex justify-center">
      <form @submit.prevent="submitForm" class="relative w-full max-w-xl">
        <input
          type="search"
          v-model="form.search"
          name="query"
          placeholder="Buscar.."
          class="w-full px-4 py-2 rounded-full text-black focus:outline-none"
        />
        <button type="submit" class="absolute right-4 top-2.5">
          <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
               viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
        </button>
      </form>
    </div>

    <nav class="ml-auto">
      <ul class="flex space-x-6 items-center">
        <li v-if="isAuthenticated">
          <a :href="route('landing')" class="text-lg font-semibold hover:text-orange-500 transition">Home</a>
        </li>
        <li v-if="isAuthenticated">
          <ResponsiveNavLink
            :href="route('logout')"
            method="post"
            as="button"
            @click.prevent="logout"
            class="text-sm font-semibold bg-red-600 text-white px-2 py-2 rounded-full hover:bg-red-700 transition"
          >
            Cerrar sesión
          </ResponsiveNavLink>
        </li>
        <li v-else>
          <a :href="route('login')" class="text-lg font-semibold hover:text-orange-500 transition">Iniciar sesión</a>
        </li>
        <li v-if="!isAuthenticated">
          <a :href="route('landing.user.register')"
             class="text-lg font-semibold bg-orange-500 text-white py-2 px-4 rounded-full hover:bg-orange-600 transition">
            Registrarse
          </a>
        </li>
      </ul>
    </nav>

    <select
      v-model="selectedTheme"
      @change="applyTheme"
      class="block p-2 text-sm bg-white dark:bg-gray-800 dark:text-white rounded-lg border ml-4"
    >
      <option value="" disabled>Seleccionar tema</option>
      <option value="niño">Tema niño</option>
      <option value="adolescente">Tema adolescente</option>
      <option value="adulto">Tema adulto</option>
    </select>
   <select
  v-model="selectedFontSize"
  @change="applyFontSize"
  class="block p-2 text-sm bg-white dark:bg-gray-800 dark:text-white rounded-lg border ml-4"
>
  <option value="" disabled>Tamaño de texto</option>
  <option value="small">Pequeño</option>
  <option value="medium">Mediano</option>
  <option value="large">Grande</option>
</select>


  </header>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { useForm } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
const selectedFontSize = ref('');
const fontSizeClass = ref('');

defineProps({ isAuthenticated: Boolean });

const emit = defineEmits(['search', 'themeChanged', 'fontSizeChanged']);

const form = useForm({ search: '' });

const submitForm = () => {
  emit('search', form.search);
};

const selectedTheme = ref('');
const themeClass = ref('');
const fontClass = ref('');

const logout = () => {
  if (confirm('¿Estás seguro de que quieres cerrar sesión?')) {
    window.location.href = route('landing');
  }
};

const applyFontSize = () => {
  switch (selectedFontSize.value) {
    case 'small':
      fontSizeClass.value = 'text-sm';
      break;
    case 'medium':
      fontSizeClass.value = 'text-base';
      break;
    case 'large':
      fontSizeClass.value = 'text-xl';
      break;
    default:
      fontSizeClass.value = '';
  }

  localStorage.setItem('fontSize', selectedFontSize.value);
  emit('fontSizeChanged', selectedFontSize.value);
};

const applyTheme = () => {
  switch (selectedTheme.value) {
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

  localStorage.setItem('theme', selectedTheme.value);
};

onMounted(() => {
  const savedTheme = localStorage.getItem('theme');
  selectedTheme.value = savedTheme || 'adulto';
  applyTheme();

  const savedFontSize = localStorage.getItem('fontSize');
  selectedFontSize.value = savedFontSize || 'medium';
  applyFontSize();
});

emit('themeChanged', selectedTheme.value);
</script>

<style scoped>
/* Fuentes personalizadas */
.font-niño {
  font-family: 'Comic Sans MS', cursive;
  font-size: 1.5rem;
}
.font-adolescente {
  font-family: 'Dancing Script', cursive;
  font-size: 1.2rem;
}
.font-adulto {
  font-family: 'Roboto', sans-serif;
  font-size: 1.2rem;
}

/* Ocultar el ícono de limpiar en algunos navegadores */
input[type="search"]::-webkit-search-cancel-button {
  -webkit-appearance: none;
  appearance: none;
  display: none;
}
</style>
