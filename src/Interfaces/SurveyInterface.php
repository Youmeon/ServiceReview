<?php

declare(strict_types=1);

namespace App\Interfaces;

interface SurveyInterface
{
    function searchID(string $id): bool;
    function validate(array $data): array;
    public function saveReview(int $clientId, array $data): void;
    public function hasReview(int $userId): bool;
}
