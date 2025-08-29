<template>
  <div v-if="show" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-96 p-5">
      <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-semibold">{{ title }}</h2>
        <button @click="$emit('close')" class="text-gray-500 hover:text-red-500">✖</button>
      </div>
      <div class="mb-3">
        <slot />
      </div>
      <div class="flex justify-end space-x-2">
        <button @click="$emit('close')" class="px-3 py-1 bg-gray-300 rounded">Batal</button>
        <button @click="$emit('confirm')" class="px-3 py-1 bg-blue-500 text-white rounded">OK</button>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  show: Boolean,
  title: String,
});
</script>
