<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <NuxtLink class="navbar-brand fw-bold" to="/">📚 Mini Udemy</NuxtLink>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <div class="d-flex align-items-center mt-3 mt-lg-0">
          <template v-if="user">
            <span class="text-white me-3">
              Xin chào, <strong>{{ user.name }}</strong>
            </span>
            <NuxtLink
              class="btn btn-outline-info btn-sm me-2"
              to="/auth/change-password"
              >Đổi Mật Khẩu</NuxtLink
            >
            <button class="btn btn-danger btn-sm" @click="logout">
              Đăng xuất
            </button>
          </template>

          <template v-else>
            <NuxtLink class="btn btn-outline-light btn-sm me-2" to="/auth"
              >Đăng nhập</NuxtLink
            >
            <NuxtLink class="btn btn-primary btn-sm" to="/auth/register"
              >Đăng ký</NuxtLink
            >
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
export default {
  name: "WebHeader",

  data() {
    return {
      user: null,
    };
  },

  mounted() {
    this.checkLoginStatus();

    window.addEventListener("user-logged-in", () => {
      this.checkLoginStatus();
    });
  },

  methods: {
    checkLoginStatus() {
      const userData = localStorage.getItem("user_data");

      if (userData) {
        this.user = JSON.parse(userData);
      }
    },

    async logout() {
      if (!confirm("Bạn có chắc chắn muốn đăng xuất?")) {
        return;
      }

      try {
        await this.$api.post("/auth/logout");
      } catch (error) {
        console.log("Lỗi server");
      } finally {
        localStorage.removeItem("auth_token");
        localStorage.removeItem("user_data");
        this.user = null;

        window.location.href = "/auth";
      }
    },
  },
};
</script>
