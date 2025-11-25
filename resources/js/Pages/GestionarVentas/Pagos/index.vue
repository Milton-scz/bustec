<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const page = usePage();
const pagos = ref(page.props.pagos || []);

// Campo de búsqueda
const searchQuery = ref('');

// Lista filtrada de pagos según nombre o cédula
const pagosFiltrados = computed(() => {
    if (!searchQuery.value.trim()) return pagos.value;

    const query = searchQuery.value.trim().toLowerCase();

    return pagos.value.filter(pago => {
        const comprador = pago.venta?.comprador;
        if (!comprador) return false;

        const nombre = comprador.name?.toLowerCase() ?? '';
        const cedula = comprador.cedula?.toLowerCase() ?? '';

        return nombre.includes(query) || cedula.includes(query);
    });
});
</script>

<template>
    <Head title="Pagos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Pagos</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">

                        <!-- Buscador -->
                        <div class="mb-4">
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Buscar por nombre o cédula del comprador..."
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                            />
                        </div>

                        <!-- Tabla -->
                        <div class="overflow-auto">
                            <table class="min-w-full border border-gray-300 text-sm text-center">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border px-3 py-2">#</th>
                                        <th class="border px-3 py-2">Venta</th>
                                        <th class="border px-3 py-2">Comprador</th>
                                        <th class="border px-3 py-2">Cédula</th>
                                        <th class="border px-3 py-2">Monto (Bs)</th>
                                        <th class="border px-3 py-2">Método</th>
                                        <th class="border px-3 py-2">Estado</th>
                                        <th class="border px-3 py-2">Fecha Pago</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="pago in pagosFiltrados"
                                        :key="pago.id"
                                        class="hover:bg-gray-50"
                                    >
                                        <td class="border px-3 py-2">{{ pago.id }}</td>
                                        <td class="border px-3 py-2">#{{ pago.venta?.id ?? 'SN' }}</td>
                                        <td class="border px-3 py-2">{{ pago.venta?.comprador?.name ?? 'Sin comprador' }}</td>
                                        <td class="border px-3 py-2">{{ pago.venta?.comprador?.cedula ?? '—' }}</td>
                                        <td class="border px-3 py-2 font-semibold">{{ parseFloat(pago.monto).toFixed(2) }}</td>
                                        <td class="border px-3 py-2">
                                            <span v-if="pago.metodopago == 1">Efectivo</span>
                                            <span v-else-if="pago.metodopago == 2">Tarjeta</span>
                                            <span v-else-if="pago.metodopago == 3">Tigo Money</span>
                                            <span v-else-if="pago.metodopago == 4">QR</span>
                                            <span v-else>Otro</span>
                                        </td>
                                        <td class="border px-3 py-2" :class="pago.estado == 'pagado' || pago.estado == 2 ? 'text-green-600' : 'text-red-600'">
                                            {{ pago.estado == 'pagado' || pago.estado == 2 ? 'Pagado' : 'Pendiente' }}
                                        </td>
                                        <td class="border px-3 py-2">{{ pago.fechapago ?? '—' }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div v-if="!pagosFiltrados.length" class="text-center py-6 text-gray-500">
                                No hay pagos que coincidan con la búsqueda.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
