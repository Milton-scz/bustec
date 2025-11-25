<template>
  <section id="viajes" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto">
      <h2 class="text-4xl font-extrabold text-center text-green-900 mb-12">Viajes disponibles</h2>
      <div v-if="viajes.length === 0" class="text-center text-gray-500">
        No hay viajes disponibles actualmente.
      </div>
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <ViajeCard
          v-for="viaje in viajes"
          :key="viaje.id"
          :viaje="viaje"
          @comprar="$emit('comprar', $event)"
        />
      </div>
    </div>
  </section>
</template>

<script setup>
import ViajeCard from './ViajeCard.vue'

defineProps(['viajes'])
</script>
