<template>
  <div class="product-container">
    <h1 class="title">Daftar Produk</h1>

    <!-- Tombol Tambah Produk -->
    <div class="action-wrapper">
      <router-link to="/product/create" class="btn-add">
        + Tambah Produk
      </router-link>
    </div>

    <!-- Filter Kategori -->
    <div class="filter-container">
      <label for="categoryFilter" class="filter-label">Filter Kategori</label>
      <input
        id="categoryFilter"
        type="text"
        placeholder="Masukkan nama kategori..."
        v-model="categoryInput"
        class="filter-input"
      />
    </div>

    <!-- Loading -->
    <p v-if="loading" class="loading-text">Memuat data produk...</p>

    <!-- Tabel Produk -->
    <div class="table-wrapper" v-else-if="filteredProducts.length > 0">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama</th>
            <th>Kode</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Gambar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(product, index) in filteredProducts" :key="product.id">
            <td>{{ index + 1 }}</td>
            <td>{{ product.id }}</td>
            <td>{{ product.name }}</td>
            <td>{{ product.code }}</td>
            <td>{{ product.category?.name || product.category_id }}</td>
            <td>
              <span
                :class="product.is_active ? 'badge active' : 'badge inactive'"
              >
                {{ product.is_active ? "Aktif" : "Tidak Aktif" }}
              </span>
            </td>
            <td>
              <div v-if="product.img_url">
                <img
                  :src="product.img_url"
                  alt="Produk"
                  loading="lazy"
                  class="product-img"
                />
              </div>
              <span v-else class="no-image">Tidak ada gambar</span>
            </td>
            <td>
              <router-link
                :to="`/product/edit/${product.id}`"
                class="btn-action edit"
              >
                Edit
              </router-link>
              <button
                class="btn-action delete"
                @click="deleteProduct(product.id)"
              >
                 Hapus
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <p v-else class="no-data">Tidak ada data produk</p>
  </div>
</template>

<script>
import { onMounted, ref, computed, watch } from "vue";
import { useProductStore } from "../stores/product";
import { storeToRefs } from "pinia";
import { useToast } from "vue-toastification";

function debounce(fn, delay = 400) {
  let timeout;
  return (...args) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => fn(...args), delay);
  };
}

export default {
  name: "ProductList",
  setup() {
    const productStore = useProductStore();
    const { products } = storeToRefs(productStore);
    const categoryInput = ref("");
    const selectedCategory = ref("");
    const loading = ref(true);
    const toast = useToast();

    const fetchData = async () => {
      try {
        await productStore.fetchProducts();
      } catch (error) {
        console.error("Gagal memuat produk:", error);
        toast.error("Gagal memuat produk!");
      } finally {
        loading.value = false;
      }
    };

    onMounted(fetchData);

    const updateCategory = debounce((val) => {
      selectedCategory.value = val;
    }, 400);

    watch(categoryInput, (val) => {
      updateCategory(val);
    });

    const filteredProducts = computed(() => {
      if (!selectedCategory.value) return products.value;
      return products.value.filter((p) =>
        (p.category?.name || "")
          .toLowerCase()
          .includes(selectedCategory.value.toLowerCase())
      );
    });

    const deleteProduct = async (id) => {
      if (confirm("Yakin mau hapus produk ini?")) {
        try {
          await productStore.deleteProduct(id);
          toast.success("Produk berhasil dihapus!");
        } catch (error) {
          console.error("Gagal menghapus produk:", error);
          toast.error("Gagal menghapus produk!");
        }
      }
    };

    return {
      products,
      categoryInput,
      selectedCategory,
      filteredProducts,
      deleteProduct,
      loading,
    };
  },
};
</script>

<style scoped>
.product-container {
  max-width: 1100px;
  margin: 40px auto;
  padding: 25px;
  font-family: "Poppins", sans-serif;
}

.title {
  text-align: center;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 30px;
  background: linear-gradient(135deg, #ff4081, #7e57c2);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

.action-wrapper {
  display: flex;
  justify-content: flex-end;
  margin-bottom: 15px;
}

.btn-add {
  display: inline-block;
  padding: 10px 18px;
  background: linear-gradient(135deg, #ff4081, #7e57c2);
  color: #fff;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn-add:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}

/* Filter Kategori */
.filter-container {
  background: #ffffff;
  padding: 15px 20px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  max-width: 350px;
  margin-bottom: 20px;
}

.filter-label {
  font-size: 1rem;
  font-weight: bold;
  margin-bottom: 8px;
  display: block;
  color: #2c3e50;
}

.filter-input {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  transition: 0.3s ease;
}

.filter-input:focus {
  border-color: #7e57c2;
  box-shadow: 0 0 6px rgba(126, 87, 194, 0.4);
  outline: none;
}

.table-wrapper {
  overflow-x: auto;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  background: #fff;
  padding: 15px;
}

table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 12px;
  overflow: hidden;
}

th,
td {
  padding: 14px 12px;
  text-align: center;
}

th {
  background: #f8f8f8;
  font-weight: 600;
  font-size: 1rem;
  border-bottom: 2px solid #eee;
}

td {
  border-bottom: 1px solid #eee;
  font-size: 0.95rem;
}

.product-img {
  max-width: 80px;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.no-image {
  color: #aaa;
  font-style: italic;
}

.badge {
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
}

.badge.active {
  background: rgba(76, 175, 80, 0.15);
  color: #2e7d32;
}

.badge.inactive {
  background: rgba(244, 67, 54, 0.15);
  color: #c62828;
}

.no-data {
  text-align: center;
  margin-top: 20px;
  color: #777;
}

.loading-text {
  text-align: center;
  margin-top: 20px;
  color: #555;
  font-weight: 600;
}

/* Tombol Edit & Delete */
.btn-action {
  display: inline-block;
  margin: 0 5px;
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn-action.edit {
  background: #42a5f5;
  color: #fff;
}

.btn-action.edit:hover {
  background: #1e88e5;
}

.btn-action.delete {
  background: #ef5350;
  color: #fff;
  border: none;
}

.btn-action.delete:hover {
  background: #e53935;
}
</style>
