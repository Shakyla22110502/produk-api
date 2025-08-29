// src/stores/auth.js
import { defineStore } from "pinia";
import api from "../axios";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null, 
    token: localStorage.getItem("token") || null,
    role: localStorage.getItem("role") || null, 
  }),
  actions: {
    // LOGIN
    async login(email, password) {
      const res = await api.post("/login", { email, password });
      
      this.user = res.data.user;
      this.token = res.data.token;
      this.role = res.data.user.role; 

      localStorage.setItem("token", res.data.token);
      localStorage.setItem("role", res.data.user.role);
    },

    // FETCH USER DETAIL
    async fetchUser() {
      if (this.token) {
        const res = await api.get("/user", {
          headers: { Authorization: `Bearer ${this.token}` },
        });
        this.user = res.data;
        this.role = res.data.role;
        localStorage.setItem("role", res.data.role);
      }
    },

    // LOGOUT
    async logout() {
      try {
        await api.post("/logout", {}, {
          headers: { Authorization: `Bearer ${this.token}` },
        });
      } catch (e) {
        console.error("Logout error:", e);
      }
      
      this.user = null;
      this.token = null;
      this.role = null;

      localStorage.removeItem("token");
      localStorage.removeItem("role");
    },

    // cek apakah admin
    isAdmin() {
      return this.role === "admin";
    },

    // cek apakah user biasa
    isUser() {
      return this.role === "user";
    }
  },
});
