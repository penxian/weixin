<?php
/**
 * 全局配置
 *
 * 推荐通过环境变量注入（生产环境），未设置时使用下面的默认值。
 */

// 微信公众平台「服务器配置」里填写的 Token，需与之保持一致
define('WX_TOKEN', getenv('WX_TOKEN') ?: 'penxian');

// 数据库连接配置
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'lzjt');
