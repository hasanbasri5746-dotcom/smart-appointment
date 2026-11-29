<?php

declare(strict_types=1);

/**
 * Rota tanımları: [HTTP_METHOD, URI, Controller@method, [middleware...]]
 * URI parametreleri {ad} biçiminde yazılır ve controller metoda aynı isimle aktarılır.
 */
return [
    // ---------------- Herkese açık ----------------
    ['GET', '/', 'App\Controllers\HomeController@index', []],
    ['POST', '/iletisim', 'App\Controllers\HomeController@contactPost', ['csrf']],
    ['GET', '/hizmetler', 'App\Controllers\ServiceController@index', []],
    ['GET', '/hizmetler/{id}', 'App\Controllers\ServiceController@show', []],

    // ---------------- Kimlik doğrulama ----------------
    ['GET', '/login', 'App\Controllers\AuthController@login', ['guest']],
    ['POST', '/login', 'App\Controllers\AuthController@loginPost', ['csrf', 'guest']],
    ['GET', '/uye-ol', 'App\Controllers\AuthController@register', ['guest']],
    ['POST', '/uye-ol', 'App\Controllers\AuthController@registerPost', ['csrf', 'guest']],
    ['POST', '/cikis', 'App\Controllers\AuthController@logout', ['csrf', 'auth']],
    ['GET', '/sifremi-unuttum', 'App\Controllers\AuthController@forgot', ['guest']],
    ['POST', '/sifremi-unuttum', 'App\Controllers\AuthController@forgotPost', ['csrf', 'guest']],
    ['GET', '/sifre-sifirla', 'App\Controllers\AuthController@reset', ['guest']],
    ['POST', '/sifre-sifirla', 'App\Controllers\AuthController@resetPost', ['csrf', 'guest']],

    // ---------------- Kullanıcı paneli ----------------
    ['GET', '/dashboard', 'App\Controllers\UserController@dashboard', ['auth']],
    ['GET', '/profil', 'App\Controllers\UserController@profile', ['auth']],
    ['POST', '/profil', 'App\Controllers\UserController@profilePost', ['auth', 'csrf']],
    ['GET', '/sifre-degistir', 'App\Controllers\AuthController@changePassword', ['auth']],
    ['POST', '/sifre-degistir', 'App\Controllers\AuthController@changePasswordPost', ['auth', 'csrf']],

    ['GET', '/randevu-olustur', 'App\Controllers\AppointmentController@create', ['auth']],
    ['POST', '/randevu-olustur', 'App\Controllers\AppointmentController@createPost', ['auth', 'csrf']],
    ['GET', '/randevularim', 'App\Controllers\AppointmentController@index', ['auth']],
    ['GET', '/gecmis-randevular', 'App\Controllers\AppointmentController@history', ['auth']],
    ['GET', '/randevularim/{id}', 'App\Controllers\AppointmentController@show', ['auth']],
    ['POST', '/randevularim/{id}/iptal', 'App\Controllers\AppointmentController@cancelPost', ['auth', 'csrf']],
    ['GET', '/randevularim/{id}/degistir', 'App\Controllers\AppointmentController@edit', ['auth']],
    ['POST', '/randevularim/{id}/degistir', 'App\Controllers\AppointmentController@updatePost', ['auth', 'csrf']],
    ['GET', '/takvimim', 'App\Controllers\AppointmentController@calendar', ['auth']],
    ['GET', '/randevularim/{id}/puan', 'App\Controllers\ReviewController@create', ['auth']],
    ['POST', '/randevularim/{id}/puan', 'App\Controllers\ReviewController@store', ['auth', 'csrf']],

    ['GET', '/bildirimler', 'App\Controllers\NotificationController@index', ['auth']],
    ['POST', '/bildirimler/{id}/okundu', 'App\Controllers\NotificationController@markRead', ['auth', 'csrf']],
    ['POST', '/bildirimler/okundu', 'App\Controllers\NotificationController@markAll', ['auth', 'csrf']],
    ['POST', '/bildirimler/{id}/sil', 'App\Controllers\NotificationController@delete', ['auth', 'csrf']],

    // ---------------- AJAX ----------------
    ['GET', '/api/services', 'App\Controllers\AppointmentController@services', ['auth']],
    ['GET', '/api/staff', 'App\Controllers\AppointmentController@staff', ['auth']],
    ['GET', '/api/slots', 'App\Controllers\AppointmentController@slots', ['auth']],

    // ---------------- Yönetim paneli ----------------
    ['GET', '/admin', 'App\Controllers\AdminController@dashboard', ['admin', 'admin_password']],

    ['GET', '/admin/randevular', 'App\Controllers\AdminController@appointments', ['admin', 'admin_password']],
    ['GET', '/admin/takvim', 'App\Controllers\AdminController@calendar', ['admin', 'admin_password']],
    ['GET', '/admin/yorumlar', 'App\Controllers\AdminController@reviews', ['admin', 'admin_password']],
    ['GET', '/admin/randevular/{id}', 'App\Controllers\AdminController@appointmentShow', ['admin', 'admin_password']],
    ['POST', '/admin/randevular/{id}/durum', 'App\Controllers\AdminController@updateStatus', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/randevular/disport', 'App\Controllers\AdminController@export', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/kullanicilar', 'App\Controllers\AdminController@users', ['admin', 'admin_password']],
    ['GET', '/admin/kullanicilar/{id}', 'App\Controllers\AdminController@userEdit', ['admin', 'admin_password']],
    ['POST', '/admin/kullanicilar/{id}', 'App\Controllers\AdminController@userUpdate', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/kullanicilar/{id}/durum', 'App\Controllers\AdminController@userToggle', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/kategoriler', 'App\Controllers\AdminController@categories', ['admin', 'admin_password']],
    ['POST', '/admin/kategoriler', 'App\Controllers\AdminController@categoryStore', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/kategoriler/{id}', 'App\Controllers\AdminController@categoryUpdate', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/hizmetler', 'App\Controllers\AdminController@services', ['admin', 'admin_password']],
    ['POST', '/admin/hizmetler', 'App\Controllers\AdminController@serviceStore', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/hizmetler/{id}', 'App\Controllers\AdminController@serviceUpdate', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/hizmetler/{id}/durum', 'App\Controllers\AdminController@serviceToggle', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/personeller', 'App\Controllers\AdminController@staff', ['admin', 'admin_password']],
    ['POST', '/admin/personeller', 'App\Controllers\AdminController@staffStore', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/personeller/{id}', 'App\Controllers\AdminController@staffUpdate', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/personeller/{id}/durum', 'App\Controllers\AdminController@staffToggle', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/calisma-saatleri', 'App\Controllers\AdminController@workingHours', ['admin', 'admin_password']],
    ['POST', '/admin/calisma-saatleri', 'App\Controllers\AdminController@workingHoursSave', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/tatil-gunleri', 'App\Controllers\AdminController@holidays', ['admin', 'admin_password']],
    ['POST', '/admin/tatil-gunleri', 'App\Controllers\AdminController@holidayStore', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/tatil-gunleri/{id}/sil', 'App\Controllers\AdminController@holidayDelete', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/bildirimler', 'App\Controllers\NotificationController@adminIndex', ['admin', 'admin_password']],
    ['POST', '/admin/bildirimler', 'App\Controllers\NotificationController@adminStore', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/raporlar', 'App\Controllers\AdminController@reports', ['admin', 'admin_password']],
    ['GET', '/admin/ayarlar', 'App\Controllers\AdminController@settings', ['admin', 'admin_password']],
    ['POST', '/admin/ayarlar', 'App\Controllers\AdminController@settingsPost', ['admin', 'admin_password', 'csrf']],

    ['GET', '/admin/sifre-degistir', 'App\Controllers\AuthController@changePassword', ['admin', 'admin_password']],
    ['POST', '/admin/sifre-degistir', 'App\Controllers\AuthController@changePasswordPost', ['admin', 'admin_password', 'csrf']],
    ['POST', '/admin/cikis', 'App\Controllers\AuthController@logout', ['admin', 'csrf']],
];
