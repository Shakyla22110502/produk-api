import { defineStore } from "pinia";
import api from "../axios"; 
export const useProductStore = defineStore("product", {
  state: () => ({
    products: [],
    loading: false,
    error: null,
    loaded: false, 
  }),

  getters: {
    // Jumlah total produk
    totalProducts: (state) => state.products.length,

    // Filter produk aktif
    activeProducts: (state) => state.products.filter((p) => p.is_active),

    // Cari produk by ID
    getById: (state) => {
      return (id) => state.products.find((p) => p.id === id);
    },
  },

  actions: {
    // Ambil daftar produk 
    async fetchProducts(forceRefresh = false) {
      if (this.loaded && !forceRefresh) {
        console.log("✅ Menggunakan cache produk");
        return;
      }

      this.loading = true;
      this.error = null;
      try {
        const res = await api.get("/products");
        this.products = Array.isArray(res.data) ? res.data : res.data.data;
        this.loaded = true; 
      } catch (err) {
        this.error =
          err.response?.data?.message || "Gagal mengambil data produk";
      } finally {
        this.loading = false;
      }
    },

    async addProduct(product) {
      try {
        const res = await api.post("/products", product);
        this.products.push(res.data.data);

        // reset cache 
        this.loaded = false;
      } catch (err) {
        this.error =
          err.response?.data?.message || "Gagal menambahkan produk";
      }
    },

    async deleteProduct(id) {
      try {
        await api.delete(`/products/${id}`);
        this.products = this.products.filter((p) => p.id !== id);

        // reset cache
        this.loaded = false;
      } catch (err) {
        this.error =
          err.response?.data?.message || "Gagal menghapus produk";
      }
    },

    async updateProduct(id, updatedData) {
      try {
        const res = await api.put(`/products/${id}`, updatedData);
        const index = this.products.findIndex((p) => p.id === id);
        if (index !== -1) this.products[index] = res.data.data;

        // reset cache
        this.loaded = false;
      } catch (err) {
        this.error =
          err.response?.data?.message || "Gagal memperbarui produk";
      }
    },

    // Ambil detail produk langsung dari API
    async getProductById(id) {
      try {

        const cached = this.products.find((p) => p.id === id);
        if (cached) {
          console.log("Ambil produk dari cache");
          return cached;
        }

        const res = await api.get(`/products/${id}`);
        return res.data.data;
      } catch (err) {
        this.error =
          err.response?.data?.message || "Gagal mengambil detail produk";
        return null;
      }
    },

    // Reset store
    resetStore() {
      this.products = [];
      this.loading = false;
      this.error = null;
      this.loaded = false;
    },
  },
});
