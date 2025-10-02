<div class="auth-container">
    <div class="auth-box">
        <h2><?= __('common.register') ?></h2>

        <?php if (flash('error')): ?>
            <div class="alert alert-error"><?= esc(flash('error')) ?></div>
        <?php endif; ?>

        <form action="<?= url('/register') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label><?= __('auth.name') ?></label>
                <input type="text" name="name" required value="<?= old('name') ?>">
                <?php if (error('name')): ?>
                    <span class="error"><?= esc(error('name')) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label><?= __('auth.email') ?></label>
                <input type="email" name="email" required value="<?= old('email') ?>">
                <?php if (error('email')): ?>
                    <span class="error"><?= esc(error('email')) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label><?= __('auth.phone') ?></label>
                <input type="tel" name="phone" required value="<?= old('phone') ?>">
                <?php if (error('phone')): ?>
                    <span class="error"><?= esc(error('phone')) ?></span>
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
                <label><?= __('auth.confirm_password') ?></label>
                <input type="password" name="password_confirm" required>
                <?php if (error('password_confirm')): ?>
                    <span class="error"><?= esc(error('password_confirm')) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label><?= __('auth.role') ?></label>
                <select name="role" required>
                    <option value="buyer"><?= __('auth.buyer') ?></option>
                    <option value="owner"><?= __('auth.owner') ?></option>
                    <option value="agent"><?= __('auth.agent') ?></option>
                    <option value="agency"><?= __('auth.agency') ?></option>
                </select>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="terms" required>
                    <?= __('auth.agree_terms') ?>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block"><?= __('common.register') ?></button>
        </form>

        <p class="auth-footer">
            <?= __('auth.already_have_account') ?>
            <a href="<?= url('/login') ?>"><?= __('common.login') ?></a>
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
    max-width: 500px;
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
.form-group input,
.form-group select {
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
.error {
    color: #dc3545;
    font-size: 14px;
    margin-top: 5px;
    display: block;
}
</style>
