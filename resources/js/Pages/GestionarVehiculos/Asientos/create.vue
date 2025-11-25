<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';

const page = usePage();

// Formulario para crear asiento
const form = useForm({
  vehiculo_id: '',
  numero: '',
  estado: 1, // activo por defecto
  tipo: '',  // campo nuevo
});

// Validación simple
const validateForm = () => {
  const errors = {};
  if (!form.vehiculo_id) errors.vehiculo_id = 'El vehículo es obligatorio.';
  if (!form.numero) errors.numero = 'El número de asiento es obligatorio.';
  if (form.numero && form.numero <= 0) errors.numero = 'El número debe ser mayor que 0.';
  if (!form.tipo) errors.tipo = 'El tipo de asiento es obligatorio.';
  return errors;
};

// Enviar formulario
const submitForm = () => {
  form.errors = {};
  const errors = validateForm();

  if (Object.keys(errors).length > 0) {
    form.errors = errors;
    return;
  }

  form.post(route('admin.asientos.store'), {
    onSuccess: () => console.log('Asiento creado exitosamente'),
    onError: () => console.log('Error al crear el asiento'),
  });
};
</script>

<template>
  <Head title="Crear Asiento" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Crear Asiento</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm" class="space-y-4">

              <!-- Seleccionar vehículo -->
              <div>
                <label class="block text-sm font-medium text-gray-700">Vehículo</label>
                <select v-model="form.vehiculo_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                  <option disabled value="">Seleccione un vehículo</option>
                  <option v-for="vehiculo in page.props.vehiculos" :key="vehiculo.id" :value="vehiculo.id">
                    {{ vehiculo.placa }}
                  </option>
                </select>
                <p v-if="form.errors.vehiculo_id" class="text-sm text-red-500 mt-2">{{ form.errors.vehiculo_id }}</p>
              </div>

              <!-- Número de asiento -->
              <div>
                <label class="block text-sm font-medium text-gray-700">Número de Asiento</label>
                <input type="number" v-model="form.numero" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                <p v-if="form.errors.numero" class="text-sm text-red-500 mt-2">{{ form.errors.numero }}</p>
              </div>

         <!-- Tipo de asiento -->


<div>
  <label for="tipo" class="block text-sm font-medium text-gray-700">Tipo de Asiento</label>
  <select v-model="form.tipo" id="tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
    <option disabled value="">Seleccione un tipo</option>
    <option value="normal">Normal</option>
    <option value="doble">Doble</option>
  </select>
  <p v-if="form.errors.tipo" class="text-sm text-red-500 mt-2">{{ form.errors.tipo }}</p>
</div>




              <!-- Estado -->
              <div>
                <label class="block text-sm font-medium text-gray-700">Estado</label>
                <select v-model="form.estado" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                  <option :value="1">Activo</option>
                  <option :value="0">Inactivo</option>
                </select>
              </div>

              <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Agregar</button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
