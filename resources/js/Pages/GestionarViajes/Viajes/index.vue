<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Inertia } from '@inertiajs/inertia';

// 🔹 Datos del backend
const page = usePage();

// 🔹 Inicializamos viajesData con valores por defecto para evitar errores
const viajesData = ref({
  data: [],
  current_page: 1,
  last_page: 1,
  prev_page_url: null,
  next_page_url: null,
  links: [],
  ...page.props.viajes
});

const viajes = ref(viajesData.value.data || []);
console.log('Viajes cargados:', viajes.value);
const currentPage = ref(viajesData.value.current_page || 1);
const lastPage = ref(viajesData.value.last_page || 1);

// 🔹 Función para cambiar de página
const changePage = (url) => {
  if (url) {
    Inertia.get(url, {}, { preserveState: true, replace: true });
  }
};

// 🔹 Calcular páginas visibles (máximo 3 botones)
const visiblePages = computed(() => {
  const links = viajesData.value.links || [];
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

  return links.filter(link => {
    if (isNaN(link.label)) return false;
    const pageNumber = Number(link.label);
    return pageNumber >= startPage && pageNumber <= endPage;
  });
});

// 🔹 Actualizar listado al eliminar
const onDeleteSuccess = (e) => {
  if (e.props && e.props.viajes) {
    viajesData.value = {
      data: e.props.viajes.data || [],
      current_page: e.props.viajes.current_page || 1,
      last_page: e.props.viajes.last_page || 1,
      prev_page_url: e.props.viajes.prev_page_url || null,
      next_page_url: e.props.viajes.next_page_url || null,
      links: e.props.viajes.links || []
    };
    viajes.value = viajesData.value.data;
    currentPage.value = viajesData.value.current_page;
    lastPage.value = viajesData.value.last_page;
  }
};
</script>

<template>
  <Head title="Viajes" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Viajes
      </h2>
    </template>

    <div class="py-12">
      <div class="w-full px-4">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">

            <div class="mb-4">
              <Link
                :href="route('admin.viajes.create')"
                method="get"
                as="button"
                class="bg-blue-500 text-white px-4 py-2 rounded"
              >
                Crear Viaje
              </Link>
            </div>

            <table class="table-auto w-full border-collapse border border-gray-300">
              <thead class="bg-blue-100">
                <tr>
                  <th class="px-4 py-2 text-center">#</th>
                  <th class="px-4 py-2 text-center">Chofer</th>
                  <th class="px-4 py-2 text-center">Vehículo</th>
                  <th class="px-4 py-2 text-center">Ruta</th>
                  <th class="px-4 py-2 text-center">Fecha Salida</th>
                  <th class="px-4 py-2 text-center">Hora Salida</th>
                  <th class="px-4 py-2 text-center">Acciones</th>
                </tr>
              </thead>

              <tbody>
                <tr v-for="viaje in viajes" :key="viaje.id" class="border-t text-center">
                  <td>{{ viaje.id }}</td>
                  <td>{{ viaje.chofer?.name || '—' }}</td>
                  <td>{{ viaje.vehiculo?.placa || '—' }}</td>
                  <td>{{ viaje.ruta?.origen?.nombre || '—' }} → {{ viaje.ruta?.destino?.nombre || '—' }}</td>
                  <td>{{ viaje.fecha_salida }}</td>
                  <td>{{ viaje.hora_salida }}</td>
                  <td>
                    <Link
                      :href="route('admin.viajes.edit', viaje.id)"
                      method="get"
                      class="bg-yellow-500 text-white p-2 rounded mx-1"
                      as="button"
                    >
                      Editar
                    </Link>
                    <Link
                      @success="onDeleteSuccess"
                      :href="route('admin.viajes.destroy', viaje.id)"
                      method="delete"
                      as="button"
                      class="bg-red-500 text-white p-2 rounded mx-1"
                    >
                      Eliminar
                    </Link>
                  </td>
                </tr>

                <tr v-if="viajes.length === 0">
                  <td colspan="7" class="text-center py-4">No hay viajes disponibles.</td>
                </tr>
              </tbody>
            </table>

            <!-- Paginación -->
            <div class="mt-4 flex justify-center gap-2">
              <button
                v-if="viajesData.value?.prev_page_url"
                @click="changePage(viajesData.value.prev_page_url)"
                class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
              >
                Anterior
              </button>

              <button
                v-for="link in visiblePages"
                :key="link.url"
                @click="changePage(link.url)"
                :disabled="!link.url || link.active"
                class="px-4 py-2 rounded border"
                :class="{
                  'bg-blue-500 text-white': link.active,
                  'bg-gray-100 text-gray-600 hover:bg-gray-200': !link.active
                }"
              >
                {{ link.label }}
              </button>

              <button
                v-if="viajesData.value?.next_page_url"
                @click="changePage(viajesData.value.next_page_url)"
                class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
              >
                Siguiente
              </button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
