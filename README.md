# 宠物诊所/宠物医院官网

> 当前版本：**v1.2.0**（更新记录见文末第 8 节）

## 项目简介 / Overview

**中文**：基于 **PHP 7.4 + MySQL 5.7** 的宠物诊所/宠物医院官方网站，前后台一体，无需 Composer 与第三方框架依赖，上传即可运行。包含官网展示、在线预约、留言咨询、客户评价、简历投递、宠物殡葬、内容管理、消息提醒、SEO 与百度推送、AI 智能客服、AI 文章发布及社交分享等能力。全站配图为统一 3D 卡通风格原创插画（二维码除外）。

**English**: A self-contained official website for pet clinics and animal hospitals built with **PHP 7.4 + MySQL 5.7**, combining a public portal and an admin panel with no Composer or third-party framework dependencies. It includes service showcase, online appointments, inquiries, customer reviews, job applications, pet cremation pages, content management, notifications, SEO with Baidu push, AI-powered customer service and article generation, and social sharing. All site illustrations are original 3D cartoon-style artwork (except QR codes).

---

## 1. 环境要求

| 项目 | 要求 |
| --- | --- |
| PHP | 7.4 及以上（需开启 `pdo_mysql`、`curl`、`mbstring`、`openssl`、`gd` / `fileinfo`） |
| MySQL | 5.7 及以上，字符集 `utf8mb4` |
| Web 服务器 | Nginx（推荐，宝塔面板）/ Apache / IIS |
| 目录权限 | `uploads/`、`uploads/admin/`、`uploads/resume/` 可写；根目录可写（生成 `.install.lock`、`robots.txt`） |

---

## 2. 目录结构

```
guanwang/
├── index.php                 首页
├── about.php                 关于我们（荣誉 / 发展历程 / 环境设施）
├── services.php              诊疗服务列表
├── cremation.php             宠物殡葬
├── cases.php                 专家案例
├── doctors.php               医生风采
├── news.php                  信息资讯
├── reviews.php               客户评价
├── jobs.php                  人才招聘
├── contact.php               联系我们 / 在线预约 / 留言
├── time.php                  营业时间 / 到院指引
├── detail.php                通用详情页（service / case / doctor / news）
├── api.php                   前台业务提交接口（预约、留言、评价、简历）
├── ai_chat.php               智能客服对话接口（无需登录）
├── install.php               单文件安装向导（Web + CLI，v2.0）
├── install.sql               演示数据安装脚本（建表 + 示例业务数据）
├── install_blank.sql         空白数据表安装脚本（仅建表 + 基础配置）
├── nginx.rewrite.conf        Nginx 伪静态规则
├── .htaccess                 Apache 伪静态规则
├── web.config                IIS 伪静态规则
├── robots.txt                搜索引擎抓取规则（Sitemap 地址自动同步）
├── sitemap.xml               站点地图
├── includes/                 公共库
│   ├── config.php            数据库与站点基础配置（安装程序生成）
│   ├── db.php                PDO 数据库封装
│   ├── functions.php         全局函数 / SEO / OG / 链接生成
│   ├── header.php            全站页头（含 canonical / Open Graph / Twitter Card）
│   ├── footer.php            全站页脚（含友情链接条与共用弹窗，友情链接后台可配）
│   ├── page_banner.php       内页横幅
│   ├── floating_widget.php   右侧悬浮智能客服与联系卡片
│   ├── ai.php                DeepSeek 服务端配置与调用
│   ├── baidu.php             百度推送、Sitemap 与 robots 同步
│   ├── notify.php            邮件（SMTP）与短信（阿里云 / 腾讯云）提醒
│   └── cacert.pem            CA 根证书包（解决 PHP cURL SSL 证书链问题）
├── backend/                  管理后台（原 admin 目录）
│   ├── login.php             后台登录
│   ├── index.php             数据概览
│   ├── module.php            各模块管理与系统设置
│   ├── schema.php            模块字段定义
│   ├── ajax.php              保存 / 删除 / 排序 / 上传 / 推送 / AI 测试等接口
│   └── layout.php            后台布局与侧边栏
├── assets/
│   ├── css/style.css         前台样式（含多主题配色与响应式）
│   ├── css/admin.css         后台样式
│   ├── js/main.js            前台交互（分享、轮播、详情工具栏等）
│   ├── js/float-widget.js    悬浮客服交互与本地知识库回退
│   ├── js/admin.js           后台交互
│   ├── images/               站点图片（全站统一 3D 卡通风格插画；二维码 PNG 为真实码未做风格化）
│   └── vendor/               本地静态库（WangEditor 4.7.15、qrcode）
└── uploads/                  上传目录（admin/、resume/、推送日志）
```

