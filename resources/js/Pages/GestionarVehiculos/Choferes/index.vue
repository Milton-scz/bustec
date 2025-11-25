<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Inertia } from "@inertiajs/inertia";

const page = usePage();

// 🔹 Datos de choferes (solo usuarios con rol 'chofer')
// Inicializamos propiedades vacías para evitar errores al renderizar
const choferesData = ref(page.props.choferes || {
  data: [],
  links: [],
  prev_page_url: null,
  next_page_url: null,
  current_page: 1,
  last_page: 1
});

const choferes = ref(choferesData.value.data || []);
const currentPage = ref(choferesData.value.current_page || 1);
const lastPage = ref(choferesData.value.last_page || 1);

// 🔹 Función para cambiar de página
const changePage = (url) => {
  if (url) {
    Inertia.get(url, {}, { preserveState: true, replace: true });
  }
};

// 🔹 Calcular páginas visibles (máx. 3 botones)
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

  return choferesData.value.links?.filter((link) => {
    if (isNaN(link.label)) return false;
    const pageNumber = Number(link.label);
    return pageNumber >= startPage && pageNumber <= endPage;
  }) || [];
});

// 🔹 Al eliminar, recargar listado
const onDeleteSuccess = (e) => {
  choferes.value = e.props.choferes?.data || [];
  choferesData.value = e.props.choferes || choferesData.value;
  currentPage.value = choferesData.value.current_page || 1;
  lastPage.value = choferesData.value.last_page || 1;
};
</script>

<template>
  <Head title="Choferes" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Choferes</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">

            <!-- Botón Crear -->
            <div class="mb-4">
              <Link :href="route('admin.choferes.create')" method="get" as="button" class="bg-blue-500 text-white px-4 py-2 rounded">
                Crear Chofer
              </Link>
            </div>

            <!-- Tabla de choferes -->
            <table class="table-auto w-full border-collapse border border-gray-300">
              <thead class="bg-blue-100">
                <tr>
                  <th class="px-4 py-2 text-center">#</th>
                  <th class="px-4 py-2 text-center">Nombre</th>
                  <th class="px-4 py-2 text-center">Email</th>
                  <th class="px-4 py-2 text-center">Celular</th>
                  <th class="px-4 py-2 text-center">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="chofer in choferes" :key="chofer.id" class="border-t text-center">
                  <td>{{ chofer.id }}</td>
                  <td>{{ chofer.name }}</td>
                  <td>{{ chofer.email }}</td>
                  <td>{{ chofer.celular }}</td>
                  <td>
                    <Link :href="route('admin.choferes.edit', chofer.id)" method="get" class="bg-yellow-500 text-white p-2 rounded mx-1" as="button">
                      Editar
                    </Link>
                    <Link @success="onDeleteSuccess" :href="route('admin.choferes.destroy', chofer.id)" method="delete" class="bg-red-500 text-white p-2 rounded mx-1" as="button">
                      Eliminar
                    </Link>
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- Paginación -->
            <div class="mt-4 flex justify-center gap-2">
              <button
                v-if="choferesData.value?.prev_page_url"
                @click="changePage(choferesData.value.prev_page_url)"
                class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
              >Anterior</button>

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
                v-if="choferesData.value?.next_page_url"
                @click="changePage(choferesData.value.next_page_url)"
                class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
              >Siguiente</button>
            </div>

          </div>
        </div>
      </div>
    </div>

  </AuthenticatedLayout>
</template>
