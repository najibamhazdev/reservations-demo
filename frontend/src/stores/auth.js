import { defineStore } from "pinia";
import http from "../api/http";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null,
    token: localStorage.getItem("token") || null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthed: (s) => !!s.token,
    isAdmin: (s) => s.user?.role === "admin",
    isManager: (s) => s.user?.role === "manager",
  },

  actions: {
    async login({ email, password }) {
      this.loading = true;
      this.error = null;

      try {
        const res = await http.post("/login", {
          email,
          password,
          device_name: "web",
        });

        this.token = res.data.token;
        localStorage.setItem("token", this.token);

        this.user = res.data.user;
        return true;
      } catch (e) {
        this.error =
          e?.response?.data?.message ||
          e?.response?.data?.errors?.email?.[0] ||
          "Login failed";
        this.token = null;
        localStorage.removeItem("token");
        return false;
      } finally {
        this.loading = false;
      }
    },

    async fetchMe() {
      if (!this.token) return false;
      try {
        const res = await http.get("/me");
        this.user = res.data.user;
        return true;
      } catch {
        this.logoutLocal();
        return false;
      }
    },

    async logout() {
      try {
        await http.post("/logout");
      } catch {
        // ignore
      }
      this.logoutLocal();
    },

    logoutLocal() {
      this.user = null;
      this.token = null;
      localStorage.removeItem("token");
    },
  },
});
