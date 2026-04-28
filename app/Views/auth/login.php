<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Logo / Brand -->
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px; background: linear-gradient(135deg, #646464 0%, #ba1f1f 100%); 
                                    border-radius: 15px;">
                            <i class="bi bi-shield-lock-fill text-white fs-1"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Risk Analysis System</h4>
                        <p class="text-muted small mb-0">Silakan login untuk melanjutkan</p>
                    </div>

                    <!-- Alert Messages -->
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                            <i class="bi bi-check-circle me-1"></i>
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form action="<?= base_url('auth/login') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <!-- Username Field -->
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold small text-secondary">
                                <i class="bi bi-person-circle me-1"></i>Username
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" 
                                       name="username" 
                                       id="username"
                                       class="form-control border-start-0 rounded-end-3 <?= session('error') ? 'is-invalid' : '' ?>"
                                       placeholder="Masukkan username"
                                       value="<?= old('username') ?>"
                                       autofocus
                                       required>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small text-secondary">
                                <i class="bi bi-key me-1"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       class="form-control border-start-0 rounded-end-3"
                                       placeholder="Masukkan password"
                                       required>
                                <button class="btn btn-outline-danger border-start-0" 
                                        type="button" 
                                        id="togglePassword">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                            <div class="form-text text-end">
                                <small>
                                    <a href="<?= base_url('forgot-password') ?>" class="text-decoration-none small">
                                        Lupa password?
                                    </a>
                                </small>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 mb-3"
                                style="background: linear-gradient(135deg, #ba1f1f 100%) ;">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                        </button>

                        <!-- Additional Info -->
                        <div class="text-center">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i> Sistem Analisis Risiko Keamanan Informasi
                            </small>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Demo Credentials (optional, only for development) -->
            <?php if (ENVIRONMENT !== 'development'): ?>
            <div class="text-center mt-3">
                <div class="card bg-light border-0 shadow-sm rounded-3">
                    <div class="card-body py-2">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> Demo: admin / password123
                        </small>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- JavaScript for Toggle Password -->
<script>
document.getElementById('togglePassword')?.addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }
});
</script>

<?= $this->endSection() ?>