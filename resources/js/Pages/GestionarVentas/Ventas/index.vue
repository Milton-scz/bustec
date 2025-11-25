<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage, Link } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';

const page = usePage();
const ventas = ref(page.props.ventas || []);
const pagos = ref(page.props.pagos || []);

const props = defineProps({
  numeroTransaccion: String,
  qrImage: String,
  user: Object,
});

const user = props.user;
const qrImage = ref(props.qrImage || '');
const numeroTransaccion = ref(props.numeroTransaccion || '');

// ===============================
// MODAL Y PAGOS PENDIENTES
// ===============================
const showModal = ref(false);
const pagosPendientes = ref([]);
const qrCodeData = ref(null);

// ===============================
// BUSCADOR
// ===============================
const searchTerm = ref('');
const filteredVentas = computed(() => {
  if (!searchTerm.value) return ventas.value;
  return ventas.value.filter((venta) => {
    const term = searchTerm.value.toLowerCase();
    return (
      (venta.comprador?.name?.toLowerCase().includes(term)) ||
      (venta.vendedor?.name?.toLowerCase().includes(term)) ||
      venta.id.toString().includes(term)
    );
  });
});

// ===============================
// FORMULARIO PRINCIPAL
// ===============================
const form = useForm({
  name: '',
  cedula: '',
  tcCorreo: '',
  tnTelefono: '',
  tcCiNit: '',
  tcRazonSocial: '',
  tnMonto: '',
  tnTipoServicio: 1,
  pago_id: '',
});

// ===============================
// FUNCIONES
// ===============================

// Abrir modal de pagos pendientes
function abrirModal(venta) {
  console.log('Venta seleccionada para generar QR:', venta);

  // Filtrar pagos pendientes (estado = 0)
  pagosPendientes.value = pagos.value.filter(
    (p) => p.venta_id === venta.id && p.estado === 0
  );

  form.reset();

  // Precargar datos del comprador
  form.name = venta.comprador?.name ?? '';
  form.cedula = venta.comprador?.cedula ?? '';
  form.tcCorreo = venta.comprador?.email ?? '';
  form.tnTelefono = venta.comprador?.celular ?? '';
  form.tcCiNit = venta.comprador?.cedula ?? '';
  form.tcRazonSocial = venta.comprador?.razon_social ?? 'GRUPO-16SC';

  // Mostrar modal
  showModal.value = true;

  // Preseleccionar el primer pago si existe
  if (pagosPendientes.value.length > 0) {
    const primerPago = pagosPendientes.value[0];
    form.pago_id = primerPago.id;
    form.tnMonto = primerPago.monto;
  }
}

// Cuando se selecciona un pago, actualizar monto
watch(
  () => form.pago_id,
  (nuevoPagoId) => {
    const pago = pagosPendientes.value.find((p) => p.id == nuevoPagoId);
    if (pago) form.tnMonto = pago.monto;
  }
);

// Enviar formulario para generar QR
function submitForm() {
  if (!form.pago_id) {
    alert('Seleccione un pago pendiente.');
    return;
  }

  console.log('Generando QR con datos:', form);

  axios
    .post(route('admin.pagos.generarCobro'), form)
    .then((response) => {
      console.log('QR generado:', response.data);
      qrCodeData.value = response.data.qrImage;
      numeroTransaccion.value = response.data.transactionId;
      consultarTransaccion(numeroTransaccion.value);
    })
    .catch((error) => {
      console.error('Error al generar el QR:', error);
    });
}

// Consultar transacción periódicamente
function consultarTransaccion(nroTransaccion) {
  const intervalID = setInterval(async () => {
    try {
      console.log('Consultando transacción:', nroTransaccion);
      const response = await axios.get(route('admin.pagos.consultar'), {
        params: { nroTransaccion: nroTransaccion },
      });

      if (response.data.data?.values?.paymentStatusDescription != 'En Proceso') {
        clearInterval(intervalID);
        alert('✅ Su pedido fue pagado con éxito!');
        showModal.value = false;
      }
    } catch (error) {
      console.error('Error al consultar la transacción:', error);
    }
  }, 10000);
}

// Generar recibo para la venta pagada
function descargarRecibo(ventaId) {
  // Abrir el PDF en una nueva pestaña
  const url = route('admin.ventas.recibo', ventaId);
  window.open(url, '_blank');
}
</script>

