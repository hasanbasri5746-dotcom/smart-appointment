<?php
$user = array_merge([
    'full_name' => '', 'email' => '', 'phone' => '', 'role' => 'user',
    'profile_image' => null, 'created_at' => null,
], $user ?? []);
$avatar = !empty($user['profile_image']) ? asset($user['profile_image']) : null;
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-sa text-center h-100">
            <div class="mx-auto mb-3 rounded-circle overflow-hidden d-grid place-items-center" style="width:110px;height:110px;background:rgba(30,58,138,.1);border:3px solid var(--sa-surface);box-shadow:0 0 0 1px var(--sa-border)">
                <?php if ($avatar): ?>
                    <img src="<?= e($avatar) ?>" alt="Profil fotoğrafı" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <i class="bi bi-person-circle text-primary" style="font-size:3.5rem"></i>
                <?php endif; ?>
            </div>
            <h2 class="h5 fw-bold mb-0"><?= e($user['full_name']) ?></h2>
            <p class="text-secondary small mb-2"><?= e($user['email']) ?></p>
            <span class="badge bg-primary-subtle text-primary"><?= $user['role'] === 'admin' ? 'Yönetici' : 'Kullanıcı' ?></span>
            <hr>
            <p class="small text-secondary mb-1"><i class="bi bi-telephone me-2"></i><?= e($user['phone']) ?></p>
            <p class="small text-secondary"><i class="bi bi-calendar me-2"></i>Kayıt: <?= e(format_date($user['created_at'])) ?></p>
            <a href="<?= e(url('/sifre-degistir')) ?>" class="btn btn-outline-primary btn-sm w-100 mt-2"><i class="bi bi-key me-2"></i>Şifre Değiştir</a>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-sa">
            <h1 class="h4 fw-bold mb-1">Profil bilgileri</h1>
            <p class="text-secondary small mb-4">Bilgilerinizi güncelleyebilir, profil fotoğrafı yükleyebilirsiniz.</p>
            <form method="post" action="<?= e(url('/profil')) ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="full_name">Ad Soyad</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?= e(old('full_name', $user['full_name'])) ?>" required>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="email">E-posta</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e(old('email', $user['email'])) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="phone">Telefon</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="<?= e(old('phone', $user['phone'])) ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="profile_image">Profil Fotoğrafı <span class="text-secondary fw-normal">(JPG, PNG, WEBP - en fazla 2 MB)</span></label>
                    <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/webp,image/gif">
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Değişiklikleri Kaydet</button>
            </form>
        </div>
    </div>
</div>
