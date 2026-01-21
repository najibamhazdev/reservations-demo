import { createRouter, createWebHistory } from "vue-router";
import LoginPage from "../pages/LoginPage.vue";
import DashboardPage from "../pages/DashboardPage.vue";
import NewReservationPage from "../pages/NewReservationPage.vue";
import { useAuthStore } from "../stores/auth";

const routes = [
  { path: "/login", name: "login", component: LoginPage },
  { path: "/", name: "dashboard", component: DashboardPage, meta: { requiresAuth: true } },
  { path: "/reservations/new", name: "reservation-new", component: NewReservationPage, meta: { requiresAuth: true } },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to) => {
  const auth = useAuthStore();

  if (to.meta.requiresAuth) {
    if (!auth.token) return { name: "login" };
    if (!auth.user) {
      const ok = await auth.fetchMe();
      if (!ok) return { name: "login" };
    }
  }

  if (to.name === "login" && auth.token) return { name: "dashboard" };
  return true;
});

export default router;
