<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
  choferes: Array,
  vehiculos: Array,
  rutas: Array,
});

const form = useForm({
  chofer_id: '',
  vehiculo_id: '',
  ruta_id: '',
  fecha_salida: '',
  hora_salida: '',
});

// Validación simple
const validateForm = () => {
  const errors = {};

  if (!form.chofer_id) errors.chofer_id = 'El chofer es obligatorio.';
  if (!form.vehiculo_id) errors.vehiculo_id = 'El vehículo es obligatorio.';
  if (!form.ruta_id) errors.ruta_id = 'La ruta es obligatoria.';
  if (!form.fecha_salida) errors.fecha_salida = 'La fecha de salida es obligatoria.';
  if (!form.hora_salida) errors.hora_salida = 'La hora de salida es obligatoria.';

  return errors;
};

const submitForm = () => {
  const errors = validateForm();

  if (Object.keys(errors).length > 0) {
    form.errors = errors;
    return;
  }

  form.post(route('admin.viajes.store'), {
    onSuccess: () => console.log('Viaje creado exitosamente'),
    onError: () => console.log('Error al crear viaje'),
  });
};
</script>

<template>
  <Head title="Crear Viaje" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Crear Viaje</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm">
              <div class="space-y-4">

                <!-- Chofer -->
                <div>
                  <label class="block text-sm font-medium text-gray-700">Chofer</label>
                  <select v-model="form.chofer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="" disabled>Seleccione un chofer</option>
                    <option v-for="chofer in props.choferes" :key="chofer.id" :value="chofer.id">{{ chofer.name }}</option>
                  </select>
                  <p v-if="form.errors.chofer_id" class="text-sm text-red-500 mt-2">{{ form.errors.chofer_id }}</p>
                </div>

                <!-- Vehículo -->
                <div>
                  <label class="block text-sm font-medium text-gray-700">Vehículo</label>
                  <select v-model="form.vehiculo_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="" disabled>Seleccione un vehículo</option>
                    <option v-for="vehiculo in props.vehiculos" :key="vehiculo.id" :value="vehiculo.id">{{ vehiculo.placa }}</option>
                  </select>
                  <p v-if="form.errors.vehiculo_id" class="text-sm text-red-500 mt-2">{{ form.errors.vehiculo_id }}</p>
                </div>

                <!-- Ruta -->
                <div>
                  <label class="block text-sm font-medium text-gray-700">Ruta</label>
                  <select v-model="form.ruta_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="" disabled>Seleccione una ruta</option>
                    <option v-for="ruta in props.rutas" :key="ruta.id" :value="ruta.id">
                      {{ ruta.origen.nombre }} → {{ ruta.destino.nombre }}
                    </option>
                  </select>
                  <p v-if="form.errors.ruta_id" class="text-sm text-red-500 mt-2">{{ form.errors.ruta_id }}</p>
                </div>

                <!-- Fecha de salida -->
                <div>
                  <label class="block text-sm font-medium text-gray-700">Fecha de salida</label>
                  <input v-model="form.fecha_salida" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.fecha_salida" class="text-sm text-red-500 mt-2">{{ form.errors.fecha_salida }}</p>
                </div>

                <!-- Hora de salida -->
                <div>
                  <label class="block text-sm font-medium text-gray-700">Hora de salida</label>
                  <input v-model="form.hora_salida" type="time" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.hora_salida" class="text-sm text-red-500 mt-2">{{ form.errors.hora_salida }}</p>
                </div>

              </div>

              <div class="mt-6 flex items-center justify-end">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Crear Viaje</button>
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
