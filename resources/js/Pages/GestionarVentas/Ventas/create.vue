<script setup>
import { ref, watch } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// Props que Laravel enviará desde el controlador
const props = defineProps({
    clientes: Array, // lista de clientes
    viajes: Array,   // lista de viajes (con ruta, vehículo, etc.)
    pasajes: Object  // pasajes agrupados por viaje_id con su asiento
});

// Formulario de venta
const form = useForm({
    comprador_id: '', // cliente seleccionado
    viaje_id: '',
    pasaje_ids: [],   // varios pasajes seleccionados
    tipo_pago: 'contado',
    montototal: 0,
});

const pasajesFiltrados = ref([]);

// 🔁 Cuando se selecciona un viaje, cargar sus pasajes
watch(() => form.viaje_id, (nuevoViaje) => {
    if (!nuevoViaje) {
        pasajesFiltrados.value = [];
        form.pasaje_ids = [];
        form.montototal = 0;
        return;
    }
    pasajesFiltrados.value = props.pasajes[nuevoViaje] ?? [];
    form.pasaje_ids = [];
    form.montototal = 0;
});

// 🔁 Calcular monto total al cambiar los pasajes seleccionados
watch(() => form.pasaje_ids, (nuevos) => {
    if (!nuevos || nuevos.length === 0) {
        form.montototal = 0;
        return;
    }
    const seleccionados = pasajesFiltrados.value.filter(p => nuevos.includes(p.id));
    const total = seleccionados.reduce((acc, p) => acc + parseFloat(p.precio || 0), 0);
    form.montototal = total;
});

// 📨 Enviar formulario
const submit = () => {
    form.post(route('admin.ventas.store'), {
        onSuccess: () => {
            form.reset();
            pasajesFiltrados.value = [];
        },
    });
};
</script>

<template>
    <Head title="Crear Venta" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Crear Venta</h2>
        </template>

        <div class="max-w-4xl mx-auto py-6">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 space-y-6">
                <form @submit.prevent="submit" class="space-y-6">

                    <!-- Seleccionar cliente -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cliente</label>
                        <select v-model="form.comprador_id" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="">Seleccione un cliente</option>
                            <option v-for="c in props.clientes" :key="c.id" :value="c.id">
                                {{ c.name }} ({{ c.email }})
                            </option>
                        </select>
                    </div>

                    <!-- Seleccionar viaje -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Viaje</label>
                        <select v-model="form.viaje_id" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="">Seleccione un viaje</option>
                            <option v-for="viaje in props.viajes" :key="viaje.id" :value="viaje.id">
                                {{ viaje.ruta?.origen?.nombre }} → {{ viaje.ruta?.destino?.nombre }}
                                ({{ viaje.fecha_salida }} / {{ viaje.hora_salida }})
                                - {{ viaje.vehiculo?.placa ?? 'Sin vehículo' }}
                            </option>
                        </select>
                    </div>

                    <!-- Seleccionar varios pasajes -->
                    <div v-if="pasajesFiltrados.length">
                        <label class="block text-sm font-medium text-gray-700">Pasajes disponibles</label>
                        <select
                            v-model="form.pasaje_ids"
                            multiple
                            class="mt-1 block w-full border-gray-300 rounded-md h-48"
                        >
                            <option
                                v-for="p in pasajesFiltrados"
                                :key="p.id"
                                :value="p.id"
                            >
                                Asiento Nro {{ p.asiento?.numero ?? '—' }} —
                                Tipo: {{ p.asiento?.tipo ?? 'No definido' }} —
                                Precio: {{ p.precio }} Bs
                            </option>
                        </select>
                        <p class="text-sm text-gray-500 mt-1">
                            Mantén presionado <b>Ctrl</b> (Windows) o <b>Cmd</b> (Mac) para seleccionar varios.
                        </p>
                    </div>

                    <!-- Tipo de pago -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipo de Pago</label>
                        <select v-model="form.tipo_pago" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="contado">Contado</option>
                            <option value="credito">Crédito</option>
                        </select>
                    </div>

                    <!-- Monto total -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Monto Total</label>
                        <input
                            type="number"
                            v-model="form.montototal"
                            readonly
                            class="mt-1 block w-full border-gray-300 rounded-md bg-gray-100"
                        />
                    </div>

                    <!-- Botón de guardar -->
                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded"
                            :disabled="form.processing"
                        >
                            Guardar Venta
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
