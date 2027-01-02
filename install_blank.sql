-- ============================================================
-- 宠物诊所/宠物医院官网 空白数据表安装脚本
-- PHP 7.4 + MySQL 5.7  |  仅建表 + 基础配置 + 分类，不含演示业务数据
-- 默认后台账号：admin（安装时自定义，密码使用 bcrypt 加密）
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `guanwang_pet` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `guanwang_pet`;

DROP TABLE IF EXISTS `site_config`;
CREATE TABLE `site_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cfg_key` varchar(64) NOT NULL COMMENT '配置键',
  `cfg_value` text COMMENT '配置值',
  `cfg_group` varchar(32) NOT NULL DEFAULT 'basic' COMMENT '分组',
  `sort` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_key` (`cfg_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='站点配置';

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nickname` varchar(50) NOT NULL DEFAULT '管理员',
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='后台管理员';

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module` varchar(20) NOT NULL DEFAULT 'services' COMMENT '所属模块 services/cases/news',
  `name` varchar(60) NOT NULL DEFAULT '' COMMENT '分类名称',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_module_name` (`module`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='内容分类';

DROP TABLE IF EXISTS `banners`;
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(120) NOT NULL,
  `subtitle` varchar(255) DEFAULT '',
  `image` varchar(255) DEFAULT '',
  `link` varchar(255) DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='首页轮播图';

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(120) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT '医疗服务',
  `summary` varchar(255) DEFAULT '',
  `content` longtext,
  `icon` varchar(50) DEFAULT 'fa-heartbeat',
  `image` varchar(255) DEFAULT '',
  `price` varchar(50) DEFAULT '',
  `duration` varchar(50) DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cat` (`category`),
  KEY `idx_status_sort` (`status`,`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='服务项目';

DROP TABLE IF EXISTS `doctors`;
CREATE TABLE `doctors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `title` varchar(80) DEFAULT '',
  `specialty` varchar(255) DEFAULT '',
  `experience` varchar(50) DEFAULT '',
  `education` varchar(120) DEFAULT '',
  `bio` text,
  `avatar` varchar(255) DEFAULT '',
  `tags` varchar(255) DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`,`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='医生风采';

DROP TABLE IF EXISTS `cases`;
CREATE TABLE `cases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(160) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT '疾病诊疗',
  `pet_type` varchar(50) DEFAULT '',
  `doctor_id` int(11) DEFAULT 0,
  `summary` varchar(255) DEFAULT '',
  `content` longtext,
  `image` varchar(255) DEFAULT '',
  `before_image` varchar(255) DEFAULT '',
  `after_image` varchar(255) DEFAULT '',
  `views` int(11) NOT NULL DEFAULT 0,
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cat` (`category`),
  KEY `idx_status_sort` (`status`,`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='专家案例';

DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT '诊所动态',
  `summary` varchar(300) DEFAULT '',
  `content` longtext,
  `cover` varchar(255) DEFAULT '',
  `views` int(11) NOT NULL DEFAULT 0,
  `published_at` date DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_cat` (`category`),
  KEY `idx_pub` (`published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='信息资讯';

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(50) NOT NULL,
  `pet_name` varchar(50) DEFAULT '',
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `tag` varchar(60) DEFAULT '服务贴心',
  `category` varchar(20) NOT NULL DEFAULT 'general' COMMENT '评价归属 general/cremation',
  `content` text,
  `avatar` varchar(255) DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status_sort` (`status`,`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='客户评价';

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `department` varchar(50) DEFAULT '医疗部',
  `salary` varchar(50) DEFAULT '面议',
  `education` varchar(50) DEFAULT '大专及以上',
  `experience` varchar(50) DEFAULT '1-3年',
  `headcount` int(11) NOT NULL DEFAULT 1,
  `description` text,
  `requirements` text,
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='人才招聘';

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `pet_name` varchar(50) DEFAULT '',
  `pet_type` varchar(50) DEFAULT '',
  `pet_weight` varchar(20) NOT NULL DEFAULT '' COMMENT '爱宠体重（斤）',
  `estimate_price` varchar(30) NOT NULL DEFAULT '' COMMENT '体重推算预估价格（元）',
  `service_name` varchar(100) DEFAULT '',
  `appointment_date` date DEFAULT NULL,
  `appointment_time` varchar(30) DEFAULT '',
  `message` text,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0待确认 1已确认 2已完成 3已取消',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='在线预约';

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `phone` varchar(30) DEFAULT '',
  `email` varchar(100) DEFAULT '',
  `subject` varchar(150) DEFAULT '',
  `content` text,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0未处理 1已处理',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='留言咨询';

DROP TABLE IF EXISTS `applications`;
CREATE TABLE `applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) DEFAULT 0,
  `job_title` varchar(100) DEFAULT '',
  `name` varchar(50) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(100) DEFAULT '',
  `resume_file` varchar(255) DEFAULT '',
  `note` text,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0待筛选 1已联系 2不合适',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='简历投递';

DROP TABLE IF EXISTS `notify_logs`;
CREATE TABLE `notify_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event` varchar(30) NOT NULL DEFAULT '',
  `channel` varchar(20) NOT NULL DEFAULT '',
  `target` varchar(255) NOT NULL DEFAULT '',
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `error` varchar(500) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event` (`event`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='消息提醒发送日志';

SET FOREIGN_KEY_CHECKS = 1;

-- ==================== 关于我们 ====================
DROP TABLE IF EXISTS `about_honors`;
CREATE TABLE `about_honors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL DEFAULT '',
  `title` varchar(100) NOT NULL DEFAULT '',
  `description` varchar(255) NOT NULL DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `about_history`;
CREATE TABLE `about_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year` varchar(20) NOT NULL DEFAULT '',
  `title` varchar(100) NOT NULL DEFAULT '',
  `description` text,
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS `about_facilities`;
CREATE TABLE `about_facilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL DEFAULT '',
  `title` varchar(100) NOT NULL DEFAULT '',
  `description` varchar(255) NOT NULL DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================== 站点配置 ====================
INSERT INTO `site_config` (`cfg_key`,`cfg_value`,`cfg_group`,`sort`) VALUES
('site_theme','blue','theme',0),
('logo','','basic',0),
('site_name','爱宠康宠物诊所','basic',1),
('site_en','AICHONGKANG PET HOSPITAL','basic',2),
('slogan','欢迎来到贵阳爱宠康宠物诊所官方网站，为您免费提供：贵阳宠物诊所排行等相关信息发布和新资讯，敬请关注! ','basic',3),
('hero_title','为保障爱宠的健康而不懈努力','basic',4),
('hero_subtitle','重新定义每个小生命的尊严和价值，以严谨的医学态度与温暖的陪伴，守护每一次摇尾与呼噜。','basic',5),
('about_intro','爱宠康宠物诊所创立于贵州贵阳，是一家以追求卓越医疗、提供优质服务为己任的专业动物医疗机构。诊所配备美国爱德士（IDEXX）全系列动物专用临床检测设备、彩色多普勒超声、数字DR影像系统及现代化层流手术室，为犬猫及异宠提供预防保健、疾病诊疗、外科手术、急诊救治与美容洗护一站式服务。','basic',6),
('phone','131-2360-9713','contact',1),
('emergency_phone','131-2360-9713','contact',2),
('email','service@ackpet.com','contact',3),
('address','贵州省贵阳市白云区云城街道云城尚品社区商业A1-2组团16栋1-49号','contact',4),
('business_hours','门诊 09:00 - 20:00 ｜ 急诊 24 小时全天候','contact',5),
('service_hours','周一至周日：09:00-20:00','contact',5),
('wechat','ackpet','contact',6),
('wechat_qr','','contact',7),
('douyin','ackpet','contact',8),
('douyin_qr','','contact',9),
('xiaohongshu','ackpet','contact',10),
('xiaohongshu_qr','','contact',11),
('weibo','ackpet','contact',12),
('weibo_qr','','contact',13),
('friend_links','中国兽医协会|https://www.cvma.org.cn\n波奇网|https://www.boqii.com\n狗民网|https://www.goumin.com','contact',14),
('icp','黔ICP备2022000000号-1','contact',20),
('police_record','贵公网安备52011302004984号','contact',21),
('police_code','52011302004984','contact',22),
('about_story_title','追求精品医疗，提供优质服务','about',1),
('about_story_image','/assets/images/about-hospital.jpg','about',2),
('about_story_extra','我们坚信，每一次诊疗都关乎一个家庭的牵挂。因此，爱宠康坚持循证医学与透明沟通：检查项目清晰告知、治疗方案共同决策、费用明细公开可查，让宠主安心，让爱宠少一分恐惧。','about',3),
('og_image','','basic',7),
('stat_pets','28000','stat',1),
('stat_doctors','18','stat',2),
('stat_years','6','stat',3),
('stat_satisfaction','99.2','stat',4);

-- ==================== SEO 设置（每页独立 keywords / description） ====================
INSERT INTO `site_config` (`cfg_key`,`cfg_value`,`cfg_group`,`sort`) VALUES
('seo_index_keywords','宠物诊所,动物诊所,宠物诊疗,宠物美容,宠物急诊,宠物疫苗,宠物绝育,爱宠康宠物诊所','seo',1),
('seo_index_description','24小时宠物急诊、内科外科诊疗、疫苗接种、驱虫、绝育手术、美容洗护与寄养，爱宠康宠物诊所为爱宠提供一站式专业医疗服务。','seo',2),
('seo_services_keywords','宠物诊所服务项目,宠物内科,宠物外科,宠物疫苗,宠物驱虫,宠物美容洗护,宠物寄养,宠物急诊,爱宠康宠物诊所','seo',3),
('seo_services_description','预防性宠物护理和兽医服务，涵盖内科、外科、检验、疫苗、美容洗护与寄养。','seo',4),
('seo_cases_keywords','宠物诊疗案例,宠物疾病治疗,宠物骨科手术,宠物绝育手术,宠物手术案例,宠物诊所案例,爱宠康宠物诊所','seo',5),
('seo_cases_description','真实诊疗案例记录，涵盖疾病诊疗、常规手术、化验检测与美容护理。','seo',6),
('seo_doctors_keywords','宠物医生,兽医团队,宠物医师,宠物外科医生,宠物诊所医生,爱宠康宠物诊所','seo',7),
('seo_doctors_description','专业兽医团队，兼具海外进修经历与丰富临床经验，温柔对待每一个小生命。','seo',8),
('seo_news_keywords','宠物诊所动态,养宠科普,宠物健康知识,宠物养护,宠物疾病预防,爱宠康宠物诊所','seo',9),
('seo_news_description','诊所动态与养宠科普，分享科学养护知识。','seo',10),
('seo_reviews_keywords','宠物诊所评价,宠主口碑,宠物诊所客户评价,宠物诊疗评价,爱宠康宠物诊所','seo',11),
('seo_reviews_description','始终坚持患病动物需求至上，用真诚与专业收获每一位宠主的信赖。','seo',12),
('seo_jobs_keywords','宠物诊所招聘,兽医招聘,宠物医生招聘,宠物美容师招聘,宠物诊所工作,爱宠康宠物诊所','seo',13),
('seo_jobs_description','加入爱宠康，与热爱动物的伙伴一起，做有温度的专业医疗。','seo',14),
('seo_contact_keywords','宠物诊所地址,宠物诊所电话,24小时宠物急诊,宠物诊所联系方式,爱宠康宠物诊所','seo',15),
('seo_contact_description','24小时急诊热线、门诊时间、院区地址与在线留言咨询。','seo',16),
('seo_about_keywords','宠物诊所简介,宠物诊所资质,宠物诊所设备,宠物诊所发展历程,爱宠康宠物诊所','seo',17),
('seo_about_description','爱宠康宠物诊所以追求卓越医疗、提供优质服务为己任，配备 IDEXX 临床检测设备、彩色多普勒超声、数字 DR 与层流手术室，提供预防保健、疾病诊疗、外科手术、急诊救治与美容洗护一站式服务。','seo',18),
('seo_time_keywords','犬猫疫苗接种时间,宠物疫苗时间计算器,幼犬疫苗间隔,幼猫疫苗间隔,狂犬疫苗时间,宠物打疫苗时间表,爱宠康宠物诊所','seo',21),
('seo_time_description','犬猫疫苗接种时间自动计算器：输入首针日期，自动推算三针接种周期、狂犬疫苗接种时间与年度加强针参考，方便宠主安排免疫计划。','seo',22);

-- ==================== 消息提醒（邮件 + 短信） ====================
INSERT INTO `site_config` (`cfg_key`,`cfg_value`,`cfg_group`,`sort`) VALUES
('notify_email_enabled','0','notify',1),
('notify_email','','notify',2),
('notify_sms_enabled','0','notify',3),
('notify_sms_phone','','notify',4),
('smtp_host','','notify',5),
('smtp_port','465','notify',6),
('smtp_secure','ssl','notify',7),
('smtp_user','','notify',8),
('smtp_pass','','notify',9),
('smtp_from','','notify',10),
('smtp_from_name','爱宠康宠物诊所官网','notify',11),
('sms_provider','aliyun','notify',12),
('aliyun_access_key_id','','notify',13),
('aliyun_access_key_secret','','notify',14),
('aliyun_sms_sign','','notify',15),
('aliyun_sms_template_code','','notify',16),
('tencent_secret_id','','notify',17),
('tencent_secret_key','','notify',18),
('tencent_sms_sdk_app_id','','notify',19),
('tencent_sms_sign','','notify',20),
('tencent_sms_template_id','','notify',21),
('tencent_sms_region','ap-guangzhou','notify',22);

-- ==================== 管理员 ====================
INSERT INTO `admins` (`username`,`password`,`nickname`,`role`) VALUES
('admin','$2y$10$CQY8bPlyzIQatre5PHMla.oooKLD358KuZkjzAwVDPqZD/2bgK0H.','超级管理员','admin');

-- ==================== 内容分类 ====================
INSERT INTO `categories` (`module`,`name`,`sort`,`status`) VALUES
('services','医疗服务',1,1),
('services','预防保健',2,1),
('services','检验检测',3,1),
('services','美容洗护',4,1),
('cases','疾病诊疗',1,1),
('cases','常规手术',2,1),
('cases','化验检测',3,1),
('cases','宠物美容',4,1),
('news','诊所动态',1,1),
('news','养宠科普',2,1);

-- ==================== 宠物殡葬 ====================
DROP TABLE IF EXISTS `cremation_features`;
CREATE TABLE `cremation_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(30) NOT NULL DEFAULT 'heart',
  `title` varchar(100) NOT NULL DEFAULT '',
  `description` varchar(255) NOT NULL DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='宠物殡葬页服务优势';

DROP TABLE IF EXISTS `cremation_services`;
CREATE TABLE `cremation_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(30) NOT NULL DEFAULT 'heart',
  `title` varchar(100) NOT NULL DEFAULT '',
  `description` varchar(255) NOT NULL DEFAULT '',
  `content` text,
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='宠物殡葬服务项目';

DROP TABLE IF EXISTS `cremation_packages`;
CREATE TABLE `cremation_packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL DEFAULT '',
  `subtitle` varchar(150) NOT NULL DEFAULT '',
  `price` varchar(30) NOT NULL DEFAULT '',
  `badge` varchar(30) NOT NULL DEFAULT '',
  `features` text,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='宠物殡葬服务套餐';

INSERT INTO `site_config` (`cfg_key`,`cfg_value`,`cfg_group`,`sort`) VALUES
('cremation_banner_image','/assets/images/page-cremation.jpg','cremation',1),
('cremation_intro_title','做一个有温度的灵魂摆渡','cremation',2),
('cremation_intro_text','做一个有温度的灵魂摆渡，为失宠主人和萌宝提供宠物殡葬、骨灰寄存、宠物纪念首饰、骨灰钻石定制等全套宠物善后服务。所有萌宝都是至亲家人，以体面送走爱宠为己任，圆满牠的一程，决不辜负您的期许，帮助失宠主人减轻失宠的痛楚。','cremation',3),
('cremation_stat_families','6800','cremation',4),
('cremation_stat_staff','36','cremation',5),
('cremation_stat_hours','24','cremation',6),
('cremation_stat_rate','99.6','cremation',7),
('cremation_cta_title','我们的出现并非偶然','cremation',8),
('cremation_cta_text','因为见证过太多鲜活的小生命存在的意义，所以倍感珍惜它们与人类并存的当下。爱宠康宠物殡葬愿做有温度的灵魂摆渡人，用专业与敬意，陪您走完这段最难的路。','cremation',9),
('cremation_cta_image','/assets/images/about-bg.jpg','cremation',10),
('seo_cremation_keywords','宠物殡葬,宠物火化,宠物安乐,宠物善后,宠物遗体接送,宠物骨灰寄存,宠物纪念品,宠物殡仪服务,爱宠康宠物诊所','seo',19),
('seo_cremation_description','爱宠康宠物诊所提供专业宠物殡葬善后服务，包括24小时上门接运、遗体清洁冷藏、告别仪式、集体/单独火化、骨灰寄存与纪念品定制，用温度与专业送每一位毛孩子体面告别。','seo',20);
