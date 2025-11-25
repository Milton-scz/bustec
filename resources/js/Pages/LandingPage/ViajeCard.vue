<template>
  <div class="bg-gray-100 rounded-lg shadow-md p-3 hover:shadow-lg transition transform hover:-translate-y-0.5 max-w-xs mx-auto">
    <img
      v-if="viaje.vehiculo && viaje.vehiculo.foto"
      :src="viaje.vehiculo.foto"
      alt="Foto del vehículo"
      class="mb-2 rounded w-full object-cover h-32"
    />
    <h3 class="text-lg font-semibold mb-2 truncate">
      {{ viaje.ruta.origen.nombre }} - {{ viaje.ruta.destino.nombre }}
    </h3>
    <p class="text-gray-600 text-sm mb-3">Fecha salida: {{ formattedFechaSalida }}</p>
    <button
      @click="$emit('comprar', viaje.id)"
      class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1.5 px-3 rounded-full text-sm"
    >
      Comprar
    </button>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps(['viaje'])

const formattedFechaSalida = computed(() => {
  if (!props.viaje.fecha_salida) return ''
  const date = new Date(props.viaje.fecha_salida)
  return date.toLocaleDateString('es-ES', { day: '2-digit', month: 'long', year: 'numeric' })
})
</script>
