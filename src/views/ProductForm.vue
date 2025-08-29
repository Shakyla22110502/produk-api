<template>
  <div class="form-page">
    <div class="form-container">
      <!-- Header -->
      <div class="form-header">
        <h2>{{ isEdit ? "Edit Produk" : "Tambah Produk" }}</h2>
        <button @click="$router.push('/product')" class="btn-back">
          ← Kembali
        </button>
      </div>

      <form @submit.prevent="handleSubmit">
        <!-- Nama Produk -->
        <InputField
          id="name"
          label="Nama Produk"
          v-model="form.name"
          :error="errors.name ? errors.name[0] : ''"
        />

        <!-- Kode Produk -->
        <InputField
          id="code"
          label="Kode Produk"
          v-model="form.code"
          :error="errors.code ? errors.code[0] : ''"
        />

        <!-- Kategori -->
        <InputField
          id="category"
          type="number"
          label="Kategori ID"
          v-model="form.category_id"
          :error="errors.category_id ? errors.category_id[0] : ''"
        />

        <!-- Status -->
        <InputField
          id="is_active"
          type="select"
          label="Status"
          v-model="form.is_active"
          :options="[
            { value: 1, label: 'Aktif' },
            { value: 0, label: 'Tidak Aktif' }
          ]"
          :error="errors.is_active ? errors.is_active[0] : ''"
        />

        <!-- Upload Gambar -->
        <InputField
          id="img"
          type="file"
          label="Upload Gambar"
          v-model="form.img"
          :error="errors.img ? errors.img[0] : ''"
        />
        <div v-if="previewImage" class="preview">
          <p>Preview:</p>
          <img :src="previewImage" alt="Preview" />
        </div>

        <!-- Link Gambar -->
        <InputField
          id="img_url"
          label="Link Gambar (opsional)"
          v-model="form.img_url"
          :error="errors.img_url ? errors.img_url[0] : ''"
        />

        <!-- Tombol Submit -->
        <button type="submit" class="btn-submit">
          {{ isEdit ? "Update Produk" : "Simpan Produk" }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import InputField from "../components/InputField.vue";
import { useProductStore } from "../stores/product";
import { useToast } from "vue-toastification";

export default {
  components: { InputField },
  data() {
    return {
      form: {
        name: "",
        code: "",
        category_id: null,
        is_active: 1,
        img_url: "",
        img: null,
      },
      isEdit: false,
      productId: null,
      previewImage: null,
      errors: {},
    };
  },
  methods: {
    async handleSubmit() {
      this.errors = {};
      const toast = useToast();
      const productStore = useProductStore();

      try {
        const formData = new FormData();
        formData.append("name", this.form.name);
        formData.append("code", this.form.code);
        formData.append("category_id", this.form.category_id);
        formData.append("is_active", this.form.is_active);

        if (this.form.img) formData.append("img", this.form.img);
        if (this.form.img_url) formData.append("img_url", this.form.img_url);

        let response;
        if (this.isEdit) {
          response = await axios.post(
            `/api/products/${this.productId}?_method=PUT`,
            formData,
            { headers: { "Content-Type": "multipart/form-data" } }
          );
        } else {
          response = await axios.post(`/api/products`, formData, {
            headers: { "Content-Type": "multipart/form-data" },
          });
        }

        const product = response.data.data;

        // update store
        if (!this.isEdit) {
          productStore.products.push(product);
          toast.success("Produk berhasil ditambahkan!");
        } else {
          const idx = productStore.products.findIndex((p) => p.id === product.id);
          if (idx !== -1) productStore.products[idx] = product;
          toast.success("Produk berhasil diupdate!");
        }

        this.$router.push("/product");
      } catch (error) {
        if (error.response?.status === 422) {
          this.errors = error.response.data.errors;
        } else {
          console.error(error.response?.data || error);
          toast.error("Terjadi kesalahan saat menyimpan produk.");
        }
      }
    },

    async fetchProduct() {
      try {
        const res = await axios.get(`/api/products/${this.productId}`);
        const data = res.data.data;

        this.form.name = data.name || "";
        this.form.code = data.code || "";
        this.form.category_id = data.category_id || null;
        this.form.is_active = data.is_active ? 1 : 0;
        this.form.img_url = data.img_url || "";
        this.form.img = null;

        if (data.img_url) this.previewImage = data.img_url;
      } catch (error) {
        console.error(error.response?.data || error);
        toast.error("Produk tidak ditemukan atau akses ditolak.");
      }
    },
  },
  watch: {
    "form.img"(file) {
      if (file) {
        this.previewImage = URL.createObjectURL(file);
      } else {
        this.previewImage = null;
      }
    },
  },
  mounted() {
    if (this.$route.params.id) {
      this.isEdit = true;
      this.productId = this.$route.params.id;
      this.fetchProduct();
    }
  },
};
</script>

<style scoped>
.form-page {
  display: flex;
  justify-content: center;
  padding: 20px;
}
.form-container {
  width: 100%;
  max-width: 500px;
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
.form-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.btn-submit {
  width: 100%;
  padding: 10px;
  border: none;
  background: #2563eb;
  color: #fff;
  border-radius: 6px;
  cursor: pointer;
}
.btn-submit:hover {
  background: #1e40af;
}
.btn-back {
  background: transparent;
  border: none;
  color: #2563eb;
  cursor: pointer;
}
.preview img {
  max-width: 150px;
  margin-top: 10px;
  border-radius: 6px;
}
</style>
