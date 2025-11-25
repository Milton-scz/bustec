<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Inertia } from "@inertiajs/inertia";

const page = usePage();

// Datos de asientos
const asientosData = ref(page.props.asientos || {});
const asientos = ref(asientosData.value.data || []);
const currentPage = ref(asientosData.value.current_page || 1);
const lastPage = ref(asientosData.value.last_page || 1);

// Función para cambiar de página
const changePage = (url) => {
  if (url) {
    Inertia.get(url, {}, { preserveState: true, replace: true });
  }
};

// Cálculo de páginas visibles (máximo 3 botones)
const visiblePages = computed(() => {
  let startPage = currentPage.value - 1;
  let endPage = currentPage.value + 1;

  if (startPage < 1) {
    startPage = 1;
    endPage = Math.min(3, lastPage.value);
  }

  if (endPage > lastPage.value) {
    endPage = lastPage.value;
    startPage = Math.max(lastPage.value - 2, 1);
  }

  return asientosData.value.links.filter((link) => {
    if (isNaN(link.label)) return false;
    const pageNumber = Number(link.label);
    return pageNumber >= startPage && pageNumber <= endPage;
  });
});

// Manejo de eliminación
const onDeleteSuccess = (e) => {
  asientos.value = e.props.asientos.data;
};
</script>

<template>
<Head title="Asientos" />

<AuthenticatedLayout>
  <template #header>
    <h2 class="text-xl font-semibold leading-tight text-gray-800">Asientos</h2>
  </template>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">

          <!-- Botón crear asiento -->
          <div class="mb-4">
            <Link :href="route('admin.asientos.create')" method="get" as="button" class="bg-blue-500 text-white px-4 py-2 rounded">
              Crear Asiento
            </Link>
          </div>

          <!-- Tabla de asientos -->
          <div class="overflow-auto">
            <table class="table table-bordered table-striped w-full">
              <thead class="bg-dff1ff">
                <tr>
                  <th class="text-center">ID</th>
                  <th class="text-center">Vehículo</th>
                  <th class="text-center">Número de asiento</th>
                  <th class="text-center">Estado</th>
                  <th class="text-center">Acción</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="asiento in asientos" :key="asiento.id">
                  <td class="text-center">{{ asiento.id }}</td>
                  <td class="text-center">{{ asiento.vehiculo.placa }}</td>
                  <td class="text-center">{{ asiento.numero }}</td>
                  <td class="text-center"
                      :class="[
                        'font-semibold px-2 py-1 rounded',
                        asiento.estado === 1 ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800'
                      ]"
                  >
                    {{ asiento.estado === 1 ? 'Activo' : 'Inactivo' }}
                  </td>
                  <td class="text-center">
                    <Link :href="route('admin.asientos.edit', asiento)" method="get" class="bg-yellow-500 text-white p-2 rounded" as="button">Editar</Link>
                    <Link @success="onDeleteSuccess" :href="route('admin.asientos.destroy', asiento)" method="delete" class="bg-red-500 text-white p-2 rounded" as="button">Eliminar</Link>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Paginación -->
          <div class="mt-4 flex justify-center gap-2">
            <button v-if="asientosData.prev_page_url" @click="changePage(asientosData.prev_page_url)" class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200">Anterior</button>

            <button v-for="link in visiblePages" :key="link.url" @click="changePage(link.url)" :disabled="!link.url || link.active"
                    class="px-4 py-2 rounded border"
                    :class="{'bg-blue-500 text-white': link.active, 'bg-gray-100 text-gray-600 hover:bg-gray-200': !link.active}">
              {{ link.label }}
            </button>

            <button v-if="asientosData.next_page_url" @click="changePage(asientosData.next_page_url)" class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200">Siguiente</button>
          </div>

        </div>
      </div>
    </div>
  </div>

</AuthenticatedLayout>
</template>