<template>
  <Head title="Ventas" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Ventas
      </h2>
    </template>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">

          <!-- Buscador y botón Crear Venta -->
          <div class="flex justify-between items-center mb-4">
            <input
              v-model="searchTerm"
              type="text"
              placeholder="Buscar por comprador, vendedor o Nro"
              class="border border-gray-300 rounded px-3 py-1 w-1/2"
            />

            <Link
              :href="route('admin.ventas.create')"
              method="get"
              as="button"
              class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded"
            >
              Crear Venta
            </Link>
          </div>

          <!-- Tabla de ventas -->
          <table class="min-w-full border border-gray-300 text-sm text-center">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-3 py-2 border">Nro</th>
                <th class="px-3 py-2 border">Vendedor</th>
                <th class="px-3 py-2 border">Comprador</th>
                <th class="px-3 py-2 border">Monto Total</th>
                <th class="px-3 py-2 border">Estado</th>
                <th class="px-3 py-2 border">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="venta in filteredVentas" :key="venta.id" class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ venta.id }}</td>
                <td class="border px-3 py-2">{{ venta.vendedor?.name ?? 'Sin vendedor' }}</td>
                <td class="border px-3 py-2">{{ venta.comprador?.name ?? 'Sin comprador' }}</td>
                <td class="border px-3 py-2 font-semibold">{{ parseFloat(venta.montototal).toFixed(2) }}</td>
                <td class="border px-3 py-2 font-semibold"
                    :class="venta.estado == 1 ? 'text-orange-600' : venta.estado == 2 ? 'text-green-600' : 'text-red-600'">
                  {{ venta.estado == 0 ? 'Pendiente' : venta.estado == 2 ? 'Pagado' : 'No cancelado' }}
                </td>
                <td class="border px-3 py-2 space-x-2">
                  <!-- Botón Generar QR -->
                  <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 rounded"
                    @click="abrirModal(venta)"
                    v-if="venta.estado == 0"
                  >
                    Generar QR
                  </button>

                  <!-- Botón Generar Recibo -->
                  <button
                    class="bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded"
                    v-if="venta.estado == 2"
                     @click="descargarRecibo(venta.id)"
                  >
                    Descargar Recibo
                  </button>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Modal de pagos pendientes -->
          <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg w-11/12 md:w-3/4 lg:w-2/3 p-8 relative shadow-lg">
              <button class="absolute top-3 right-3 text-gray-600 hover:text-gray-800 text-xl"
                      @click="showModal = false">✕</button>

              <h3 class="text-2xl font-bold mb-6">Pagos Pendientes del Comprador</h3>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Formulario -->
                <div class="space-y-4">
                  <h3 class="text-xl font-semibold mb-3">Datos para la factura</h3>
                  <form @submit.prevent="submitForm">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                      <!-- Columna 1 -->
                      <div class="space-y-4">
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Nombre</label>
                          <input v-model="form.name" type="text"
                                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Cédula</label>
                          <input v-model="form.cedula" type="text"
                                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Correo</label>
                          <input v-model="form.tcCorreo" type="email"
                                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                          <input v-model="form.tnTelefono" type="text"
                                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        </div>
                      </div>

                      <!-- Columna 2 -->
                      <div class="space-y-4">
                        <div>
                          <label class="block text-sm font-medium text-gray-700">CI/NIT</label>
                          <input v-model="form.tcCiNit" type="text"
                                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Razón Social</label>
                          <input v-model="form.tcRazonSocial" type="text"
                                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Pago Pendiente</label>
                          <select v-model="form.pago_id"
                                  class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="">Seleccione un pago pendiente</option>
                            <option v-for="p in pagosPendientes" :key="p.id" :value="p.id">
                              Pago #{{ p.id }} - {{ parseFloat(p.monto).toFixed(2) }} Bs
                            </option>
                          </select>
                        </div>
                        <div>
                          <label class="block text-sm font-medium text-gray-700">Tipo de Servicio</label>
                          <select v-model="form.tnTipoServicio"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="1">Servicio QR</option>
                            <option value="2">Tigo Money</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="mt-6 text-right">
                      <button type="submit"
                              class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md">
                        Generar Cobro
                      </button>
                    </div>
                  </form>
                </div>

                <!-- Vista QR -->
                <div class="flex flex-col items-center justify-center">
                  <div v-if="qrCodeData" class="text-center">
                    <h4 class="text-lg font-semibold mb-2">Código QR Generado</h4>
                    <img :src="qrCodeData" alt="QR" class="mx-auto border p-2 rounded-lg shadow" />
                  </div>
                  <div v-else class="text-gray-500 text-center">
                    Seleccione un pago y presione "Generar Cobro" para ver el QR.
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
