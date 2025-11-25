<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { router } from '@inertiajs/vue3';

const qrImage = ref('');
const numeroTransaccion = ref('');
const modalMessage = ref('');
const isModalVisible = ref(false);

const props = defineProps({
  numeroTransaccion: String,
    qrImage: String,
    remate: Object,
    user : Object,
});
const user = props.user;
qrImage.value = props.qrImage;
const remate = ref(props.remate);

const form = useForm({
   name: user.name || '',
  cedula: remate.value.productor.cedula || '',
  lote_id: remate.value.lote.id || '',
  precio: remate.value.puja_actual || 0,
  tnTelefono: user.celular || '',
  tcRazonSocial: remate.value.productor.razon_social || 'GRUPO-02',
  tcCorreo: user.email || '',
  tcCiNit: remate.value.productor.cedula || '',
    tnMonto: 1, //remate.value.puja_actual,//0.01,
  taPedidoDetalle: [],
    tnTipoServicio: 1,
    vendedor_id: remate.value.lote.productor_id || '',
  comprador_id: remate.value.productor.id || '',
});

const validateForm = () => {
  const errors = {};

  if (!form.name) errors.name = 'El nombre es obligatorio.';
  if (!form.cedula) errors.cedula = 'La cédula es obligatoria.';
  if (!form.tcCorreo) {
    errors.tcCorreo = 'El correo es obligatorio.';
  } else if (!/\S+@\S+\.\S+/.test(form.tcCorreo)) {
    errors.tcCorreo = 'Por favor ingresa un correo válido.';
  }
  if (!form.tnTelefono) errors.tnTelefono = 'El teléfono es obligatorio.';
  if (!form.tcCiNit) errors.tcCiNit = 'El CI/NIT es obligatorio.';
  if (!form.tcRazonSocial) errors.tcRazonSocial = 'La razón social es obligatoria.';
  if (!form.tnMonto || form.tnMonto <= 0) errors.tnMonto = 'El monto debe ser mayor a 0.';
  if (!form.tnTipoServicio) errors.tnTipoServicio = 'Selecciona un tipo de servicio.';

  return errors;
};

const submitForm = () => {
  form.errors = {};
  const errors = validateForm();

  if (Object.keys(errors).length > 0) {
    form.errors = errors;
    return;
  }

axios.post(route('admin.pagos.generarCobro'), form)
    .then(response => {
      console.log(response.data.qrImage);
      qrImage.value = response.data.qrImage;
      numeroTransaccion.value = response.data.nroTransaccion;
      console.log('Número transacción:', numeroTransaccion.value);
      consultarTransaccion(numeroTransaccion.value);
    })
    .catch(error => {
      console.log('Hubo un error al crear la venta', error);
    });
};
// Función para consultar la transacción
const consultarTransaccion = (nroTransaccion) => {
  const intervalID = setInterval(async () => {
    try {
      console.log('Entrando en la consulta de transacción:', nroTransaccion);

      const response = await axios.get(route('admin.pagos.consultar'), {
        params: { venta_id: nroTransaccion },
      });


      if (response.data.trim() == "COMPLETADO-PROCESADO") {
        clearInterval(intervalID);
        showModal("Su pedido fue pagado con éxito!!!!");
      }
    } catch (error) {
      console.error('Error al consultar la transacción:', error);
    }
  }, 10000);
};


function showModal(mensaje) {
  modalMessage.value = mensaje;
  isModalVisible.value = true;
}

function closeModal() {
  isModalVisible.value = false;
  window.location.href = '/admin/remates'; // o cualquier otra ruta
}

</script>

<template>
  <Head title="Crear Venta" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Generar Cobro</h2>
    </template>
  <!-- Modal de éxito -->
  <div v-if="isModalVisible" class="fixed inset-0 flex justify-center items-center bg-black bg-opacity-50">
  <div class="bg-white p-6 rounded-lg shadow-lg">
    <p class="text-lg font-bold text-center">{{ modalMessage }}</p>
    <!-- Contenedor del botón de cerrar centrado -->
    <div class="mt-4 flex justify-center">
      <button @click="closeModal" class="bg-blue-500 text-white p-2 rounded">Cerrar</button>
    </div>
  </div>
</div>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <div class="mb-6 text-center">
              <h3 class="text-3xl font-bold">PagoFacil QR y Tigo Money</h3>
              <p class="text-blue-500">Integración de servicios PagoFacil</p>
            </div>

           <div class="flex flex-col md:flex-row gap-6">

              <!-- Formulario -->
              <div class="md:w-1/2 space-y-4">
                <h3 class="text-2xl font-bold">Datos para la factura</h3>
                <form @submit.prevent="submitForm">
                  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Columna 1 -->
                    <div class="space-y-4">
                      <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input v-model="form.name" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.name" class="text-sm text-red-500">{{ form.errors.name }}</p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700">Cédula</label>
                        <input v-model="form.cedula" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.cedula" class="text-sm text-red-500">{{ form.errors.cedula }}</p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700">Correo</label>
                        <input v-model="form.tcCorreo" type="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.tcCorreo" class="text-sm text-red-500">{{ form.errors.tcCorreo }}</p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                        <input v-model="form.tnTelefono" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.tnTelefono" class="text-sm text-red-500">{{ form.errors.tnTelefono }}</p>
                      </div>
                    </div>

                    <!-- Columna 2 -->
                    <div class="space-y-4">
                      <div>
                        <label class="block text-sm font-medium text-gray-700">CI/NIT</label>
                        <input v-model="form.tcCiNit" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.tcCiNit" class="text-sm text-red-500">{{ form.errors.tcCiNit }}</p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700">Razón Social</label>
                        <input v-model="form.tcRazonSocial" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.tcRazonSocial" class="text-sm text-red-500">{{ form.errors.tcRazonSocial }}</p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700">Monto Total</label>
                        <input v-model="form.tnMonto" type="number" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                        <p v-if="form.errors.tnMonto" class="text-sm text-red-500">{{ form.errors.tnMonto }}</p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700">Tipo de Servicio</label>
                        <select v-model="form.tnTipoServicio" class="mt-1 block w-full border p-2 rounded-md shadow-sm">
                          <option value="1">Servicio QR</option>
                          <option value="2">Tigo Money</option>
                        </select>
                        <p v-if="form.errors.tnTipoServicio" class="text-sm text-red-500">{{ form.errors.tnTipoServicio }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="mt-6 text-right">
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-md">Generar Cobro</button>
                  </div>
                </form>
              </div>

              <!-- QR -->
              <div class="md:w-1/2 flex items-center justify-center min-h-[500px] bg-gray-50 rounded-lg p-4">
                <div v-if="qrImage" class="w-full max-w-md">
                  <img :src="qrImage" alt="Código QR generado" class="w-full h-auto" />
                </div>
                <div v-else class="text-center text-gray-400 italic">
                  El código QR se mostrará aquí después de generar el cobro.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
/* Puedes agregar estilos personalizados aquí si deseas */
</style>
