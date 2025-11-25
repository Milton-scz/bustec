<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Inertia } from "@inertiajs/inertia";

const page = usePage();

// Datos
const vehiculosData = ref(page.props.vehiculos || {});
const vehiculos = ref(vehiculosData.value.data || []);
const currentPage = ref(vehiculosData.value.current_page || 1);
const lastPage = ref(vehiculosData.value.last_page || 1);

// Función para cambiar de página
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

  return vehiculosData.value.links.filter((link) => {
    if (isNaN(link.label)) return false;
    const pageNumber = Number(link.label);
    return pageNumber >= startPage && pageNumber <= endPage;
  });
});

// Manejo de eliminación
const onDeleteSuccess = (e) => {
  vehiculos.value = e.props.vehiculos.data;
};
</script>

<template>
<Head title="Vehículos" />

<AuthenticatedLayout>
  <template #header>
    <h2 class="text-xl font-semibold leading-tight text-gray-800">Vehículos</h2>
  </template>

  <div>
    <div class="max-w-8xl mx-auto">
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
          <section id="contenido_principal">
            <div class="col-md-12 mb-4">
              <Link :href="route('admin.vehiculos.create')" method="get" as="button" class="bg-blue-500 text-white px-4 py-2 rounded">
                Crear Vehículo
              </Link>
            </div>

            <div class="col-md-12">
              <div class="box box-default" style="border: 1px solid #0c0c0c;">
                <div class="max-w-8xl mx-auto sm:px-6 lg:px-8" style="padding: 10px;">
                  <div style="height: 100%; overflow: auto;">
                    <table class="table table-bordered table-condensed table-striped" style="width: 100%;">
                  <thead style="background-color: #dff1ff;">
  <tr>
    <th style="text-align: center;">ID</th>
    <th style="text-align: center;">Placa</th>
    <th style="text-align: center;">Capacidad</th>
    <th style="text-align: center;">Estado</th>
    <th style="text-align: center;">Foto</th> <!-- nueva columna -->
    <th style="text-align: center;">Acción</th>
  </tr>
</thead>

<tbody>
  <tr v-for="vehiculo in vehiculos" :key="vehiculo.id">
    <td style="text-align: center;">{{ vehiculo.id }}</td>
    <td style="text-align: center;">{{ vehiculo.placa }}</td>
    <td style="text-align: center;">{{ vehiculo.capacidad }}</td>
    <td style="text-align: center;" :class="{
          'bg-green-200 text-green-800': vehiculo.estado === 1,
          'bg-red-200 text-red-800': vehiculo.estado === 0
        }" class="font-semibold px-2 py-1 rounded">
      {{ vehiculo.estado === 1 ? 'Activo' : 'Inactivo' }}
    </td>

    <!-- Imagen en cuadro pequeño -->
  <!-- Imagen en cuadro pequeño centrada -->
<td style="text-align: center; display: flex; justify-content: center; align-items: center;">
  <img
    :src="vehiculo.foto"
    alt="Foto Vehículo"
    style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
  />
</td>


    <td style="text-align: center;">
      <Link :href="route('admin.vehiculos.edit', vehiculo)" method="get" class="bg-yellow-500 text-white p-2 rounded" as="button">Editar</Link>
      <Link @success="onDeleteSuccess" :href="route('admin.vehiculos.destroy', vehiculo)" method="delete" class="bg-red-500 text-white p-2 rounded" as="button">Eliminar</Link>
    </td>
  </tr>
</tbody>

                    </table>

                    <!-- Paginación -->
                    <div class="mt-4 flex justify-center gap-2">
                      <button
                        v-if="vehiculosData.prev_page_url"
                        @click="changePage(vehiculosData.prev_page_url)"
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
                          'bg-gray-100 text-gray-600 hover:bg-gray-200': !link.active,
                        }"
                      >
                        {{ link.label }}
                      </button>

                      <button
                        v-if="vehiculosData.next_page_url"
                        @click="changePage(vehiculosData.next_page_url)"
                        class="px-4 py-2 rounded border bg-gray-100 text-gray-600 hover:bg-gray-200"
                      >Siguiente</button>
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