---

## 3. 安装部署

### 3.1 Web 向导安装（推荐）

1. 将站点文件上传至网站根目录，确保 PHP 有读写权限。
2. 浏览器访问 `http://你的域名/install.php`。
3. 按四步向导完成：
   - **环境检测**：PHP 版本、扩展与目录权限检查
   - **数据库配置**：填写数据库主机、端口、库名、账号、密码
   - **管理员与安装内容**：设置后台账号密码（bcrypt 加密），选择安装模式
     - `空白数据表`（`install_blank.sql`）：20 张表 + 基础配置 + 栏目分类，不含示例业务数据
     - `演示数据`（`install.sql`）：附带示例服务、医生、案例、资讯、评价等内容
     - 可选：写入站点地址、同步 `robots.txt` 的 Sitemap 地址、启用伪静态提示
   - **完成**：生成 `.install.lock` 防止重复安装，并按提示删除安装包与安装脚本
4. 访问 `http://你的域名/backend/login.php`，用安装时设置的管理员账号登录。

> 已安装站点默认没有 `.install.lock` 时访问 `/install.php` 会进入向导；**切勿勾选「覆盖已有数据表」执行安装**，否则会清空同名表中的现有数据。

### 3.2 命令行安装

```bash
php install.php \
  --db-host=127.0.0.1 --db-port=3306 --db-name=guanwang_pet \
  --db-user=guanwang_pet --db-pass=你的数据库密码 \
  --admin-user=admin --admin-pass=你的后台密码 \
  --mode=blank --site-url=http://example.com --rewrite
```

常用可选参数：

| 参数 | 说明 |
| --- | --- |
| `--mode=blank\|demo` | 空白数据表 / 演示数据，默认 `blank` |
| `--dry-run` | 仅解析 SQL 与检查环境，不写入数据库 |
| `--zip=安装包.zip` | 先解压指定安装包再安装 |
| `--reextract` | 强制重新解压根目录安装包 |
| `--overwrite` | 确认覆盖已存在的同名数据表 |
| `--force` | 忽略 `.install.lock` 重新安装（慎用） |
| `--help` | 查看完整用法 |

### 3.3 安装后清理

安装完成后删除以下文件，避免被公网访问：

- `install.php`
- `install.sql`、`install_blank.sql`
- 根目录的安装包 `.zip`

如需重装，先备份数据库，再删除 `.install.lock` 后重新访问安装向导。

---

## 4. 伪静态配置

安装包提供三套规则，任选与服务器匹配的一套：

- **Nginx**：`nginx.rewrite.conf` → 宝塔面板「网站 → 设置 → 伪静态」粘贴保存，执行 `nginx -t` 并重载
- **Apache**：`.htaccess`（需开启 `mod_rewrite` 与 `AllowOverride All`）
- **IIS**：`web.config`

生成的链接形式：

| 类型 | 示例 |
| --- | --- |
| 栏目页 | `/about.html`、`/services.html`、`/cremation.html` |
| 列表分页 | `/news-2.html`、`/services-3.html` |
| 详情页 | `/news/12.html`、`/service/5.html`、`/case/8.html`、`/doctor/3.html` |

> 未配置伪静态时，站点会自动降级为动态 URL（如 `?page=2`），功能不受影响。

---

## 5. 后台管理

入口：`/backend/login.php`（账号密码在安装时自定义，不再使用固定默认账号）。

