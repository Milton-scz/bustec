<template>
  <footer class="bg-gray-800 text-white py-6">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4">
      <p>&copy; 2025 BUSTEC. Todos los derechos reservados.</p>
      <div class="flex space-x-4">
        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
      </div>
      <p>Esta página fue visitada {{ pageview.visits }}{{ pageview.visits == 1 ? ' vez' : ' veces' }}.</p>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const pageview = ref(page.props.pageView);
</script>
