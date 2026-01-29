<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Interfaces\SurveyInterface;

final class ReviewController
{
    function __construct(
        public SurveyInterface $model
    ) {}

    public function run(): void
    {
        $clientId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $method = $_SERVER['REQUEST_METHOD'];

        if (!$clientId || !$this->model->searchID((string) $clientId)) {
            $this->render('error');
        }

        if ($this->model->hasReview($clientId)) {
            $this->render('hasReview');
        }

        if ($method === 'GET') {
            $this->render('form');
        }

        $formData = [
            'assessment' => filter_input(INPUT_POST, 'assessment', FILTER_UNSAFE_RAW),
            'comment'    => filter_input(INPUT_POST, 'comment', FILTER_UNSAFE_RAW),
        ];

        $result = $this->model->validate($formData);

        if (!$result['ok']) {
            $errors = $result['errors'];
            $old = $formData;

            $this->render('form', compact('errors', 'old'));
        }

        $this->model->saveReview($clientId, $result['data']);

        $this->render('thanks');
    }

    public function render(string $view, array $data = []): void
    {
        extract($data);
        include __DIR__ . '/../Views/' . $view . '.php';
        exit;
    }
}
