<?php

declare(strict_types=1);

namespace App\Database;

use mysqli;
use RuntimeException;


class Database
{
	private ?mysqli $conn = null;

	public function getConnection(): mysqli
	{
		if ($this->conn === null) {
			$this->conn = mysqli_connect('database', 'lamp', 'lamp', 'lamp');
			if (!$this->conn) {
				throw new RuntimeException('Ошибка подключения к БД' . mysqli_connect_error());
			}
			mysqli_set_charset($this->conn, 'utf8mb4');
		}
		return $this->conn;
	}
}
