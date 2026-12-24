<?php
require_once dirname(__FILE__) . '/DataBaseConnectModelClass.php';
require_once dirname(dirname(__FILE__)) . '/View/View.php';

class UserModel
{
	private $conn;
	private $Db;
	function __construct()
	{
		$this->Db = new DatabaseConnectModel();
		$this->conn = $this->Db->startConnect();
	}
	function __destruct()
	{
		$this->Db->closeConnect($this->conn);
	}
	/** 当前消息来源用户的 openid（已转义） */
	private function wxId()
	{
		return mysqli_real_escape_string($this->conn, UserView::$postObj->FromUserName);
	}
	public function addUser()
	{
		$wxId = $this->wxId();
		$sql = "INSERT INTO `user` (wx_id, session) VALUES ('$wxId', '0')";
		mysqli_query($this->conn, $sql) or die(mysqli_error($this->conn));
	}
	/** 写入/更新当前用户的会话状态（用户不存在时自动创建） */
	public function changeSession($sessioncontent)
	{
		$wxId = $this->wxId();
		$session = mysqli_real_escape_string($this->conn, $sessioncontent);
		$sql = "INSERT INTO `user` (wx_id, session) VALUES ('$wxId', '$session')
				ON DUPLICATE KEY UPDATE `session` = VALUES(`session`)";
		mysqli_query($this->conn, $sql) or die(mysqli_error($this->conn));
	}
	/** 读取当前用户的会话状态，无记录时视为正常模式 '0' */
	public function getSession()
	{
		$wxId = $this->wxId();
		$sql = "SELECT `session` FROM `user` WHERE `wx_id` = '$wxId' LIMIT 1";
		$query = mysqli_query($this->conn, $sql);
		$rs = $query ? mysqli_fetch_array($query) : null;
		return $rs ? $rs['session'] : '0';
	}
}
