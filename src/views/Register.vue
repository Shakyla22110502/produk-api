<template>
  <div class="container">
    <div class="card">
      <!-- Header dengan ikon -->
      <div class="header">
        <div class="icon-container">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="icon">
            <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0021.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 003.065 7.097A9.716 9.716 0 0012 21.75a9.716 9.716 0 006.685-2.653zm-12.54-1.285A7.486 7.486 0 0112 15a7.486 7.486 0 015.855 2.812A8.224 8.224 0 0112 20.25a8.224 8.224 0 01-5.855-2.438zM15.75 9a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" clip-rule="evenodd" />
          </svg>
        </div>
        <h1>Buat Akun Baru</h1>
        <p class="subtitle">Isi data diri Anda untuk mulai bergabung</p>
      </div>

      <!-- Pesan sukses -->
      <transition name="fade">
        <div v-if="success" class="alert-success">
          <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
          {{ success }}
        </div>
      </transition>

      <!-- Pesan error -->
      <transition name="fade">
        <div v-if="error" class="alert-error">
          <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
          </svg>
          {{ error }}
        </div>
      </transition>

      <!-- Form Register -->
      <form @submit.prevent="handleRegister" class="form">
        <div class="input-group">
          <svg xmlns="http://www.w3.org/2000/svg" class="input-icon" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
          </svg>
          <input v-model="name" type="text" placeholder="Nama Lengkap" required />
        </div>

        <div class="input-group">
          <svg xmlns="http://www.w3.org/2000/svg" class="input-icon" viewBox="0 0 20 20" fill="currentColor">
            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
          </svg>
          <input v-model="email" type="email" placeholder="Email" required />
        </div>

        <div class="input-group">
          <svg xmlns="http://www.w3.org/2000/svg" class="input-icon" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
          </svg>
          <input v-model="password" type="password" placeholder="Password" required />
        </div>

        <div class="input-group">
          <svg xmlns="http://www.w3.org/2000/svg" class="input-icon" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
          </svg>
          <input v-model="password_confirmation" type="password" placeholder="Konfirmasi Password" required />
        </div>

        <button type="submit" :disabled="loading" class="submit-btn">
          <span v-if="loading" class="button-loader"></span>
          {{ loading ? "Memproses..." : "Daftar" }}
        </button>
      </form>

      <!-- Link ke Login -->
      <p class="login-link">
        Sudah punya akun?
        <router-link to="/login">Login di sini</router-link>
      </p>
    </div>
  </div>
</template>

<script>
import axios from "axios"

export default {
  name: "Register",
  data() {
    return {
      name: "",
      email: "",
      password: "",
      password_confirmation: "",
      loading: false,
      error: null,
      success: null
    }
  },
  methods: {
    async handleRegister() {
      this.loading = true
      this.error = null
      this.success = null

      try {
        const res = await axios.post("http://127.0.0.1:8000/api/register", {
          name: this.name,
          email: this.email,
          password: this.password,
          password_confirmation: this.password_confirmation
        })

        const token = res.data.access_token
        const user  = res.data.user
        if (!token || !user) throw new Error("Registrasi gagal: data tidak lengkap!")

        // simpan token & user (beserta role) ke localStorage
        localStorage.setItem("token", token)
        localStorage.setItem("user", JSON.stringify(user))

        // set axios header default
        axios.defaults.headers.common["Authorization"] = `Bearer ${token}`

        this.success = "Registrasi berhasil! Anda sudah login."

        // redirect otomatis setelah 2 detik
        setTimeout(() => {
          this.$router.push("/product")
        }, 2000)

        // reset form
        this.name = ""
        this.email = ""
        this.password = ""
        this.password_confirmation = ""

      } catch (err) {
        if (err.response?.data?.errors) {
          this.error = Object.values(err.response.data.errors).flat().join(" ")
        } else {
          this.error = err.response?.data?.message || "Registrasi gagal. Periksa kembali data."
        }
      } finally {
        this.loading = false
      }
    }
  }
}
</script>

<style scoped>
.container {
  max-width: 420px;
  margin: 40px auto;
  padding: 20px;
}
.card {
  background: #ffffff;
  border-radius: 16px;
  padding: 35px 30px;
  box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
  text-align: center;
  position: relative;
  overflow: hidden;
}
.card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 5px;
  background: linear-gradient(90deg, #3b82f6, #8b5cf6);
}
.header { margin-bottom: 25px; }
.icon-container {
  width: 70px;
  height: 70px;
  margin: 0 auto 15px;
  background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.icon { width: 32px; height: 32px; color: white; }
h1 { margin-bottom: 8px; font-size: 24px; color: #1f2937; font-weight: 600; }
.subtitle { color: #6b7280; font-size: 14px; margin: 0; }
.alert-error, .alert-success {
  display: flex; align-items: center; padding: 12px 16px;
  border-radius: 10px; margin-bottom: 20px; font-size: 14px; text-align: left;
}
.alert-error {
  background-color: #fef2f2; color: #b91c1c; border-left: 4px solid #ef4444;
}
.alert-success {
  background-color: #f0fdf4; color: #166534; border-left: 4px solid #22c55e;
}
.alert-icon { width: 18px; height: 18px; margin-right: 10px; flex-shrink: 0; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s, transform 0.3s; }
.fade-enter, .fade-leave-to { opacity: 0; transform: translateY(-10px); }
.form { display: flex; flex-direction: column; gap: 18px; margin-bottom: 20px; }
.input-group { position: relative; }
.input-icon {
  position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
  width: 18px; height: 18px; color: #9ca3af; z-index: 10; transition: color 0.3s;
}
.input-group input {
  width: 100%; padding: 14px 14px 14px 42px;
  border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 15px;
  background: #ffffff; transition: all 0.3s; box-sizing: border-box;
}
.input-group input:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
  outline: none;
}
.input-group input:focus + .input-icon { color: #3b82f6; }
.submit-btn {
  background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
  color: white; border: none; padding: 14px; font-size: 16px;
  border-radius: 10px; cursor: pointer; transition: all 0.3s;
  font-weight: 600; margin-top: 10px; position: relative; overflow: hidden;
}
.submit-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(59, 130, 246, 0.35); }
.submit-btn:active { transform: translateY(0); }
.submit-btn:disabled { background: #9ca3af; cursor: not-allowed; transform: none; box-shadow: none; }
.button-loader {
  display: inline-block; width: 16px; height: 16px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%; border-top-color: white;
  animation: spin 0.8s ease infinite;
  margin-right: 8px; vertical-align: middle;
}
@keyframes spin { to { transform: rotate(360deg); } }
.login-link { margin-top: 25px; font-size: 14px; color: #6b7280; }
.login-link a {
  color: #3b82f6; font-weight: 600; text-decoration: none; transition: color 0.2s;
}
.login-link a:hover { color: #2563eb; text-decoration: underline; }
@media (max-width: 480px) {
  .container { padding: 15px; margin: 20px auto; }
  .card { padding: 25px 20px; }
}
</style>
