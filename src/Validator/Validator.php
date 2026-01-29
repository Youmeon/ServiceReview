<?php

declare(strict_types=1);

namespace App\Validator;

use Webmozart\Assert\Assert;

use InvalidArgumentException;

final class Validator
{
	public function validate(array $input, array $rules): array
	{
		$errors = [];
		$data   = [];

		foreach ($rules as $field => $rule) {
			try {
				$value = $input[$field] ?? null;

				if (is_string($value)) {
					$value = trim($value);
				}

				if (($rule['required'] ?? false) === true) {
					Assert::notNull($value, "Поле '{$field}' обязательно.");
					Assert::notSame($value, '', "Поле '{$field}' обязательно.");
				}

				if (($rule['type'] ?? 'string') === 'int') {
					Assert::integerish($value, "Поле '{$field}' должно быть числом.");

					if (isset($rule['min'], $rule['max'])) {
						Assert::range(
							$value,
							$rule['min'],
							$rule['max'],
							"Поле '{$field}' должно быть от {$rule['min']} до {$rule['max']}."
						);
					}
				}

				if (($rule['type'] ?? 'string') === 'string') {
					if (isset($rule['maxLen'])) {
						Assert::maxLength(
							$value,
							$rule['maxLen'],
							"Поле '{$field}' максимум {$rule['maxLen']} символов."
						);
					}
				}

				$data[$field] = $value;
			} catch (\InvalidArgumentException $e) {
				$errors[$field][] = $e->getMessage();
			}
		}

		return [
			'ok'     => empty($errors),
			'errors' => $errors,
			'data'   => $data,
		];
	}
}
