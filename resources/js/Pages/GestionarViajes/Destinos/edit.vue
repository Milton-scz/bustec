<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';

const page = usePage();
const destino = ref(page.props.destino);

const form = useForm({
  nombre: destino.value.nombre,
  descripcion: destino.value.descripcion,
});

const submitForm = () => {
  form.post(route('admin.destinos.update', { destino: destino.value.id }), {
    onSuccess: () => {
      console.log('Destino actualizado exitosamente');
    },
    onError: () => {
      console.error('Hubo un error al actualizar el destino');
    },
  });
};
</script>

<template>
  <Head title="Editar Destino" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Editar Destino</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm">
              <div class="space-y-4">
                <!-- Campo Nombre -->
                <div>
                  <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                  <input
                    v-model="form.nombre"
                    type="text"
                    id="nombre"
                    name="nombre"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    required
                  />
                  <p v-if="form.errors.nombre" class="text-red-500 text-sm mt-1">{{ form.errors.nombre }}</p>
                </div>

                <!-- Campo Descripción -->
                <div>
                  <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción</label>
                  <input
                    v-model="form.descripcion"
                    type="text"
                    id="descripcion"
                    name="descripcion"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    required
                  />
                  <p v-if="form.errors.descripcion" class="text-red-500 text-sm mt-1">{{ form.errors.descripcion }}</p>
                </div>
              </div>

              <div class="mt-6 flex items-center justify-end">
                <button
                  type="submit"
                  class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition"
                  :disabled="form.processing"
                >
                  {{ form.processing ? 'Guardando...' : 'Guardar Cambios' }}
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
/* Puedes agregar estilos adicionales si deseas */
</style>
