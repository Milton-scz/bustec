<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Inertia } from "@inertiajs/inertia";

const page = usePage();

// 🔹 Datos iniciales seguros con valores por defecto
const rutasData = ref(page.props.rutas || {
  data: [],
  current_page: 1,
  last_page: 1,
  prev_page_url: null,
  next_page_url: null,
  links: [],
});
const rutas = ref(rutasData.value.data || []);
const currentPage = ref(rutasData.value.current_page);
const lastPage = ref(rutasData.value.last_page);

// 🔹 Cambiar página
const changePage = (url) => {
  if (url) {
    Inertia.get(url, {}, { preserveState: true, replace: true });
  }
};

// 🔹 Páginas visibles (máx. 3 botones numerados)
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

  return rutasData.value.links?.filter(link => {
    if (isNaN(link.label)) return false;
    const pageNumber = Number(link.label);
    return pageNumber >= startPage && pageNumber <= endPage;
  }) || [];
});

// 🔹 Al eliminar, recargar listado completo
const onDeleteSuccess = (e) => {
  rutasData.value = e.props.rutas || rutasData.value;
  rutas.value = rutasData.value.data || [];
  currentPage.value = rutasData.value.current_page || 1;
  lastPage.value = rutasData.value.last_page || 1;
};
</script>

<template>
  <Head title="Rutas" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Rutas
      </h2>
    </template>

    <div class="py-12">
      <div class="w-full px-4">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <section id="contenido_principal">

              <!-- Crear ruta -->
              <div class="col-md-12 mb-4">
                <Link
                  :href="route('admin.rutas.create')"
                  method="get"
                  as="button"
                  class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                  Crear Ruta
                </Link>
              </div>

              <!-- Tabla de rutas -->
              <div class="w-full">
                <div class="box box-default border border-gray-300 rounded-md">
                  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 p-4">
                    <div style="height: 100%; overflow: auto;">
                      <table class="table-auto w-full border-collapse border border-gray-300">
                        <thead class="bg-blue-100">
                          <tr>
                            <th class="px-4 py-2 text-center">#</th>
                            <th class="px-4 py-2 text-center">Origen</th>
                            <th class="px-4 py-2 text-center">Destino</th>
                            <th class="px-4 py-2 text-center">Duración</th>
                            <th class="px-4 py-2 text-center">Acciones</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr v-for="ruta in rutas" :key="ruta.id" class="border-t text-center">
                            <td>{{ ruta.id }}</td>
                            <td>{{ ruta.origen?.nombre || '—' }}</td>
                            <td>{{ ruta.destino?.nombre || '—' }}</td>
                            <td>{{ ruta.duracion }} h</td>
                            <td>
                              <Link
                                :href="route('admin.rutas.edit', ruta.id)"
                                method="get"
                                class="bg-yellow-500 text-white p-2 rounded mx-1"
                                as="button"
                              >
                                Editar
                              </Link>
                              <Link
                                @success="onDeleteSuccess"
                                :href="route('admin.rutas.destroy', ruta.id)"
                                method="delete"
                                as="button"
                                class="bg-red-500 text-white p-2 rounded mx-1"
                              >
                                Eliminar
                              </Link>
                            </td>
                          </tr>
                        </tbody>
                      </table>

                      <!-- Paginación -->
                      <div class="mt-4 flex justify-center gap-2">
                        <button
                          v-if="rutasData.value?.prev_page_url"
                          @click="changePage(rutasData.value.prev_page_url)"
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
                            'bg-gray-100 text-gray-600 hover:bg-gray-200': !link.active,
                          }"
                        >
                          {{ link.label }}
                        </button>

                        <button
                          v-if="rutasData.value?.next_page_url"
                          @click="changePage(rutasData.value.next_page_url)"
                          class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
                        >
                          Siguiente
                        </button>
                      </div>

                    </div>
                  </div>
                </div>
              </div>

            </section>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
