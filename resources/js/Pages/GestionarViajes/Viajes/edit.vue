<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';

const page = usePage();

const props = defineProps({
  choferes: Array,
  vehiculos: Array,
  rutas: Array
});

const viaje = ref(page.props.viaje || {});
console.log('Viaje cargado para edición:', viaje.value);
const form = useForm({
  chofer_id: viaje.value.chofer_id || '',
  vehiculo_id: viaje.value.vehiculo_id || '',
  ruta_id: viaje.value.ruta_id || '',
  fecha_salida: viaje.value.fecha_salida || '',
  hora_salida: viaje.value.hora_salida || ''
});

const submitForm = () => {
  form.post(route('admin.viajes.update', { viaje: viaje.value.id }), {
    data: form,
    onSuccess: () => {
      console.log('Viaje actualizado exitosamente');
    },
    onError: () => {
      console.log('Hubo un error al actualizar el viaje');
    },
  });
};
</script>

<template>
  <Head title="Editar Viaje" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Editar Viaje</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm">
              <div class="space-y-4">
                <!-- Chofer -->
                <div>
                  <label for="chofer_id" class="block text-sm font-medium text-gray-700">Chofer</label>
                  <select v-model="form.chofer_id" id="chofer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="" disabled>Seleccione un chofer</option>
                    <option v-for="chofer in props.choferes" :key="chofer.id" :value="chofer.id">{{ chofer.nombre }}</option>
                  </select>
                </div>

                <!-- Vehículo -->
                <div>
                  <label for="vehiculo_id" class="block text-sm font-medium text-gray-700">Vehículo</label>
                  <select v-model="form.vehiculo_id" id="vehiculo_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="" disabled>Seleccione un vehículo</option>
                    <option v-for="vehiculo in props.vehiculos" :key="vehiculo.id" :value="vehiculo.id">{{ vehiculo.placa }}</option>
                  </select>
                </div>

                <!-- Ruta -->
                <div>
                  <label for="ruta_id" class="block text-sm font-medium text-gray-700">Ruta</label>
                  <select v-model="form.ruta_id" id="ruta_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="" disabled>Seleccione una ruta</option>
                    <option v-for="ruta in props.rutas" :key="ruta.id" :value="ruta.id">
                      {{ ruta.origen.nombre }} → {{ ruta.destino.nombre }}
                    </option>
                  </select>
                </div>

                <!-- Fecha de salida -->
                <div>
                  <label for="fecha_salida" class="block text-sm font-medium text-gray-700">Fecha de salida</label>
                  <input v-model="form.fecha_salida" type="date" id="fecha_salida" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required />
                </div>

                <!-- Hora de salida -->
                <div>
                  <label for="hora_salida" class="block text-sm font-medium text-gray-700">Hora de salida</label>
                  <input v-model="form.hora_salida" type="time" id="hora_salida" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required />
                </div>

              </div>

              <div class="mt-6 flex items-center justify-end">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Guardar Cambios</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
/* Estilos adicionales si los necesitas */
</style>
