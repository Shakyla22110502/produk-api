<template>
  <div id="app">
    <!-- Navbar -->
    <nav class="navbar glass-nav">
      <div class="container">
        <router-link to="/" class="logo">
          <i class="fas fa-store"></i> Toko Online
        </router-link>
        <div class="menu" :class="{ show: menuOpen }">
          <router-link to="/" exact>Home</router-link>
          <router-link to="/product">Produk</router-link>

          <!-- kalau belum login -->
          <router-link v-if="!isLogin" to="/login">Login</router-link>

          <!-- kalau sudah login -->
          <button 
            v-if="isLogin" 
            @click="logout" 
            class="logout-btn"
          >
            <i class="fas fa-sign-out-alt"></i> Logout
          </button>
        </div>
        <button class="mobile-menu-btn" @click="toggleMenu">
          <i class="fas" :class="menuOpen ? 'fa-times' : 'fa-bars'"></i>
        </button>
      </div>
    </nav>

    <!-- Main -->
    <main class="container fade-in">
      <router-view />
    </main>

    <!-- Footer -->
    <footer class="footer glass-footer">
      <p>© 2025 Toko Online. All rights reserved.</p>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
      </div>
    </footer>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router"; 
import axios from "axios";
import Swal from "sweetalert2";

export default {
  setup() {
    const menuOpen = ref(false);
    const isLogin = ref(!!localStorage.getItem("token"));
    const router = useRouter();

    const toggleMenu = () => {
      menuOpen.value = !menuOpen.value;
    };

    const logout = async () => {
      try {
        await axios.post(
          "http://127.0.0.1:8000/api/logout",
          {},
          {
            headers: {
              Authorization: `Bearer ${localStorage.getItem("token")}`,
            },
          }
        );
      } catch (error) {
        console.error(error);
      } finally {
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        isLogin.value = false; 
        window.dispatchEvent(new Event("storage"));
        Swal.fire({
          icon: "success",
          title: "Logout Berhasil",
          text: "Anda telah keluar dari akun.",
          timer: 1800,
          showConfirmButton: false,
        });
        router.push("/login"); 
      }
    };

    // update status login kalau localStorage berubah
    onMounted(() => {
      window.addEventListener("storage", () => {
        isLogin.value = !!localStorage.getItem("token");
      });
    });

    return { menuOpen, toggleMenu, isLogin, logout };
  },
};
</script>

<style>
.logout-btn {
  padding: 10px 20px;
  border: none;
  border-radius: 30px;
  background: linear-gradient(135deg, #ff416c, #ff4b2b);
  color: white;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(255, 75, 43, 0.3);
}
.logout-btn:hover {
  background: linear-gradient(135deg, #ff4b2b, #ff416c);
  transform: scale(1.05);
  box-shadow: 0 6px 14px rgba(255, 75, 43, 0.5);
}
.logout-btn i {
  font-size: 1rem;
}

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Poppins', sans-serif;
  background: #3f51b5; 
  color: #222;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.container {
  width: 90%;
  max-width: 1200px;
  margin: auto;
  padding: 0 15px;
}

.fade-in {
  animation: fadeIn 0.6s ease-in;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

.glass-nav, .glass-footer {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  border-radius: 12px;
}

.navbar {
  position: sticky;
  top: 0;
  z-index: 1000;
  padding: 15px 0;
  margin: 12px auto;
}

.navbar .container {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-size: 1.6rem;
  font-weight: 700;
  color: white;
  text-decoration: none;
  display: flex;
  align-items: center;
}

.logo i {
  margin-right: 10px;
  font-size: 1.6rem;
  background: rgba(255,255,255,0.2);
  padding: 10px;
  border-radius: 50%;
  color: white;
}

.menu {
  display: flex;
  align-items: center;
  gap: 15px;
}

.menu a {
  padding: 8px 18px;
  color: white;
  text-decoration: none;
  font-weight: 500;
  border-radius: 20px;
  transition: 0.3s;
}

.menu a:hover {
  background: rgba(255, 255, 255, 0.25);
}

.menu a.router-link-exact-active {
  background: rgba(255,255,255,0.25);
  font-weight: 600;
}

.mobile-menu-btn {
  display: none;
  background: rgba(255,255,255,0.2);
  border: none;
  color: white;
  font-size: 1.5rem;
  cursor: pointer;
  padding: 8px 12px;
  border-radius: 8px;
}

main {
  flex: 1;
  padding: 30px;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 12px;
  margin-top: 20px;
  color: #222;
  font-size: 1rem;
  line-height: 1.6;
}


.footer {
  text-align: center;
  padding: 20px 0;
  margin-top: auto;
}

.footer p {
  margin-bottom: 15px;
  font-weight: 500;
  color: white;
}

.social-icons {
  display: flex;
  justify-content: center;
  gap: 15px;
}

.social-icons a {
  color: white;
  font-size: 1.2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255,255,255,0.15);
  transition: 0.3s;
}

.social-icons a:hover {
  background: rgba(255,255,255,0.3);
  transform: scale(1.1);
}


@media (max-width: 768px) {
  .menu {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 100%;
    left: 0; right: 0;
    background: rgba(63,81,181,0.95);
    padding: 20px;
    border-radius: 0 0 12px 12px;
  }
  .menu.show { display: flex; }
  .mobile-menu-btn { display: block; }
}
</style>
