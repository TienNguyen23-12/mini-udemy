<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h3 class="text-center mb-4">Khôi Phục Mật Khẩu</h3>

            <form v-if="step === 1" @submit.prevent="sendOtp">
              <div class="mb-3">
                <label class="form-label">Nhập Email của bạn</label>
                <input
                  type="email"
                  class="form-control"
                  v-model="email"
                  required
                />
              </div>
              <button
                type="submit"
                class="btn btn-primary w-100"
                :disabled="isLoading"
              >
                {{ isLoading ? "Đang gửi..." : "Gửi mã OTP" }}
              </button>
              <div class="text-center mt-3">
                <NuxtLink to="/auth" class="text-decoration-none"
                  >Quay lại đăng nhập</NuxtLink
                >
              </div>
            </form>

            <form v-if="step === 2" @submit.prevent="resetPassword">
              <div class="alert alert-success py-2">
                Mã OTP đã được gửi đến: <b>{{ email }}</b>
              </div>
              <div class="mb-3">
                <label class="form-label">Mã OTP (6 số)</label>
                <input
                  type="text"
                  class="form-control"
                  v-model="otp"
                  required
                />
              </div>
              <div class="mb-4">
                <label class="form-label">Mật khẩu mới</label>
                <input
                  type="password"
                  class="form-control"
                  v-model="newPassword"
                  required
                  minlength="8"
                />
              </div>
              <button
                type="submit"
                class="btn btn-success w-100"
                :disabled="isLoading"
              >
                {{ isLoading ? "Đang lưu..." : "Xác nhận đổi mật khẩu" }}
              </button>
            </form>

            <div
              v-if="errorMessage"
              class="alert alert-danger mt-3 mb-0 py-2 text-center"
            >
              {{ errorMessage }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ForgotPasswordPage",

  data() {
    return {
      step: 1,
      email: "",
      otp: "",
      newPassword: "",
      isLoading: false,
      errorMessage: "",
    };
  },

  methods: {
    async sendOtp() {
      try {
        this.isLoading = true;
        this.errorMessage = "";

        await this.$api.post("/auth/forgot-password", {
          email: this.email,
        });
        this.step = 2;
      } catch (error) {
        this.errorMessage =
          error.response?.data?.messages || "Không tìm thấy email!";
      } finally {
        this.isLoading = false;
      }
    },

    async resetPassword() {
      try {
        this.isLoading = true;
        this.errorMessage = "";

        await this.$api.post("auth/reset-password", {
          email: this.email,
          otp: this.otp,
          password: this.newPassword,
        });
        alert("Đổi mật khẩu thành công! Vui lòng đăng nhập lại.");
        this.$router.push("/auth");
      } catch (error) {
        this.errorMessage =
          error.response?.data?.message || "Mã OTP sai hoặc hết hạn!";
      } finally {
        this.isLoading = false;
      }
    },
  },
};
</script>
