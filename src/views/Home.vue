<template>
  <div class="home-container fade-in">
    <!-- Hero Section -->
    <section class="hero glass-card">
      <h1 class="hero-title">Selamat Datang di <span>Toko Online</span></h1>
      <p class="hero-subtitle">Belanja mudah, cepat, dan terpercaya. Temukan produk favoritmu sekarang!</p>
      <router-link to="/product" class="btn-explore">Lihat Produk</router-link>
    </section>

    <!-- Highlight Section -->
    <section class="features">
      <div class="feature-card glass-card">
        <i class="fas fa-shipping-fast"></i>
        <h3>Pengiriman Cepat</h3>
        <p>Produkmu sampai tujuan dengan aman dan tepat waktu.</p>
      </div>
      <div class="feature-card glass-card">
        <i class="fas fa-tags"></i>
        <h3>Harga Terbaik</h3>
        <p>Dapatkan harga bersaing dengan kualitas terjamin.</p>
      </div>
      <div class="feature-card glass-card">
        <i class="fas fa-headset"></i>
        <h3>Support 24/7</h3>
        <p>Kami selalu siap membantu kebutuhan belanjamu kapan saja.</p>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: "Home"
}
</script>

<style scoped>
.fade-in {
  animation: fadeIn 0.8s ease-in;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}

.home-container {
  text-align: center;
  color: white;
  padding: 60px 20px;
}

.hero {
  padding: 60px 30px;
  border-radius: 20px;
  margin-bottom: 50px;
}

.hero-title {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 15px;
}
.hero-title span {
  background: linear-gradient(135deg, #ff4081, #7e57c2);
  -webkit-background-clip: text;
   background-clip: text;
  -webkit-text-fill-color: transparent;
}
.hero-subtitle {
  font-size: 1.2rem;
  margin-bottom: 30px;
  opacity: 0.9;
}

.btn-explore {
  display: inline-block;
  padding: 14px 28px;
  background: linear-gradient(135deg, #7e57c2, #ff4081);
  color: white;
  font-weight: 600;
  border-radius: 30px;
  text-decoration: none;
  transition: 0.3s;
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
}
.btn-explore:hover {
  transform: scale(1.05) translateY(-3px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.35);
}

.features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}

.feature-card {
  padding: 25px;
  border-radius: 18px;
  text-align: center;
  transition: 0.3s;
}
.feature-card i {
  font-size: 2rem;
  margin-bottom: 15px;
  background: linear-gradient(135deg, #ff4081, #7e57c2);
  -webkit-background-clip: text;
   background-clip: text;
  -webkit-text-fill-color: transparent;
}
.feature-card:hover {
  transform: translateY(-8px) scale(1.03);
  box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.glass-card {
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}
</style>
