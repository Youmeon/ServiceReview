<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use App\Interfaces\SurveyInterface;
use App\Validator\Validator;

class ReviewModel implements SurveyInterface
{
	function __construct(private Database $connect) {}

	function searchID(string $id): bool
	{
		$link = $this->connect->getConnection();

		$sql = "SELECT 1 FROM reviews WHERE user_id = ? LIMIT 1";
		$stmt = $link->prepare($sql);
		$stmt->bind_param('i', $id);
		$stmt->execute();

		return $stmt->get_result()->fetch_assoc() !== null;
	}

	public function hasReview(int $userId): bool
	{
		$link = $this->connect->getConnection();

		$sql = "
        SELECT 1
        FROM reviews
        WHERE user_id = ?
          AND assessment IS NOT NULL
        LIMIT 1
    ";

		$stmt = $link->prepare($sql);
		$stmt->bind_param('i', $userId);
		$stmt->execute();

		return $stmt->get_result()->fetch_assoc() !== null;
	}

	public function validate(array $data): array
	{
		$rules = [
			'assessment' => [
				'type' => 'int',
				'required' => true,
				'min' => 1,
				'max' => 5,
			],
			'comment' => [
				'type' => 'string',
				'required' => false,
				'maxLen' => 500,
			],
		];

		$validator = new Validator();
		return $validator->validate($data, $rules);
	}

	public function saveReview(int $userId, array $data): void
	{
		$link = $this->connect->getConnection();

		$sql = "
        UPDATE reviews
        SET assessment = ?, comment = ?
        WHERE user_id = ?
          AND assessment IS NULL
    ";

		$stmt = $link->prepare($sql);

		$assessment = (int) $data['assessment'];
		$comment = $data['comment'] ?? null;

		$stmt->bind_param('isi', $assessment, $comment, $userId);
		$stmt->execute();
	}
}
