<template>
  <section
    class="relative bg-cover bg-center py-32 px-6"
    :class="fontSizeClass"
     style="background-image: url('/imagenes/busbg.jpg');"
  >
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 text-center max-w-4xl mx-auto">
      <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-10">
        ¿Cuál será tu siguiente aventura viajando en bus?
      </h1>

     <div class="bg-white/70 p-6 rounded-2xl shadow-lg flex flex-wrap gap-4 justify-center items-center backdrop-blur-sm">

        <div class="w-full md:w-40">
          <label class="text-gray-600 text-sm font-semibold">Desde</label>
          <select v-model="origen" class="w-full border rounded-lg px-3 py-2 mt-1">
            <option value="">Seleccione</option>
            <option v-for="o in destinos" :key="o.id" :value="o.id">{{ o.nombre }}</option>
          </select>
        </div>

        <div class="w-full md:w-40">
          <label class="text-gray-600 text-sm font-semibold">Hacia</label>
          <select v-model="destino" class="w-full border rounded-lg px-3 py-2 mt-1">
            <option value="">Seleccione</option>
            <option v-for="d in destinos" :key="d.id" :value="d.id">{{ d.nombre }}</option>
          </select>
        </div>

        <div class="w-full md:w-40">
          <label class="text-gray-600 text-sm font-semibold">Fecha ida</label>
          <input type="date" v-model="fechaIda" class="w-full border rounded-lg px-3 py-2 mt-1" />
        </div>

        <div class="w-full md:w-40">
          <label class="text-gray-600 text-sm font-semibold">Fecha vuelta</label>
          <input type="date" v-model="fechaVuelta" class="w-full border rounded-lg px-3 py-2 mt-1" />
        </div>

        <div class="w-full md:w-auto flex items-end">
          <button @click="emitirBusqueda" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
            Buscar
          </button>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from "vue";

const emit = defineEmits(["buscarViajes"]);

const props = defineProps({
  fontSizeClass: { type: String, default: "" },
  destinos: { type: Array, default: () => [] }
});

const origen = ref("");
const destino = ref("");
const fechaIda = ref("");
const fechaVuelta = ref("");

const emitirBusqueda = () => {
  const filtros = {};
  if (origen.value) filtros.origen = origen.value;
  if (destino.value) filtros.destino = destino.value;
  if (fechaIda.value) filtros.fechaIda = fechaIda.value;
  if (fechaVuelta.value) filtros.fechaVuelta = fechaVuelta.value;
  emit("buscarViajes", filtros);
};
</script>
