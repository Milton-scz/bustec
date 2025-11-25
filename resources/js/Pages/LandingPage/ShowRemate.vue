<template>
  <div class="flex flex-col min-h-screen">
    <!-- Header -->
    <Header :isAuthenticated="isAuthenticated" @logout="handleLogout" @themeChanged="applyTheme" />

    <!-- Contenido principal -->
    <div class="remate-page max-w-4xl mx-auto p-6 flex-grow">
      <h1 class="text-4xl font-bold mb-4">{{ remate.nombre }}</h1>

      <div class="mb-4">
        <img
          v-if="remate.lote.foto"
          :src="remate.lote.foto"
          alt="Foto del lote"
          class="w-full max-w-md rounded shadow"
        />
        <p v-else class="text-gray-500 italic">Sin imagen disponible</p>
      </div>

      <p class="text-gray-700 mb-2"><strong>Lote:</strong> {{ remate.lote_id }}</p>
      <p class="text-gray-700 mb-2">
        <strong>Tiempo restante:</strong> {{ tiempoRestante }}
      </p>
      <p class="text-gray-700 mb-4">
        <strong>Puja actual:</strong> Bs {{ remate.puja_actual ? remate.puja_actual : '0' }}
      </p>

      <div v-if="tiempoRestante === 'Finalizado'" class="text-red-600 font-bold">
        El remate ha finalizado.
      </div>

      <div v-else>
        <label class="block mb-2 font-semibold" for="pujaNueva">Ingresar nueva puja (Bs):</label>
        <input
          v-model.number="pujaNueva"
          type="number"
          :min="pujaMinima"
          id="pujaNueva"
          class="border rounded px-3 py-2 w-full max-w-xs mb-4"
          :disabled="pujaEnviando"
        />

        <button
          @click="enviarPuja"
          :disabled="pujaEnviando || pujaNueva < pujaMinima"
          class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded"
        >
          {{ pujaEnviando ? 'Enviando...' : 'Enviar Puja' }}
        </button>
      </div>
    </div>

    <!-- Footer siempre abajo -->
    <Footer :visits="visits" />
  </div>
</template>


<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import { usePage } from '@inertiajs/vue3'
import Header from './Header.vue';
const { props } = usePage();
const isAuthenticated = computed(() => !!props.auth?.user);
const page = usePage()
const remate = ref(page.props.remate)
const remateId = remate.value.id
import Footer from './Footer.vue';
const pujaNueva = ref(0)
const pujaEnviando = ref(false)
const tiempoRestante = ref('')

// Función para calcular tiempo restante
const calcularTiempoRestante = (fin) => {
  const finTime = new Date(fin)
  const now = new Date()
  const diff = finTime - now

  if (diff <= 0) return 'Finalizado'

  const horas = Math.floor(diff / (1000 * 60 * 60))
  const minutos = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))
  const segundos = Math.floor((diff % (1000 * 60)) / 1000)

  return `${horas}h ${minutos}m ${segundos}s`
}

const actualizarTiempo = () => {
  if (remate.value) {
    tiempoRestante.value = calcularTiempoRestante(remate.value.fin)
  }
}

// Computed para la puja mínima
const pujaMinima = computed(() => {
  if (!remate.value) return 0
  return remate.value.puja_actual + 100
})

// Función para refrescar remate desde backend
const cargarRemate = async () => {
  try {
    const response = await axios.get(`/api/remates/${remateId}`) // Cambia a la ruta API correcta que retorne JSON
      remate.value = response.data
    console.log('Remate cargado:', remate.value)
    actualizarTiempo()
    pujaNueva.value = pujaMinima.value
  } catch (error) {
    alert('Error al cargar el remate')
  }
}

// Función para enviar la puja
const enviarPuja = async () => {
  if (pujaNueva.value < pujaMinima.value) {
    alert(`La puja debe ser al menos Bs ${pujaMinima.value}`)
    return
  }

  pujaEnviando.value = true
  try {
await axios.post(`/landing/remates/${remateId}/pujar`,
    {
        puja: pujaNueva.value
   },
  { headers: { 'Accept': 'application/json' } }
)


    alert('Puja enviada correctamente')
    await cargarRemate() // Actualizamos info del remate luego de enviar la puja
  } catch (error) {
  if (
    error.response &&
    error.response.data &&
    error.response.data.error
  ) {
    alert(error.response.data.error)
  } else {
    alert('Error inesperado al enviar la puja')
    console.error(error)
  }
}

 finally {
    pujaEnviando.value = false
  }
}

onMounted(() => {
  cargarRemate()
  setInterval(actualizarTiempo, 1000)
})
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
  const savedTheme = localStorage.getItem('theme') || 'adulto';
  applyTheme(savedTheme);
});

 // Lógica para manejar el tema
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
setInterval(HSThemeAppearance.setThemeBasedOnTime(), 3000);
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
