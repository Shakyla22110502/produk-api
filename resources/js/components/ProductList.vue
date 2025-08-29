<template>
  <div>
    <h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>

    <!-- Loading -->
    <div v-if="loading" class="text-gray-500">Memuat produk...</div>

    <!-- Jika produk kosong -->
    <div v-else-if="products.length === 0" class="text-gray-500">
      Belum ada produk tersedia.
    </div>

    <!-- Daftar Produk -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
      <ProductCard
        v-for="item in products"
        :key="item.id"
        :product="item"
        @add-to-cart="handleAddToCart"
      />
    </div>
  </div>
</template>

<script>
import axios from "axios";
import ProductCard from "./ProductCard.vue";

export default {
  name: "ProductList",
  components: { ProductCard },
  data() {
    return {
      products: [],
      loading: true,
    };
  },
  created() {
    this.fetchProducts();
  },
  methods: {
    async fetchProducts() {
      try {
        const res = await axios.get("/api/products");
        this.products = res.data; // pastikan API mengembalikan array produk
      } catch (err) {
        console.error("Gagal mengambil produk:", err);
      } finally {
        this.loading = false;
      }
    },
    handleAddToCart(product) {
      alert(`Produk "${product.name}" ditambahkan ke keranjang!`);
    },
  },
};
</script>
