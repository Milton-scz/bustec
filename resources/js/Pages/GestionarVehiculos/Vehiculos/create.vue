<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import FileInput from '@/Components/FileInput.vue';

// Formulario para crear vehículo
const form = useForm({
  placa: '',
  capacidad: 0,
  estado: 1, // 1=Activo, 0=Inactivo
  foto: null,
});

// Imagen
const onSelectImagen = (e) => {
    const files = e.target.files;
    if (files.length) {
        form.foto = files[0];
    }
};

// Submit
const submitForm = () => {
  form.post(route('admin.vehiculos.store'), {
    onSuccess: () => console.log('Vehículo creado exitosamente'),
    onError: () => console.log('Error al crear vehículo'),
  });
};
</script>

<template>
  <Head title="Crear Vehículo" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Crear Vehículo</h2>
    </template>

    <div class="py-12">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm" class="space-y-4">

              <!-- Placa -->
              <div>
                <label for="placa" class="block text-sm font-medium text-gray-700">Placa</label>
                <input
                  v-model="form.placa"
                  type="text"
                  id="placa"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                />
                <p v-if="form.errors.placa" class="text-sm text-red-500 mt-2">{{ form.errors.placa }}</p>
              </div>

              <!-- Capacidad -->
              <div>
                <label for="capacidad" class="block text-sm font-medium text-gray-700">Capacidad</label>
                <input
                  v-model="form.capacidad"
                  type="number"
                  min="1"
                  id="capacidad"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                />
                <p v-if="form.errors.capacidad" class="text-sm text-red-500 mt-2">{{ form.errors.capacidad }}</p>
              </div>

              <!-- Estado -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <button
                  @click="form.estado = form.estado === 1 ? 0 : 1"
                  :class="[
                    'relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none',
                    form.estado === 1 ? 'bg-green-600' : 'bg-gray-300'
                  ]"
                  type="button"
                >
                  <span
                    :class="[
                      'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                      form.estado === 1 ? 'translate-x-6' : 'translate-x-1'
                    ]"
                  />
                </button>
                <span class="ml-2 text-sm text-gray-600">{{ form.estado === 1 ? 'Activo' : 'Inactivo' }}</span>
              </div>

              <!-- Foto -->
              <div>
                <label for="foto" class="block text-sm font-medium text-gray-700">Imagen</label>
                <FileInput name="foto" @change="onSelectImagen" />
                <p v-if="form.errors.foto" class="text-sm text-red-500 mt-2">{{ form.errors.foto }}</p>
              </div>

              <div class="mt-6 flex items-center justify-end">
                <button
                  type="submit"
                  class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md"
                  :disabled="form.processing"
                >
                  Crear Vehículo
                </button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
/* Estilos opcionales */
</style>
