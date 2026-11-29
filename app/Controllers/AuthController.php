<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Csrf;
use App\Helpers\Validator;
use App\Models\LoginAttempt;
use App\Models\Notification;
use App\Models\PasswordReset;
use App\Models\User;

final class AuthController extends Controller
{
    protected string $layout = 'auth';

    public function login(): void
    {
        $this->view('auth.login', ['title' => 'Giriş Yap']);
    }

    public function loginPost(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $validator = Validator::make($_POST, [
            'email' => 'required|email|max:190',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            session()->flashInput($validator->validated());
            flash('errors', $validator->errors());
            redirect('/login');
        }

        $locked = LoginAttempt::lockedFor($email);
        if ($locked > 0) {
            flash('error', "Çok fazla başarısız deneme. {$locked} saniye sonra tekrar deneyin.");
            redirect('/login');
        }

        $user = User::findActiveByEmail($email);
        if ($user === null || !User::verifyPassword($user, $password)) {
            LoginAttempt::fail($email);
            session()->flashInput(['email' => $email]);
            flash('error', 'E-posta veya şifre hatalı.');
            redirect('/login');
        }

        if (User::needsRehash($user)) {
            User::updatePassword((int) $user['id'], $password);
        }

        LoginAttempt::clear($email);
        auth()->login($user);

        $intended = session()->pullIntended();
        redirect($intended ?: ($user['role'] === 'admin' ? '/admin' : '/dashboard'));
    }

    public function register(): void
    {
        $this->view('auth.register', ['title' => 'Üye Ol']);
    }

    public function registerPost(): void
    {
        $validator = Validator::make($_POST, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email|max:190|unique:users,email',
            'phone' => 'required|phone|max:25',
            'password' => 'required|min:8|max:100|confirmed',
        ], [
            'full_name.min' => 'Ad soyad en az 3 karakter olmalıdır.',
            'password.min' => 'Şifre en az 8 karakter olmalıdır.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
        ]);

        if ($validator->fails()) {
            $input = $validator->validated();
            unset($input['password']);
            session()->flashInput($input);
            flash('errors', $validator->errors());
            redirect('/uye-ol');
        }

        $data = $validator->validated();
        $id = User::register($data);
        $user = User::find($id);

        Notification::create(
            $id,
            'Hoş geldiniz',
            'Akıllı Randevu sistemine hoş geldiniz. Hemen randevu oluşturabilirsiniz.',
            'system'
        );

        auth()->login($user);
        flash('success', 'Hesabınız oluşturuldu. Hoş geldiniz!');
        redirect('/dashboard');
    }

    public function logout(): void
    {
        auth()->logout();
        redirect('/');
    }

    public function forgot(): void
    {
        $this->view('auth.forgot', [
            'title' => 'Şifremi Unuttum',
            'resetLink' => flash('reset_link'),
        ]);
    }

    public function forgotPost(): void
    {
        $validator = Validator::make($_POST, ['email' => 'required|email']);
        if ($validator->fails()) {
            flash('error', 'Geçerli bir e-posta adresi girin.');
            redirect('/sifremi-unuttum');
        }

        $user = User::findActiveByEmail((string) $_POST['email']);
        if ($user === null) {
            // Kayıtlı olmayan e-postalar için aynı mesaj gösterilir; demo ortamda bağlantı yalnızca kayıtlı kullanıcıda ekranda üretilir.
            flash('success', 'Bu e-posta kayıtlıysa sıfırlama bağlantısı oluşturuldu.');
            redirect('/sifremi-unuttum');
        }

        PasswordReset::invalidateForUser((int) $user['id']);
        $token = PasswordReset::createToken((int) $user['id']);
        $link = url('/sifre-sifirla?token=' . urlencode($token));
        flash('reset_link', $link);
        flash('success', 'Sıfırlama bağlantısı oluşturuldu. E-posta altyapısı henüz bağlanmadığı için bağlantı aşağıda gösterilir.');
        redirect('/sifremi-unuttum');
    }

    public function reset(): void
    {
        $token = (string) ($_GET['token'] ?? '');
        $this->view('auth.reset', ['title' => 'Yeni Şifre Belirle', 'token' => $token]);
    }

    public function resetPost(): void
    {
        $token = (string) ($_POST['token'] ?? '');
        $reset = PasswordReset::findValid($token);
        if ($reset === null) {
            flash('error', 'Bağlantı geçersiz veya süresi dolmuş.');
            redirect('/sifremi-unuttum');
        }

        $validator = Validator::make($_POST, [
            'password' => 'required|min:8|max:100|confirmed',
        ], ['password.confirmed' => 'Şifreler eşleşmiyor.', 'password.min' => 'Şifre en az 8 karakter olmalıdır.']);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/sifre-sifirla?token=' . urlencode($token));
        }

        User::updatePassword((int) $reset['user_id'], (string) $_POST['password']);
        PasswordReset::markUsed((int) $reset['id']);
        flash('success', 'Şifreniz güncellendi. Giriş yapabilirsiniz.');
        redirect('/login');
    }

    public function changePassword(): void
    {
        $isAdmin = auth()->isAdmin();
        $this->view(
            $isAdmin ? 'admin.change_password' : 'user.change_password',
            ['title' => 'Şifre Değiştir'],
            $isAdmin ? 'admin' : 'app'
        );
    }

    public function changePasswordPost(): void
    {
        $isAdmin = auth()->isAdmin();
        $back = $isAdmin ? '/admin/sifre-degistir' : '/sifre-degistir';

        $validator = Validator::make($_POST, [
            'current_password' => 'required',
            'password' => 'required|min:8|max:100|confirmed',
        ], [
            'password.confirmed' => 'Yeni şifreler eşleşmiyor.',
            'password.min' => 'Yeni şifre en az 8 karakter olmalıdır.',
        ]);

        $user = auth()->user();
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect($back);
        }
        if (!User::verifyPassword($user, (string) $_POST['current_password'])) {
            flash('error', 'Mevcut şifreniz hatalı.');
            redirect($back);
        }
        if (password_verify((string) $_POST['password'], $user['password'])) {
            flash('error', 'Yeni şifreniz mevcut şifrenizden farklı olmalıdır.');
            redirect($back);
        }

        User::updatePassword((int) $user['id'], (string) $_POST['password']);
        if ($isAdmin) {
            \App\Models\Setting::save(['admin_password_change_required' => '0'], ['admin_password_change_required']);
        }
        Csrf::regenerate();
        flash('success', 'Şifreniz başarıyla güncellendi.');
        redirect($isAdmin ? '/admin' : '/dashboard');
    }
}
