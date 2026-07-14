<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h3 class="text-center mb-4">Đăng Ký Tài Khoản</h3>

            <form v-if="step === 1" @submit.prevent="registerRequest">
              <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.name"
                  required
                />
              </div>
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
                  minlength="8"
                />
              </div>

              <div class="mb-4">
                <label class="form-label">Xác nhận mật khẩu</label>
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
                class="btn btn-success w-100"
                :disabled="isLoading"
              >
                {{ isLoading ? "Đang tạo..." : "Tiếp tục" }}
              </button>

              <div class="text-center mt-3">
                Đã có tài khoản?
                <NuxtLink to="/auth" class="text-decoration-none"
                  >Đăng nhập</NuxtLink
                >
              </div>
            </form>

            <form v-if="step === 2" @submit.prevent="verifyOtp">
              <div class="alert alert-success py-2 text-center">
                Mã OTP vừa được gửi đến <b>{{ form.email }}</b>
              </div>
              <div class="mb-4">
                <label class="form-label">Nhập mã OTP (6 số)</label>
                <input
                  type="text"
                  class="form-control text-center fs-4"
                  v-model="otp"
                  required
                />
              </div>

              <button
                type="submit"
                class="btn btn-primary w-100"
                :disabled="isLoading"
              >
                {{ isLoading ? "Đang xác thực..." : "Xác thực & Hoàn tất" }}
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
  name: "RegisterPage",

  data() {
    return {
      step: 1,
      otp: "",
      form: {
        name: "",
        email: "",
        password: "",
        password_confirmation: "",
        role: 3,
        status: 1,
      },
      isLoading: false,
      errorMessage: "",
    };
  },

  methods: {
    async registerRequest() {
      try {
        this.isLoading = true;
        this.errorMessage = "";
        await this.$api.post("/auth/register", this.form);
        this.step = 2;
      } catch (error) {
        this.errorMessage =
          error.response?.data?.message ||
          "Đăng ký thất bại, email đã tồn tại!";
      } finally {
        this.isLoading = false;
      }
    },

    async verifyOtp() {
      try {
        this.isLoading = true;
        this.errorMessage = "";
        await this.$api.post("/auth/verify-register", {
          email: this.form.email,
          otp: this.otp,
        });
        alert("Đăng ký thành công! Hãy đăng nhập để tiếp tục.");
        this.$router.push("/auth");
      } catch (error) {
        this.errorMessage =
          error.response?.data?.message || "Mã OTP không hợp lệ!";
      } finally {
        this.isLoading = false;
      }
    },
  },
};
</script>
