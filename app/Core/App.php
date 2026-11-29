<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Response;
use App\Helpers\Session;
use App\Helpers\View;
use ReflectionMethod;
use Throwable;

/**
 * Uygulama çekirdeği:.route eşleştirme, middleware zinciri ve controller çağrımı.
 */
final class App
{
    private static ?App $instance = null;

    private Session $session;
    private Auth $auth;
    private array $routes;
    private string $currentUri = '/';

    private function __construct()
    {
        $this->session = new Session();
        $this->auth = new Auth();
        $this->routes = require APP_ROOT . '/routes/web.php';
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public function session(): Session
    {
        return $this->session;
    }

    public function auth(): Auth
    {
        return $this->auth;
    }

    public function run(): void
    {
        $this->registerErrorHandlers();

        $uri = request_path();
        $this->currentUri = $uri;

        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper((string) $_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                $method = $override;
            }
        }

        $matched = null;
        $params = [];

        foreach ($this->routes as $route) {
            if ($route[0] !== $method) {
                continue;
            }
            $pattern = '#^' . preg_replace('#\{([a-zA-Z_]+)\}#', '(?P<$1>\d+)', $route[1]) . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                $matched = $route;
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }
                break;
            }
        }

        if ($matched === null) {
            Response::abort(404);
        }

        try {
            foreach ($matched[3] ?? [] as $middleware) {
                $this->runMiddleware($middleware);
            }

            [$class, $action] = explode('@', $matched[2], 2);
            if (!class_exists($class) || !method_exists($class, $action)) {
                throw new \RuntimeException("Controller bulunamadı: {$class}@{$action}");
            }

            $controller = new $class();
            $reflection = new ReflectionMethod($class, $action);
            $args = [];
            foreach ($reflection->getParameters() as $parameter) {
                $value = $params[$parameter->getName()] ?? null;
                $type = $parameter->getType();
                if (is_string($value) && $type instanceof \ReflectionNamedType) {
                    // URL parametreleri string gelir; controller imzasına göre dönüştür.
                    $value = match ($type->getName()) {
                        'int' => (int) $value,
                        'float' => (float) $value,
                        'bool' => (bool) $value,
                        'string' => (string) $value,
                        default => $value,
                    };
                }
                $args[] = $value;
            }
            $controller->$action(...$args);
        } catch (\Throwable $e) {
            write_log('error', sprintf(
                "%s %s | %s | %s:%d\n%s",
                $method,
                $uri,
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                $e->getTraceAsString()
            ));

            $message = APP_DEBUG
                ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
                : 'İşlem tamamlanamadı. Lütfen daha sonra tekrar deneyin.';

            self::renderErrorResponse($message);
        }
    }

    private static function renderErrorResponse(string $message): never
    {
        if (is_csv_request()) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'CSV oluşturulamadı. Lütfen daha sonra tekrar deneyin.';
            exit;
        }

        if (is_api_request()) {
            Response::json(['error' => $message], 500);
        }

        http_response_code(500);
        View::render('errors/error', [
            'code' => 500,
            'title' => 'Bir hata oluştu',
            'message' => $message,
        ], 'auth');
        exit;
    }

    private function runMiddleware(string $middleware): void
    {
        match ($middleware) {
            'guest' => (new \App\Middleware\GuestMiddleware())->handle(),
            'auth' => (new \App\Middleware\AuthMiddleware())->handle(),
            'admin' => (new \App\Middleware\AdminMiddleware())->handle(),
            'csrf' => (new \App\Middleware\CsrfMiddleware())->handle(),
            'admin_password' => $this->enforceAdminPasswordChange(),
            default => null,
        };
    }

    private function enforceAdminPasswordChange(): void
    {
        if (!$this->auth->isAdmin()) {
            return;
        }
        if (setting('admin_password_change_required', '0') !== '1') {
            return;
        }
        if ($this->currentUri === '/admin/sifre-degistir' || $this->currentUri === '/admin/cikis') {
            return;
        }
        flash('warning', 'Güvenliğiniz için ilk girişte yönetici şifrenizi değiştirmelisiniz.');
        redirect('/admin/sifre-degistir');
    }

    private function registerErrorHandlers(): void
    {
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            // Uyarılar çıktıyı bozmasın (JSON/CSV/redirect); yalnızca loglanır.
            write_log('php', "{$message} @ {$file}:{$line}");
            return true;
        });

        set_exception_handler(static function (Throwable $e): void {
            write_log('error', 'Fatal: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            self::renderErrorResponse(
                APP_DEBUG ? $e->getMessage() : 'İşlem tamamlanamadı. Lütfen daha sonra tekrar deneyin.'
            );
        });
    }
}
