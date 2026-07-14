<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h3 class="text-center mb-4 font-weight-bold">Đăng Nhập</h3>
            <form @submit.prevent="login">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                  type="email"
                  class="form-control"
                  v-model="form.email"
                  required
                />
              </div>
              <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <input
                  type="password"
                  class="form-control"
                  v-model="form.password"
                  required
                />
              </div>

              <button
                type="submit"
                class="btn btn-primary w-100"
                :disabled="isLoading"
              >
                {{ isLoading ? "Đang xử lý..." : "Đăng nhập" }}
              </button>

              <div class="d-flex justify-content-between mt-3">
                <NuxtLink
                  to="/auth/forgot-password"
                  class="text-decoration-none"
                  >Quên mật khẩu?</NuxtLink
                >
                <NuxtLink
                  to="/auth/register"
                  class="text-decoration-none text-success"
                  >Đăng ký ngay</NuxtLink
                >
              </div>

              <div
                v-if="errorMessage"
                class="alert alert-danger mt-3 mb-0 py-2 text-center"
              >
                {{ errorMessage }}
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { errorMessages } from "vue/compiler-sfc";

export default {
  name: "LoginPage",

  data() {
    return {
      form: {
        email: "",
        password: "",
      },
      isLoading: false,
      errorMessage: "",
    };
  },

  methods: {
    async login() {
      try {
        this.isLoading = true;
        this.errorMessage = "";

        const response = await this.$api.post("auth/login", this.form);

        localStorage.setItem("auth_token", response.data.access_token);
        localStorage.setItem("user_data", JSON.stringify(response.data.user));

        window.dispatchEvent(new CustomEvent("user-logged-in"));

        alert("Đăng nhập thành công");
        this.$router.push("/");
      } catch (error) {
        this.errorMessage =
          error.response?.data?.message || "Đăng nhập thất bại";
      } finally {
        this.isLoading = false;
      }
    },
  },
};
</script>
