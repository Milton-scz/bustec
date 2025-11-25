<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Inertia } from "@inertiajs/inertia";

const page = usePage();

// Datos de destinos
const destinosData = ref(page.props.destinos || {});
const destinos = ref(destinosData.value.data || []);
const currentPage = ref(destinosData.value.current_page || 1);
const lastPage = ref(destinosData.value.last_page || 1);

// Actualizar lista al eliminar
const onDeleteSuccess = (e) => {
  destinos.value = e.props.destinos.data;
};

// Cambiar de página
const changePage = (url) => {
  if (url) {
    Inertia.get(url, {}, { preserveState: true, replace: true });
  }
};

// Cálculo de páginas visibles (máximo 3 botones numerados)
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

  return destinosData.value.links.filter((link) => {
    if (isNaN(link.label)) return false;
    const pageNumber = Number(link.label);
    return pageNumber >= startPage && pageNumber <= endPage;
  });
});
</script>

<template>
  <Head title="Destinos" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Destinos</h2>
    </template>

    <div>
      <!-- Tabla -->
      <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
              <section id="contenido_principal">
                <!-- Botón crear -->
                <div class="mb-4">
                  <Link :href="route('admin.destinos.create')" method="get" as="button" class="bg-blue-500 text-white px-4 py-2 rounded">
                    Crear Destino
                  </Link>
                </div>

                <!-- Tabla -->
                <div class="overflow-auto border border-gray-300 rounded-lg">
                  <table class="table table-bordered table-striped w-full">
                    <thead style="background-color: #dff1ff;">
                      <tr>
                        <th class="text-center">N°</th>
                        <th class="text-center">Nombre</th>
                        <th class="text-center">Descripción</th>
                        <th class="text-center">Acción</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="destino in destinos" :key="destino.id">
                        <td class="text-center">{{ destino.id }}</td>
                        <td class="text-center">{{ destino.nombre }}</td>
                        <td class="text-center">{{ destino.descripcion }}</td>
                        <td class="text-center">
                          <Link :href="route('admin.destinos.edit', destino)" method="get" class="bg-yellow-500 text-white p-2 rounded" as="button">Editar</Link>
                          <Link
                            @success="onDeleteSuccess"
                            :href="route('admin.destinos.destroy', destino)"
                            method="delete"
                            class="bg-red-500 text-white p-2 rounded ml-2"
                            as="button"
                          >Eliminar</Link>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Paginación -->
                <div class="mt-4 flex justify-center gap-2">
                  <button
                    v-if="destinosData.prev_page_url"
                    @click="changePage(destinosData.prev_page_url)"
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
                    v-if="destinosData.next_page_url"
                    @click="changePage(destinosData.next_page_url)"
                    class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
                  >
                    Siguiente
                  </button>
                </div>
              </section>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
