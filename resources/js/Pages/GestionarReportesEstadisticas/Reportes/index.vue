<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Graficos from '@/Components/Graficos.vue';
import { router } from '@inertiajs/vue3';

const page = usePage();
const fechaInicio = ref('');
const fechaFin = ref('');
const ventasPorMes = ref(page.props.ventasPorMes);
const ventasPorDia = ref(page.props.ventasPorDia);
const ventasPorAno = ref(page.props.ventasPorAno);

const filtroSeleccionado = ref('mes');

// Etiquetas
const monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
const weekDays = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
const last10Years = Array.from({ length: 10 }, (_, i) => new Date().getFullYear() - i).reverse();

const diasEnOrden = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
const diasTraducidos = {
  'Monday': 'Lunes',
  'Tuesday': 'Martes',
  'Wednesday': 'Miércoles',
  'Thursday': 'Jueves',
  'Friday': 'Viernes',
  'Saturday': 'Sábado',
  'Sunday': 'Domingo'
};

// Datos del gráfico
const barChartData = ref({
  labels: [],
  datasets: [{
    label: '',
    data: [],
    backgroundColor: '#42A5F5',
    borderColor: '#1E88E5',
    borderWidth: 1
  }]
});

// Opciones
const chartOptions = ref({
  responsive: true,
  plugins: {
    legend: { position: 'top' },
    tooltip: {
      callbacks: {
        label: function(tooltipItem) {
          return tooltipItem.dataset.label + ': ' + tooltipItem.raw;
        }
      }
    }
  }
});

// Actualizar gráfico según filtro
const actualizarGrafico = () => {
  let chartLabel = '';
  let labels = [];
  let data = [];

  if (filtroSeleccionado.value == 'mes') {
    labels = monthNames;
    data = new Array(12).fill(0);
    ventasPorMes.value.forEach(v => {
      data[v.mes - 1] = v.monto_total;
    });
    chartLabel = 'Ventas por mes';
  } else if (filtroSeleccionado.value == "dia") {
    labels = weekDays;
    data = new Array(7).fill(0);
    ventasPorDia.value.forEach(v => {
      const dia = diasTraducidos[v.dia];
      const index = weekDays.indexOf(dia);
      if (index !== -1) data[index] = v.monto_total;
    });
    chartLabel = 'Ventas en la semana actual';
  } else if (filtroSeleccionado.value == 'año') {
    labels = last10Years;
    data = labels.map(year => {
      const match = ventasPorAno.value.find(v => v.anio === year);
      return match ? match.monto_total : 0;
    });
    chartLabel = 'Ventas en los últimos 10 años';
  }else if (filtroSeleccionado.value === 'rango') {
  labels = ventasPorMes.value.map(v => v.fecha); // O fecha formateada
  data = ventasPorMes.value.map(v => v.monto_total);
  chartLabel = `Ventas del ${fechaInicio.value} al ${fechaFin.value}`;
}


 barChartData.value = {
  labels: labels,
  datasets: [
    {
      label: chartLabel,
      data: data,
      backgroundColor: '#42A5F5',
      borderColor: '#1E88E5',
      borderWidth: 1
    }
  ]
};

};
const obtenerDatosPorRango = () => {
  if (!fechaInicio.value || !fechaFin.value) {
    alert("Por favor seleccione ambas fechas.");
    return;
  }

  router.get(route('admin.reportes.rango'), {
    inicio: fechaInicio.value,
    fin: fechaFin.value
  }, {
    preserveState: true,
    onSuccess: () => {
      // Recargar datos con lo recibido del servidor
      ventasPorMes.value = page.props.ventasPorRango || [];
      actualizarGrafico();
    }
  });
};
const descargarPDF = () => {
  let params = new URLSearchParams();

  if (filtroSeleccionado.value === 'rango') {
    params.append('tipo', 'rango');
    params.append('inicio', fechaInicio.value);
    params.append('fin', fechaFin.value);
  } else {
    params.append('tipo', filtroSeleccionado.value); // 'mes', 'dia' o 'año'
  }

  const url = `/admin/reportes/pdf?${params.toString()}`;
  window.open(url, '_blank'); // Abre el PDF en nueva pestaña
};



watch(filtroSeleccionado, actualizarGrafico, { immediate: true });
</script>



<template>
  <Head title="Gráficos" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Gráficos
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">

            <!-- Select -->


            <div class="mb-4 text-center">
            <label class="mr-2 font-semibold">Ver ventas por:</label>
            <select v-model="filtroSeleccionado" class="border rounded px-2 py-1 text-black">
                <option value="mes">Mes</option>
                <option value="dia">Día</option>
                <option value="año">Año</option>
                <option value="rango">Rango de fechas</option>
            </select>

            </div>

            <div v-if="filtroSeleccionado === 'rango'" class="mb-4 text-center space-x-4">
            <input type="date" v-model="fechaInicio" class="border px-2 py-1 text-black rounded" />
            <input type="date" v-model="fechaFin" class="border px-2 py-1 text-black rounded" />
            <button @click="obtenerDatosPorRango" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-4 rounded">
                Aplicar
            </button>
            </div>

            <!-- Gráfico -->
            <section id="contenido_principal">
              <div class="grafico-container">
                <Graficos :type="'bar'" :chartData="barChartData" :chartOptions="chartOptions" />
                <div class="text-center mt-6">
               <button
                    @click="descargarPDF"
                    class="mt-4 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded"
                    >
                    Descargar PDF
                    </button>

                </div>
              </div>
            </section>

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>


<style scoped>
/* Estilo para los gráficos */
.grafico-container {
  width: 600px;  /* Limitar el tamaño máximo del gráfico */
  height: 650px;     /* Limitar la altura del gráfico */
  margin: 0 auto;    /* Centrar el gráfico */
}
</style>