| 分组 | 模块 |
| --- | --- |
| 工作台 | 数据概览 |
| 内容管理 | 轮播图、服务项目、专家案例、医生风采、信息资讯、AI 文章发布、人才招聘、关于我们、宠物殡葬、分类管理 |
| 业务管理 | 在线预约、留言咨询、客户评价、简历投递 |
| 系统设置 | 站点设置、消息提醒、SEO 设置、百度推送、AI 智能客服、修改密码 |

### 5.1 站点设置

- 基础信息：站点名称、英文名称、标语、LOGO、电话、急救电话、邮箱、地址、营业时间、ICP 备案与公安备案
- 主题配色：支持 `blue / green / orange / pink / coral / wood / nature / teal / indigo / element` 等主题，由 `html[data-theme]` 控制
- 社交账号与二维码：微信、抖音、小红书、微博（留空使用默认二维码）
- **默认分享缩略图（OG 图片）**：留空时使用 `/assets/images/banner-1.jpg`（1200×762）
- 统计数字、关于我们图文、殡葬页文案等

### 5.2 富文本编辑

以下字段使用本地 WangEditor 4.7.15，前台按安全白名单渲染：

- 服务项目的「详细介绍」
- 专家案例的「案例详情」
- 医生风采的「医师简介」
- 信息资讯的「正文内容」
- 人才招聘的「任职要求」

### 5.3 消息提醒

支持「邮件（SMTP）」与「短信（阿里云 / 腾讯云）」两类渠道，按事件（预约、留言、评价、简历）分别开关，可发送测试消息，发送记录写入 `notify_logs` 表。

### 5.4 SEO 与百度推送

- 各栏目页独立设置 Title / Keywords / Description
- 全站输出 `<link rel="canonical">`、`Open Graph`（`og:type/site_name/locale/title/description/url/image/image:alt/width/height`）、`Twitter Card`；详情页额外输出 `article:published_time` 与文章封面图
- 百度推送页四个标签：**推送配置 / 手动推送 / Sitemap 地图 / 推送记录**
  - 配置项：`baidu_site`、`baidu_token`、`baidu_type`（`normal` / `daily`）、`baidu_auto`、`baidu_sitemap_auto`
  - 保存配置或生成 Sitemap 时自动同步 `robots.txt` 中的 `Sitemap:` 地址
  - 内容保存后可自动推送，推送结果记入 `uploads/baidu_push_logs.json`

### 5.5 AI 智能客服（DeepSeek）

- 配置入口：后台「AI 智能客服」，可设置启用开关、API Key、接口地址（默认 `https://api.deepseek.com`）、模型（默认 `deepseek-chat`）、温度、系统提示词与欢迎语
- **API Key 仅存于服务端 `site_config` 表，绝不下发前端**；后台展示自动脱敏，留空保存表示保留原密钥
- 系统提示词自动注入医院名称、电话、地址、营业时间等真实信息；回复中的站内页面会转为中文标题可点击链接
- 访客无需登录即可咨询；接口未配置或调用失败时自动回退本地知识库答复
- 附带 `includes/cacert.pem` 并在 cURL 中指定 `CURLOPT_CAINFO`，保持 SSL 校验开启的同时兼容证书链不完整的 Windows/PHP 环境
- 频率限制：同一会话 1 秒内不重复请求，10 分钟内最多 40 次

### 5.5b AI 文章发布（DeepSeek）

- 配置入口：后台「内容管理 → AI 文章发布」，依赖「AI 智能客服」中已启用的 DeepSeek 配置
- 填写文章主题、选择风格（养宠科普 / 诊所动态 / 活动推广 / 健康提醒）、目标字数（800 / 1200 / 1500）与补充要求，点击「AI 生成文章」，约 20～60 秒返回标题、摘要与富文本正文
- 正文在 WangEditor 编辑器中可继续修改，支持配图上传；封面默认使用站内通用资讯图，可上传替换
- 「立即发布」直接写入 `news` 表（`status=1`），「保存为隐藏草稿」（`status=0`）可稍后在「信息资讯」中编辑发布
- 服务端对 AI 返回的正文做白名单标签过滤（仅保留 h2/h3/p/ul/ol/li/strong/em/br），再经 `safe_html()` 净化入库

