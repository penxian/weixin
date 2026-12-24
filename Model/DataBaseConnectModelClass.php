<?php
require_once dirname(__FILE__) . '/../config.php';

class DatabaseConnectModel
{
	public function startConnect()
	{
		$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		if (!$conn) {
			die('无法连接数据库: ' . mysqli_connect_error());
		}
		mysqli_set_charset($conn, 'utf8mb4');
		return $conn;
	}
	public function closeConnect($conn)
	{
		if ($conn) {
			mysqli_close($conn);
		}
	}
}
