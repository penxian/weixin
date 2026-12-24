<?php
require_once 'ResponseViewClass.php';
require_once dirname(dirname(__FILE__)) . '/Controller/Controller.php';
require_once dirname(dirname(__FILE__)) . '/config.php';

class UserView
{
	public static $postObj;

	public function main()
	{
		// 微信服务器配置校验（首次填写服务器地址时会发起 GET 校验）
		if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['echostr'])) {
			echo $this->checkSignature() ? $_GET['echostr'] : '';
			return;
		}

		$postData = file_get_contents('php://input');
		if (!empty($postData)) {
			self::$postObj = simplexml_load_string($postData, 'SimpleXMLElement', LIBXML_NOCDATA);
			if (self::$postObj === false) {
				return;
			}
			$resolve = new ResolveCommandController();
			$resolve->sortMessageType();
		} else {
			new ResponseView('指令为空！');
		}
	}

	/** 校验微信签名 */
	private function checkSignature()
	{
		$signature = isset($_GET['signature']) ? $_GET['signature'] : '';
		$timestamp = isset($_GET['timestamp']) ? $_GET['timestamp'] : '';
		$nonce = isset($_GET['nonce']) ? $_GET['nonce'] : '';
		$tmpArr = array(WX_TOKEN, $timestamp, $nonce);
		sort($tmpArr, SORT_STRING);
		return sha1(implode($tmpArr)) === $signature;
	}
}
