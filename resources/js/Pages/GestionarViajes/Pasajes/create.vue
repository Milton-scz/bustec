<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
  viajes: Array, // trae los viajes con vehículo, asientos y ruta->destino
});

const form = useForm({
  venta_id: null,   // siempre inicia como null
  viaje_id: '',
  asiento_id: '',
  precio: '',
  estado: 0,        // siempre disponible al crear
});

const vehiculoAsientos = ref([]);

// Actualizar asientos disponibles cuando se selecciona un viaje
watch(() => form.viaje_id, (viajeId) => {
  const viaje = props.viajes.find(v => v.id == viajeId);
  if (viaje && viaje.vehiculo) {
    vehiculoAsientos.value = viaje.vehiculo.asientos;
  } else {
    vehiculoAsientos.value = [];
  }
});

const submitForm = () => {
  form.post(route('admin.pasajes.store'), {
    onSuccess: () => console.log('Pasaje creado exitosamente'),
    onError: () => console.log('Error al crear pasaje'),
  });
};
</script>

<template>
  <Head title="Crear Pasaje" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Crear Pasaje</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">

          <form @submit.prevent="submitForm" class="space-y-4">

            <!-- Venta ID oculto o null -->
            <input v-model="form.venta_id" type="hidden" />

            <!-- Selección de viaje -->
            <div>
              <label for="viaje_id" class="block text-sm font-medium">Viaje</label>
              <select v-model="form.viaje_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Seleccionar viaje</option>
                <option v-for="viaje in viajes" :key="viaje.id" :value="viaje.id">
                  Ruta: {{ viaje.ruta.nombre }} - Destino: {{ viaje.ruta.destino.nombre }} - Vehículo: {{ viaje.vehiculo?.placa || 'N/A' }}
                </option>
              </select>
            </div>

            <!-- Selección de asiento -->
            <div v-if="vehiculoAsientos.length">
              <label for="asiento_id" class="block text-sm font-medium">Asiento</label>
              <select v-model="form.asiento_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Seleccionar asiento</option>
                <option v-for="asiento in vehiculoAsientos" :key="asiento.id" :value="asiento.id">
                  {{ asiento.numero }} - {{ asiento.tipo }}
                </option>
              </select>
            </div>

            <!-- Precio -->
            <div>
              <label for="precio" class="block text-sm font-medium">Precio</label>
              <input v-model="form.precio" type="number" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
            </div>

            <!-- Botón enviar -->
            <div class="flex justify-end">
              <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Agregar Pasaje</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
