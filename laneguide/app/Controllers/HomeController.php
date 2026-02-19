<?php

class HomeController {

    public function index(): void {
        $this->render('home/index', ['title' => 'Lane Guide - Lender Directory']);
    }

    public function notFound(): void {
        http_response_code(404);
        $this->render('home/404', ['title' => 'Page Not Found']);
    }

    private function render(string $view, array $data = []): void {
        extract($data);
        $viewFile = BASE_PATH . '/app/Views/' . $view . '.php';
        $layout   = BASE_PATH . '/app/Views/layouts/main.php';

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layout;
    }
}
