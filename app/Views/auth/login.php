<div class="auth-container">
    <div class="auth-box">
        <h2><?= __('common.login') ?></h2>

        <?php if (flash('error')): ?>
            <div class="alert alert-error"><?= esc(flash('error')) ?></div>
        <?php endif; ?>

        <form action="<?= url('/login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label><?= __('auth.email') ?></label>
                <input type="email" name="email" required value="<?= old('email') ?>">
                <?php if (error('email')): ?>
                    <span class="error"><?= esc(error('email')) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label><?= __('auth.password') ?></label>
                <input type="password" name="password" required>
                <?php if (error('password')): ?>
                    <span class="error"><?= esc(error('password')) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="remember"> <?= __('auth.remember_me') ?>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block"><?= __('common.login') ?></button>
        </form>

        <p class="auth-footer">
            <?= __('auth.dont_have_account') ?>
            <a href="<?= url('/register') ?>"><?= __('common.register') ?></a>
        </p>
    </div>
</div>

<style>
.auth-container {
    min-height: calc(100vh - 300px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}
.auth-box {
    background: white;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-width: 400px;
    width: 100%;
}
.auth-box h2 {
    margin-bottom: 30px;
    text-align: center;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}
.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.auth-footer {
    text-align: center;
    margin-top: 20px;
}
.btn-block {
    width: 100%;
}
</style>
