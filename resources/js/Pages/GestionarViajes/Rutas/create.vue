<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import Multiselect from 'vue-multiselect';
import 'vue-multiselect/dist/vue-multiselect.css';

const props = defineProps({
  destinos: Array,
});

const origenSeleccionado = ref(null);
const destinoSeleccionado = ref(null);

const form = useForm({
  origen_id: '',
  destino_id: '',
  duracion: '',
});

watch(origenSeleccionado, (origen) => {
  form.origen_id = origen ? origen.id : '';
});

watch(destinoSeleccionado, (destino) => {
  form.destino_id = destino ? destino.id : '';
});

const submitForm = () => {
  form.post(route('admin.rutas.store'), {
    onSuccess: () => {
      console.log('Ruta creada exitosamente');
    },
    onError: (errors) => {
      console.error('Error al crear la ruta:', errors);
      alert('Error: ' + JSON.stringify(errors));
    },
  });
};
</script>

<template>
  <Head title="Crear Ruta" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Crear Ruta
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div
          class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
        >
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm">
              <div class="space-y-4">
                <!-- Origen -->
                <div>
                  <label class="block text-sm font-medium text-gray-700"
                    >Origen</label
                  >
                  <multiselect
                    v-model="origenSeleccionado"
                    :options="props.destinos"
                    label="nombre"
                    track-by="id"
                    placeholder="Selecciona el origen"
                    class="mt-1 block w-full"
                  />
                  <p
                    v-if="form.errors.origen_id"
                    class="text-sm text-red-500 mt-2"
                  >
                    {{ form.errors.origen_id }}
                  </p>
                </div>

                <!-- Destino -->
                <div>
                  <label class="block text-sm font-medium text-gray-700"
                    >Destino</label
                  >
                  <multiselect
                    v-model="destinoSeleccionado"
                    :options="props.destinos"
                    label="nombre"
                    track-by="id"
                    placeholder="Selecciona el destino"
                    class="mt-1 block w-full"
                  />
                  <p
                    v-if="form.errors.destino_id"
                    class="text-sm text-red-500 mt-2"
                  >
                    {{ form.errors.destino_id }}
                  </p>
                </div>

                <!-- Duración -->
                <div>
                  <label for="duracion" class="block text-sm font-medium text-gray-700">
                    Duración (horas o minutos)
                  </label>
                  <input
                    v-model="form.duracion"
                    type="number"
                    step="0.1"
                    id="duracion"
                    name="duracion"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                  />
                  <p v-if="form.errors.duracion" class="text-sm text-red-500 mt-2">
                    {{ form.errors.duracion }}
                  </p>
                </div>

                <!-- Botón -->
                <div class="mt-6 flex items-center justify-end">
                  <button
                    type="submit"
                    class="bg-green-500 text-white px-4 py-2 rounded-md"
                  >
                    Agregar Ruta
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped></style>
