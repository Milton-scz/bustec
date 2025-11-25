<script setup>
import { ref, watch, onMounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import Multiselect from 'vue-multiselect';
import 'vue-multiselect/dist/vue-multiselect.css';

const props = defineProps({
  productor: Object,
  productores: Array
});


const selectedProductor = ref(props.productor ?? { id: -1, nombre: '', cedula: '' });




const form = useForm({
  nombre: '',
  direccion: '',
  municipio: '',
  comunidad: '',
  provincia: '',
  productor_id: '',
});

// Cuando el componente se monta, asignamos el valor de la persona recibida:
onMounted(() => {
  if (props.productor) {
    selectedProductor.value = props.productor;
    form.productor_id = props.productor.id;  // Asignamos el id al formulario
  }
});

// También para asegurar que si se cambia `selectedPersona` (aunque aquí estará fijo),
// se mantenga actualizado el persona_id:
watch(selectedProductor, (newVal) => {
  form.productor_id = newVal ? newVal.id : '';
});

const submitForm = () => {
  form.post(route('admin.propiedades.store'), {
    onSuccess: () => {
      console.log('Propiedad creada exitosamente');
    },
    onError: (errors) => {
      console.error('Error al crear propiedad:', errors);
      alert('Error: ' + JSON.stringify(errors));
    },
  });
};
</script>

<template>
  <Head title="Crear Propiedad" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Crear Propiedad</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <form @submit.prevent="submitForm">
              <div class="space-y-4">
                <!-- Persona Asociada (fijo, no editable) -->
                <div>
                  <label class="block text-sm font-medium text-gray-700">Propietario</label>
                  <multiselect
                    v-model="selectedProductor"
                    :options="[selectedProductor]"
                    :searchable="false"
                    :close-on-select="true"
                    :clear-on-select="false"
                    :preserve-search="false"
                    label="nombre"
                    track-by="id"
                    placeholder="Propietario"
                    :custom-label="(productor) => `${productor.nombre} - CI: ${productor.cedula}`"
                    class="mt-1 block w-full"
                    :disabled="true"
                  />
                  <p v-if="form.errors.productor_id" class="text-sm text-red-500 mt-2">{{ form.errors.productor_id }}</p>
                </div>

                <!-- Los demás campos igual -->

                <div>
                  <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                  <input v-model="form.nombre" type="text" id="nombre" name="nombre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.nombre" class="text-sm text-red-500 mt-2">{{ form.errors.nombre }}</p>
                </div>

                <div>
                  <label for="direccion" class="block text-sm font-medium text-gray-700">Dirección</label>
                  <input v-model="form.direccion" type="text" id="direccion" name="direccion" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.direccion" class="text-sm text-red-500 mt-2">{{ form.errors.direccion }}</p>
                </div>

                <div>
                  <label for="municipio" class="block text-sm font-medium text-gray-700">Municipio</label>
                  <input v-model="form.municipio" type="text" id="municipio" name="municipio" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.municipio" class="text-sm text-red-500 mt-2">{{ form.errors.municipio }}</p>
                </div>

                <div>
                  <label for="comunidad" class="block text-sm font-medium text-gray-700">Comunidad</label>
                  <input v-model="form.comunidad" type="text" id="comunidad" name="comunidad" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.comunidad" class="text-sm text-red-500 mt-2">{{ form.errors.comunidad }}</p>
                </div>

                <div>
                  <label for="provincia" class="block text-sm font-medium text-gray-700">Provincia</label>
                  <input v-model="form.provincia" type="text" id="provincia" name="provincia" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                  <p v-if="form.errors.provincia" class="text-sm text-red-500 mt-2">{{ form.errors.provincia }}</p>
                </div>

                <div class="mt-6 flex items-center justify-end">
                  <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md">Agregar Propiedad</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
