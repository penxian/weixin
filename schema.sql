-- weixin 失物招领平台：用户会话表
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wx_id` VARCHAR(64) NOT NULL COMMENT '微信用户 openid',
  `session` VARCHAR(32) NOT NULL DEFAULT '0' COMMENT '会话状态：0 正常 / shiwu 失物 / zhaoling 招领',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_wx_id` (`wx_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
