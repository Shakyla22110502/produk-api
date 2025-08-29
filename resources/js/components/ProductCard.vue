<template>
  <div class="border rounded p-4 shadow hover:shadow-lg transition">
    <h3 class="text-lg font-bold">{{ product.name }}</h3>
    <p class="text-gray-600">Rp {{ product.price.toLocaleString() }}</p>
    <button 
      @click="$emit('add-to-cart', product)" 
      class="mt-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
    >
      Tambah ke Keranjang
    </button>
  </div>
</template>

<script>
export default {
  name: "ProductCard",
  props: {
    product: {
      type: Object,
      required: true
    }
  }
};
</script>

<style scoped>
/* Optional styling tambahan */
</style>