### 5.6 右侧悬浮组件

- 蓝色竖排「智能客服」按钮打开聊天面板（欢迎区、快捷操作、了解医院与服务、相关咨询「换一换」）
- 白色圆形「电话」按钮：**鼠标悬浮**弹出联系卡片（联系电话 / 微信客服中心 / 建议反馈），点击微信项弹出二维码
- 「返回顶部」按钮；移动端自适应

---

## 6. 前台接口

### `api.php`（POST）

仅接受 POST，同一会话 5 秒内限重复提交一次。`action` 支持：

| action | 用途 |
| --- | --- |
| `appointment` | 在线预约 |
| `message` | 留言咨询 |
| `review` | 客户评价 |
| `application` | 简历投递 |

提交后写入对应数据表，并按配置触发管理员邮件/短信提醒。

### `ai_chat.php`（POST）

参数：`message`（1～500 字）、`history`（可选对话历史数组）。返回 `ok`、`reply`、`fallback` 等字段；失败自动回退本地知识库。

---

## 7. 常见问题

| 问题 | 处理方式 |
| --- | --- |
| AI 提示 `SSL certificate problem` | 确认 `includes/cacert.pem` 存在；勿关闭 SSL 校验，可在后台重新保存 AI 配置并点击「测试连接」 |
| AI 返回「已切换为本地知识库」 | 检查后台是否填写有效的 DeepSeek API Key、接口地址与模型；测试连接查看具体错误 |
| 分享缩略图不显示 | 在后台「站点设置 → 基础信息」上传默认分享缩略图，确保图片为绝对可访问的 HTTP(S) 地址，建议 1200×630 以上 |
| `.html` 页面 404 | 在宝塔面板粘贴 `nginx.rewrite.conf` 并重载 Nginx |
| 百度推送提示站点不匹配 | 确认 `baidu_site` 与百度搜索资源平台验证的域名（含协议）一致 |
| 访问 `/install.php` 显示已锁定 | 删除根目录 `.install.lock` 可重装，操作前务必备份数据库 |

---

## 8. 更新记录

### v1.2.0（2027-01-02）

- 新增后台「AI 文章发布」：DeepSeek 一键生成标题/摘要/正文，WangEditor 内编辑后可直接发布到「信息资讯」或存为隐藏草稿；正文白名单过滤净化入库
- 修复 AI 文章发布页正文编辑器不显示的问题（WangEditor 加载时机与初始化选择器）
- 后台「上传图片」按钮样式优化：虚线框改为实色主题按钮，输入框限宽、按钮紧贴排列，全后台统一生效

### v1.1.0（2027-01-01）

- 页脚「分享本页」改为「友情链接」，后台「站点设置 → 联系方式与页脚」可配置（每行 `名称|网址`，留空隐藏）
- 全站图文一致性排查修复：设备与环境 4 张、首页轮播 3 张、专家案例 6 张、资讯封面 5 张、服务配图 1 张、内页横幅 4 张（含首页预约 CTA 与殡葬页同图问题）全部按标题重绘为统一 3D 卡通风格
- 「发展历程」改为横向轮播（参考 cloud.ackpet.com），支持箭头翻页与响应式，修复点击箭头溢出

### v1.0.0（2026-12-25）

- 全站接入社交分享：Open Graph / Twitter Card / canonical，页脚分享与 OG 缩略图后台可配
- 安装程序重写为四步向导（Web + CLI），支持空白/演示双模式与自定义管理员
- 右侧悬浮智能客服（DeepSeek 接入、免登录、本地知识库回退）与返回顶部
- 后台目录 `admin` 迁移为 `backend`；5 个富文本字段接入 WangEditor；新增百度推送（Tab 化）、伪静态（Nginx/Apache/IIS）、robots.txt 与 Sitemap 联动
- 医生与全站图片统一重绘为 3D 卡通风格

---
