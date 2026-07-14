<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h3 class="text-center mb-4">Đổi Mật Khẩu</h3>
            <form @submit.prevent="changePassword">
              <div class="mb-3">
                <label class="form-label">Mật khẩu hiện tại</label>
                <input
                  type="password"
                  class="form-control"
                  v-model="form.old_password"
                  required
                />
              </div>
              <div class="mb-3">
                <label class="form-label">Mật khẩu mới</label>
                <input
                  type="password"
                  class="form-control"
                  v-model="form.password"
                  required
                  minlength="8"
                />
              </div>
              <div class="mb-4">
                <label class="form-label">Xác nhận mật khẩu mới</label>
                <input
                  type="password"
                  class="form-control"
                  v-model="form.password_confirmation"
                  required
                  minlength="8"
                />
              </div>

              <button
                type="submit"
                class="btn btn-warning w-100"
                :disabled="isLoading"
              >
                {{ isLoading ? "Đang cập nhật..." : "Cập nhật mật khẩu" }}
              </button>

              <div
                v-if="errorMessage"
                class="alert alert-danger mt-3 mb-0 py-2 text-center"
              >
                {{ errorMessage }}
              </div>
              <div
                v-if="successMessage"
                class="alert alert-success mt-3 mb-0 py-2 text-center"
              >
                {{ successMessage }}
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ChangePasswordPage",

  data() {
    return {
      form: {
        old_password: "",
        password: "",
        password_confirmation: "",
      },
      isLoading: false,
      errorMessage: "",
      successMessage: "",
    };
  },

  methods: {
    async changePassword() {
      if (this.form.password !== this.form.password_confirmation) {
        this.errorMessage = "Mật khẩu xác nhận không khớp!";
        this.successMessage = "";
        return;
      }

      try {
        this.isLoading = true;
        this.errorMessage = "";
        this.successMessage = "";

        await this.$api.post("/auth/change-password", this.form);

        this.successMessage = "Đổi mật khẩu thành công!";
        this.form = {
          old_password: "",
          password: "",
          password_confirmation: "",
        };
      } catch (error) {
        this.errorMessage =
          error.response?.data?.message || "Đổi mật khẩu thất bại!";
      } finally {
        this.isLoading = false;
      }
    },
  },
};
</script>
