# weixin · 微信公众号「失物招领」消息服务

一个用原生 PHP 编写的微信公众号消息处理器（MVC 结构），用于校园/社区**失物招领**场景：
用户发送指令后，服务端解析微信推送的 XML 消息并回复，同时用数据库记录用户会话状态。

## 指令

| 用户发送 | 效果 |
| --- | --- |
| `失物` | 将下一状态置为「失物」模式 |
| `招领` | 将下一状态置为「招领」模式 |
| `取消` | 退出当前模式，恢复普通模式 |

其他文本 / 图片 / 位置 / 链接 / 事件类型消息会返回对应提示。

## 目录结构

```
weixin/
├─ main.php                          # 入口：实例化 UserView 并处理请求
├─ config.php                        # 配置：微信 Token、数据库连接
├─ schema.sql                        # 数据库建表脚本（user 表）
├─ Controller/
│  ├─ Controller.php                 # 控制器基类入口
│  └─ ResolveCommandControllerClass.php  # 按消息类型/文本指令分发
├─ Model/
│  ├─ DataBaseConnectModelClass.php  # 数据库连接（mysqli）
│  └─ UserModelClass.php             # 用户会话读写（upsert）
└─ View/
   ├─ View.php
   ├─ UserViewClass.php              # 请求解析 + 签名校验
   └─ ResponseViewClass.php          # 组装并输出微信文本回复 XML
```

## 运行要求

- PHP >= 7.4（已在 PHP 8.5 下通过语法检查）
- MySQL / MariaDB（需 `mysqli` 扩展）
- 一个可被微信公网访问的 HTTPS 域名（用于配置「服务器地址」）

## 快速开始

1. 创建数据库表：

   ```bash
   mysql -u root -p lzjt < schema.sql
   ```

2. 配置 `config.php`（或用环境变量覆盖）：`WX_TOKEN`、`DB_HOST`、`DB_USER`、`DB_PASS`、`DB_NAME`。

3. 将本项目部署到 Web 根目录，使 `main.php` 可通过 URL 访问，例如
   `https://example.com/weixin/main.php`。

4. 在微信公众平台「设置与开发 → 基本配置 → 服务器配置」中：
   - URL 填写上面的地址；
   - Token 与 `config.php` 中的 `WX_TOKEN` 保持一致；
   - 消息加解密方式选择「明文模式」。
   保存时微信会发起 GET 校验，`UserViewClass::checkSignature()` 会完成校验并回显 `echostr`。

## 说明

- 会话状态存储在 `user.session` 字段（`0` 正常 / `shiwu` 失物 / `zhaoling` 招领）。
- 本项目是**服务端**程序，依赖微信服务器与数据库，**无法**部署到 GitHub Pages；
  请部署到任意支持 PHP 的空间/服务器，或使用 `php -S 0.0.0.0:8000` 本地调试
  （注意：微信校验需要公网可访问的地址）。
- 生产环境务必修改默认数据库口令与 Token，并避免将敏感配置提交到仓库。

## 更新日志

- 现代化改造：`HTTP_RAW_POST_DATA` → `php://input`；`mysql_*` → `mysqli`；
  新增签名校验、`user` 表 upsert 与建表脚本；数据库配置改为可注入。
