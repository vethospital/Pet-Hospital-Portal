-- ============================================================
-- 宠物诊所/宠物医院官网 数据库安装脚本
-- PHP 7.4 + MySQL 5.7  |  数据库账号：安装时自行创建并填写
-- 默认后台账号：admin / admin123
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

-- ==================== 轮播图 ====================
INSERT INTO `banners` (`title`,`subtitle`,`image`,`link`,`sort`,`status`) VALUES
('追求精品医疗 · 提供优质服务','以保障爱宠的健康为宗旨，重新定义每个小生命的尊严和价值','/assets/images/banner-1.jpg','/services.php',1,1),
('24小时急诊守护 · 全天候在线','专业急诊团队与抢救设备，为每一个危急时刻争取宝贵时间','/assets/images/banner-2.jpg','/contact.php',2,1),
('温柔陪伴 · 从体检到康复','进口诊疗设备与人文关怀，让看诊变成一次安心的体验','/assets/images/banner-3.jpg','/doctors.php',3,1);

-- ==================== 服务项目 ====================
INSERT INTO `services` (`title`,`category`,`summary`,`content`,`icon`,`image`,`price`,`duration`,`sort`,`status`) VALUES
('紧急救治与急诊服务','医疗服务','24小时急诊绿色通道，配备氧气舱、监护仪与急救药品，第一时间稳定生命体征。','<p>针对宠物误食异物、急性中毒、交通事故、呼吸困难、产后急症等突发状况，诊所开通 24 小时急诊绿色通道。</p><p>急诊团队由资深主治医师带队，配备多参数心电监护仪、制氧机、输液泵及急救药品箱，先救治后办手续，为爱宠争取每一秒。</p>','fa-ambulance','/assets/images/service-emergency.jpg','按实际病情评估','24小时',1,1),
('内科疾病诊疗','医疗服务','消化、呼吸、心血管、内分泌及泌尿系统疾病的精准诊断与规范治疗。','<p>依托 IDEXX 血液生化、血气分析、尿液检查与彩色多普勒超声，对犬猫常见及疑难内科疾病进行系统排查。</p><p>制定个体化治疗方案，全程跟踪复查与用药指导，帮助爱宠尽快恢复健康。</p>','fa-stethoscope','/assets/images/service-internal.jpg','¥120 起','30-60分钟',2,1),
('外科与骨科手术','医疗服务','现代化层流手术室，开展绝育、软组织、骨科及微创腔镜手术。','<p>配备呼吸麻醉机、心电监护、超声刀及腹腔镜系统，严格执行术前评估、无菌操作与术后镇痛管理。</p><p>常规绝育、疝气修补、肿瘤切除、骨折内固定、腹腔镜探查等手术均由高年资医师主刀。</p>','fa-syringe','/assets/images/service-surgery.jpg','¥380 起','按手术类型',3,1),
('疫苗接种与驱虫','预防保健','科学免疫程序制定，进口疫苗与体内外驱虫，建立专属健康档案。','<p>根据犬猫年龄、体重、生活环境与流行病学特点，定制个体化免疫与驱虫计划。</p><p>接种前进行基础体检与体温测量，接种后留观并出具免疫证，支持线上提醒下一次接种时间。</p>','fa-syringe','/assets/images/service-vaccine.jpg','¥60 起','15分钟',4,1),
('健康体检与影像检测','检验检测','IDEXX 全系列检验、数字 DR、彩超与心电，早发现早干预。','<p>提供幼宠基础体检、成年宠年度体检、老年宠深度筛查三类套餐。</p><p>包含血常规、生化全项、甲状腺功能、腹部超声、胸片及心脏检查，由影像与检验医师联合出具解读报告。</p>','fa-microscope','/assets/images/service-check.jpg','¥199 起','40分钟',5,1),
('宠物美容与洗护','美容洗护','专业美容师一对一服务，洗护、造型、SPA 与指甲耳道护理。','<p>选用宠物专用温和洗护产品，依据毛质与皮肤状况定制洗护方案。</p><p>提供基础洗护、精致造型、泰迪/比熊造型、猫咪洗护、去底毛开结及皮肤药浴等服务，全程低应激操作。</p>','fa-scissors','/assets/images/service-grooming.jpg','¥88 起','60-120分钟',6,1),
('住院疗养与 ICU 监护','医疗服务','独立猫犬分区病房，全天候监护与精细化护理，家属可随时探视。','<p>住院部采用猫犬分楼层的独立空间，配备恒温空调、新风系统与消毒设备。</p><p>重症 ICU 提供 24 小时生命体征监护、氧疗与营养支持，护理记录每日同步给宠主。</p>','fa-bed','/assets/images/service-hospital.jpg','¥120/天 起','按疗程',7,1),
('宠物寄养与日托','美容洗护','家庭式温馨寄养环境，每日喂食、遛弯、互动与照片反馈。','<p>寄养房间每日紫外线消毒，按宠物体型与性格分配独立空间，严格核对疫苗记录。</p><p>每日定时 feeds、清洁与陪玩，并发送实拍照片与视频，让主人出行无忧。</p>','fa-home','/assets/images/service-boarding.jpg','¥68/天 起','按天',8,1);

-- ==================== 医生风采 ====================
INSERT INTO `doctors` (`name`,`title`,`specialty`,`experience`,`education`,`bio`,`avatar`,`tags`,`sort`,`status`) VALUES
('张明远','院长 / 主任医师','犬猫内科、疑难病诊断、急诊抢救','18年临床经验','中国农业大学 动物医学硕士','深耕小动物临床十八年，曾赴美国康奈尔大学动物诊所进修，擅长犬猫内科疑难症、免疫介导性疾病及危重症抢救，主导建立诊所标准化诊疗流程。','/assets/images/doctor-1.jpg','疑难内科,急诊抢救,学科带头人',1,1),
('林婉清','副院长 / 外科主任','软组织外科、骨科、微创腹腔镜','14年临床经验','华南农业大学 兽医学硕士','专注小动物外科与骨科手术十四年，累计完成各类手术五千余例，尤其擅长骨折内固定、肿瘤切除及腹腔镜微创手术，手术风格精细严谨。','/assets/images/doctor-2.jpg','外科手术,骨科,微创腔镜',2,1),
('陈思涵','主治医生 / 影像科负责人','超声诊断、放射影像、心脏病学','10年临床经验','南京农业大学 动物医学学士','负责诊所影像与心脏专科工作，持有小动物超声与心电认证，善于通过超声与影像早期发现肿瘤、心脏及腹腔病变。','/assets/images/doctor-3.jpg','彩超诊断,心脏病,影像',3,1),
('周子昂','主治医生 / 猫科专科','猫科疾病、猫行为学、老年猫健康管理','9年临床经验','西南大学 动物医学硕士','猫友好认证医师，擅长猫传腹、慢性肾病、甲状腺疾病及老年猫慢病管理，注重低应激诊疗环境与宠主沟通。','/assets/images/doctor-4.jpg','猫科专科,慢病管理,低应激',4,1),
('吴嘉怡','主治医生 / 检验与预防保健','临床检验、免疫规划、幼宠保健','8年临床经验','华中农业大学 动物医学学士','主要负责临床实验室检测与预防免疫体系，擅长幼宠健康评估、寄生虫防控与营养处方制定，耐心细致深受宠主信赖。','/assets/images/doctor-5.jpg','临床检验,免疫规划,营养',5,1),
('何俊杰','住院部 / 麻醉与重症医师','麻醉管理、ICU 监护、术后镇痛','11年临床经验','中国农业大学 动物医学学士','专注围手术期麻醉管理与重症监护，建立完善术前评估及多模式镇痛方案，保障每一台手术平稳安全。','/assets/images/doctor-6.jpg','麻醉管理,ICU,术后镇痛',6,1);

-- ==================== 专家案例 ====================
INSERT INTO `cases` (`title`,`category`,`pet_type`,`doctor_id`,`summary`,`content`,`image`,`views`,`sort`,`status`) VALUES
('布偶猫急性猫传腹（FIP）综合救治','疾病诊疗','猫 · 布偶',1,'2岁布偶猫持续高热、腹水，经PCR与生化确诊湿型猫传腹，通过规范抗病毒与对症支持治疗，28天后康复出院。','<p><strong>患宠情况：</strong>布偶猫「奶糖」，2岁，雄性绝育，体重 4.2kg。主诉持续发热 5 天、食欲下降、腹部膨隆。</p><p><strong>检查诊断：</strong>血常规提示白细胞升高、球蛋白显著增高，A/G 比倒置；腹部超声可见少量腹水，腹水 Rivalta 试验阳性，FIP PCR 检测阳性，确诊湿型猫传腹。</p><p><strong>治疗方案：</strong>采用抗病毒治疗配合营养支持、保肝及胸腔腹腔积液管理，住院期间每日监测体温、体重与生化指标。</p><p><strong>转归：</strong>治疗第 7 天体温恢复正常，第 14 天腹水完全吸收，第 28 天各项指标回归正常范围，出院后定期复查随访 6 个月状态良好。</p>','/assets/images/case-1.jpg',1268,1,1),
('金毛犬前十字韧带断裂关节重建术','常规手术','犬 · 金毛',2,'3岁金毛运动后跛行，确诊前十字韧带断裂，实施 TPLO 胫骨平台截骨术，术后 8 周恢复自主行走。','<p><strong>患宠情况：</strong>金毛「豆包」，3岁，右后肢突然跛行、不愿负重。</p><p><strong>检查诊断：</strong>骨科触诊抽屉试验阳性，DR 影像排除骨折，确诊右膝前十字韧带断裂伴半月板损伤。</p><p><strong>治疗方案：</strong>完善术前血常规、生化与凝血检查后行 TPLO 截骨内固定术，配合术后镇痛、冷疗与康复训练。</p><p><strong>转归：</strong>术后第 3 天开始轻度负重，第 8 周复查骨愈合良好，恢复正常奔跑。</p>','/assets/images/case-2.jpg',986,2,1),
('柯基犬急性胰腺炎伴酮症酸中毒抢救','疾病诊疗','犬 · 柯基',1,'误食高脂食物后剧烈呕吐，确诊急性胰腺炎并发 DKA，经 ICU 监护与液体疗法成功脱险。','<p><strong>患宠情况：</strong>柯基「短腿」，4岁，误食五花肉后持续呕吐、精神沉郁 12 小时。</p><p><strong>检查诊断：</strong>犬特异性脂肪酶显著升高，血气分析提示代谢性酸中毒伴酮体阳性，血糖升高，确诊急性胰腺炎并发糖尿病酮症酸中毒。</p><p><strong>治疗方案：</strong>禁食、静脉补液纠正酸碱电解质紊乱、胰岛素控制血糖、镇痛与止吐，ICU 24 小时监护。</p><p><strong>转归：</strong>48 小时后酮体转阴，第 5 天开始少量低脂流食，10 天后出院。</p>','/assets/images/case-3.jpg',842,3,1),
('猫咪腹腔镜微创绝育手术','常规手术','猫 · 英短',2,'采用两孔腹腔镜技术为英短母猫实施绝育，创口仅 3mm，术后当天即可进食活动。','<p><strong>方案优势：</strong>相较传统开腹，腹腔镜视野放大、创口小、出血少、术后疼痛轻、恢复快。</p><p><strong>手术过程：</strong>呼吸麻醉下建立气腹，置入 3mm 穿刺套管，完整摘除双侧卵巢与子宫角，缝合两处微小切口，全程约 25 分钟。</p><p><strong>术后恢复：</strong>苏醒后 2 小时进食，当晚正常活动，无需穿戴手术服，并发症发生率显著降低。</p>','/assets/images/case-4.jpg',756,4,1),
('老年犬心脏瓣膜病精准超声评估','化验检测','犬 · 贵宾',3,'12岁贵宾犬咳嗽气喘，经心脏彩超与 NT-proBNP 检测确诊二尖瓣退行性病变，规范用药后生活质量显著改善。','<p><strong>检查手段：</strong>彩色多普勒超声心动图测量左心房/主动脉比、反流束面积，配合 NT-proBNP 与胸片评估心功能分级。</p><p><strong>管理方案：</strong>利尿减轻肺水肿、强心改善收缩功能，限制钠盐摄入并制定复查计划，每 3 个月复诊调整剂量。</p><p><strong>随访结果：</strong>用药 1 个月后咳嗽明显减轻，运动耐量提升，已稳定随访 14 个月。</p>','/assets/images/case-5.jpg',694,5,1),
('比熊犬重度皮肤过敏药浴与脱敏管理','宠物美容','犬 · 比熊',5,'反复抓挠、皮肤红肿脱毛，经过敏原筛查与药浴护理配合低敏饮食，两个月后毛发生长恢复。','<p><strong>诊断：</strong>皮肤刮片排除疥螨，真菌培养阴性，结合病史判定为食物与环境源性过敏性皮炎。</p><p><strong>干预：</strong>每周一次医用舒缓药浴，配合必需脂肪酸补充、低敏处方粮与环境卫生管理。</p><p><strong>效果：</strong>第 2 周瘙痒明显缓解，第 8 周皮肤屏障修复，毛发恢复蓬松洁白。</p>','/assets/images/case-6.jpg',618,6,1);

-- ==================== 信息资讯 ====================
INSERT INTO `news` (`title`,`category`,`summary`,`content`,`cover`,`views`,`published_at`,`sort`,`status`) VALUES
('春季犬猫传染病高发期，这份防护指南请收好','养宠科普','气温回升，细小、犬瘟与猫瘟进入高发季，科学免疫与环境消毒是守护爱宠的关键。','<p>每年 3—5 月是犬细小病毒、犬瘟热及猫泛白细胞减少症（猫瘟）的高发时段，幼宠与未完成免疫程序的宠物风险最高。</p><p><strong>一、按时完成免疫</strong>：幼犬建议 6—8 周首针联苗，间隔 3—4 周加强，完成三针后加测抗体；幼猫同理，狂犬疫苗按当地规定接种。</p><p><strong>二、减少高暴露场景</strong>：免疫未完成时避免带宠去宠物聚集场所、避免接触来历不明动物。</p><p><strong>三、环境消毒</strong>：使用对细小、猫瘟有效的含氯或过硫酸氢钾类消毒剂，勤换洗食盆与垫料。</p><p><strong>四、及时就医</strong>：出现呕吐、腹泻、发热、精神沉郁等症状请尽早就医，越早干预治愈率越高。</p>','/assets/images/news-1.jpg',1286,'2026-12-18',1,1),
('爱宠康宠物诊所引进美国 IDEXX 全自动生化分析仪','诊所动态','进一步升级检验能力，血常规、生化、血气与内分泌检测最快 10 分钟出结果。','<p>为提升临床诊断的精准度与效率，诊所近期完成检验中心设备升级，新引入 IDEXX Catalyst One 全自动生化分析仪与 ProCyte Dx 血细胞分析仪。</p><p>新设备仅需微量样本即可完成肝肾功能、电解质、胰酶、甲状腺功能等 30 余项指标检测，大幅缩短宠主等候时间，尤其有利于急诊与老年宠慢病监测。</p><p>检验科医师将结合临床症状提供报告解读，让每一项数据都真正服务于治疗决策。</p>','/assets/images/news-2.jpg',964,'2026-12-12',2,1),
('猫咪应激反应知多少：如何让看诊变成轻松体验','养宠科普','猫友好诊疗环境、费洛蒙与低应激操作，帮助猫咪从容面对诊所。','<p>猫咪对陌生环境、气味与噪声高度敏感，强烈应激可能导致拒食、免疫下降甚至诱发特发性膀胱炎。</p><p>我院猫科门诊独立分区，采用 feline friendly 低应激理念：预约错峰、独立候诊、防滑垫与遮蔽式诊台、信息素扩散，并由猫科认证医师以温和方式完成检查。</p><p>建议宠主出行前使用航空箱并覆盖遮光布，途中保持平稳，到院后给予猫咪充分适应时间。</p>','/assets/images/news-3.jpg',837,'2026-12-05',3,1),
('寒冬里的温暖守护：宠物冬季常见疾病预防','养宠科普','呼吸道感染、关节僵硬与皮肤干燥高发，做好保暖与湿度管理。','<p>冬季室内外温差大，短鼻猫犬与老年宠物更易出现呼吸道症状；同时空气干燥易引发皮屑、静电与皮肤瘙痒。</p><p>建议保持室内温度 18—24℃、湿度 45%—60%，外出穿戴合身衣物但避免长时间闷捂，定时开窗通风，饮水保持常温。</p><p>如出现持续咳嗽、流涕、跛行或食欲下降，请及时到院检查。</p>','/assets/images/news-4.jpg',712,'2026-11-28',4,1),
('我院成功举办第八届「科学养宠公益课堂」','诊所动态','面向社区宠主免费开放，现场演示幼宠体检、急救处置与口腔护理。','<p>11 月 22 日，爱宠康宠物诊所第八届公益课堂在南明院区开讲，近 60 位宠主携爱宠参与。</p><p>院长张明远围绕「家庭常见急症的黄金 10 分钟」进行实操演示，住院部团队讲解心肺复苏与异物梗阻处置要点，美容团队分享日常口腔与耳道护理技巧。</p><p>未来诊所将持续开展公益科普，与宠主共同构建更科学、更温情的养宠环境。</p>','/assets/images/news-5.jpg',658,'2026-11-22',5,1),
('老年宠健康管理：每年两次体检有多重要','养宠科普','7 岁以上的犬猫进入老年期，早期筛查可显著提升慢性病预后。','<p>犬猫 7 岁以后，慢性肾病、甲状腺功能异常、肿瘤与心脏病的发病率逐年上升，而早期往往没有明显外在症状。</p><p>建议老年宠每 6 个月进行一次包含血常规、生化、尿检、血压与腹部超声的体检，建立纵向健康档案以便对比趋势。</p><p>早发现、早干预，往往能让爱宠多陪伴我们数年高质量的时光。</p>','/assets/images/news-6.jpg',592,'2026-11-15',6,1);

-- ==================== 关于我们 ====================
INSERT INTO `about_honors` (`image`,`title`,`description`,`sort`,`status`) VALUES
('/assets/images/honor-1.svg','动物诊疗许可证','农业农村主管部门核发，规范开展动物疾病诊疗',1,1),
('/assets/images/honor-2.svg','猫友好认证门诊','低应激诊疗流程与独立猫科诊区通过专业认证',2,1),
('/assets/images/honor-3.svg','IDEXX 合作示范实验室','爱德士全系列检测设备与标准化实验室质控',3,1),
('/assets/images/honor-4.svg','年度受用户喜爱医疗品牌','2022—2025 年度宠物行业用户喜爱的医疗机构品牌',4,1),
('/assets/images/honor-5.svg','狂犬病免疫定点单位','规范开展犬猫狂犬病免疫接种、登记与提醒',5,1);

INSERT INTO `about_history` (`year`,`title`,`description`,`sort`,`status`) VALUES
('2022','创立启程','爱宠康宠物诊所在贵阳正式成立，开设犬猫内科与基础外科门诊。',1,1),
('2023','升级为动物诊所','扩建住院部与层流手术室，引进呼吸麻醉与心电监护系统，开启 24 小时急诊。',2,1),
('2024','检验与影像中心落成','引入 IDEXX 生化、血气与彩色多普勒超声，建立标准化实验室质控体系。',3,1),
('2025','猫科与微创专科发展','设立独立猫科门诊与腹腔镜微创手术中心，开展公益养宠课堂。',4,1),
('2026','持续精进','累计服务爱宠超 28000 只，以数字化档案与专科化建设开启新阶段。',5,1);

INSERT INTO `about_facilities` (`image`,`title`,`description`,`sort`,`status`) VALUES
('/assets/images/facility-1.jpg','IDEXX 检验中心','血常规、生化、血气、内分泌快速精准检测',1,1),
('/assets/images/facility-2.jpg','数字影像与彩超','数字 DR、彩色多普勒超声与心脏专科检查',2,1),
('/assets/images/facility-3.jpg','层流净化手术室','呼吸麻醉、多参数监护、超声刀与腹腔镜系统',3,1),
('/assets/images/facility-4.jpg','猫犬分区住院部','恒温新风、独立病房与 24 小时 ICU 监护',4,1);

-- ==================== 客户评价 ====================
INSERT INTO `reviews` (`customer_name`,`pet_name`,`rating`,`tag`,`category`,`content`,`sort`,`status`) VALUES
('林女士','布偶猫·奶糖',5,'专业负责','general','奶糖猫传腹治疗的那段时间，张院长和护士团队每天都会主动反馈指标变化，用药方案解释得特别清楚。现在完全康复了，真心感谢！！',1,1),
('李先生','金毛·豆包',5,'医术精湛','general','豆包做 TPLO 手术，林主任术前把风险、费用、恢复周期都讲得明明白白，术后恢复比预想还顺利。环境干净没有异味，值得信赖。',2,1),
('王女士','英短·团子',5,'服务贴心','general','带猫咪看诊最怕应激，这里猫科独立诊室特别安静，周医生动作很轻，团子全程都没哈气，第一次觉得带猫看病不折腾。',3,1),
('陈先生','柯基·短腿',5,'急诊及时','general','半夜两点狗狗误食异物，急诊通道一点没耽误，抢救及时，护理也细致。危急时刻有这样的诊所托底，心里踏实很多。',4,1),
('赵女士','比熊·棉花',5,'价格透明','general','洗护和体检价格都提前告知，没有任何隐性消费，美容师很有耐心，棉花做完造型干净又精神，已经办了会员。',5,1),
('周先生','贵宾·可乐',5,'回访暖心','general','可乐 12 岁了，心脏方面一直在这里随访，每次复查医生都会把指标趋势讲透，还会提醒饮食和运动细节，像朋友一样靠谱。',6,1),
('张女士','金毛·大福',5,'体面告别','cremation','从上门接送到告别仪式，工作人员全程轻抬轻放，还为大福整理了毛发、留下爪印纪念。单独火化全程可看，骨灰盒也很用心，谢谢你们让大福体面离开。',1,1),
('刘先生','布偶猫·团团',5,'温暖陪伴','cremation','半夜联系也立刻安排了专车接取，专员一直轻声安慰我们，告别空间安静私密，还为团团做了超度仪式，心里踏实了很多。',2,1),
('陈女士','兔子·雪球',5,'细节用心','cremation','异宠也能被认真对待，从清洁、告别到骨灰送回，每一步都提前沟通清楚，价格透明没有额外收费，真的很感谢。',3,1);

-- ==================== 人才招聘 ====================
INSERT INTO `jobs` (`title`,`department`,`salary`,`education`,`experience`,`headcount`,`description`,`requirements`,`sort`,`status`) VALUES
('小动物内科主治医师','医疗部','8000-15000元/月','本科及以上','3年以上','2','负责犬猫内科门诊接诊、疑难病例研判及住院病例管理，参与急诊轮值与学术交流。','1. 动物医学相关专业，持有执业兽医资格证；\n2. 具备扎实的犬猫内科临床功底，能独立处理常见及疑难病例；\n3. 沟通耐心，有团队协作精神与持续学习意愿。',1,1),
('小动物外科医师','医疗部','9000-16000元/月','本科及以上','3年以上','1','主刀软组织、骨科及腹腔镜微创手术，负责围手术期评估与术后管理。','1. 执业兽医师，具有独立主刀软组织及骨科手术经验；\n2. 熟悉呼吸麻醉与术后镇痛规范；\n3. 责任心强，注重无菌与医疗安全。',2,1),
('影像与检验科医师','医技部','6000-10000元/月','大专及以上','1年以上','2','负责腹部超声、心脏彩超、DR 拍片及临床检验报告解读。','1. 兽医影像或检验相关专业，具备小动物超声操作能力；\n2. 熟悉 IDEXX 检验设备者优先；\n3. 报告严谨，善于与临床医生沟通。',3,1),
('宠物美容师 / 美容助理','美容部','4500-9000元/月','不限','1年以上','3','负责犬猫洗护、造型、药浴及皮肤护理，维护美容区环境与器具消毒。','1. 持有宠物美容师资格证或具备同等实操水平；\n2. 喜爱动物、有耐心，能温和应对敏感宠物；\n3. 具备良好的服务意识与审美能力。',4,1),
('兽医助理 / 护士','护理部','3500-6000元/月','大专及以上','经验不限','4','协助医师完成保定、采血、输液、住院护理及诊区消毒，接待宠主并做好随访。','1. 动物医学、护理相关专业应届毕业生优先，提供带教培训；\n2. 有爱心、细心，能适应轮班与急诊排班；\n3. 良好的沟通表达能力。',5,1);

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

INSERT INTO `cremation_features` (`icon`,`title`,`description`,`sort`,`status`) VALUES
('shield','正规机构 安全可靠','资质证照齐全，配备专业环保火化设备与独立告别空间，全流程符合行业规范。',1,1),
('clock','24小时上门接送','7×24 小时专线响应，专车一对一上门接取，第一时间妥善护送爱宠。',2,1),
('heart','全程贴心陪伴','从遗体清洁、告别仪式到骨灰收装，提供骨灰罐、纪念品、骨灰寄存等多项配套服务。',3,1),
('eye','价格透明 无隐形消费','服务项目与费用提前告知，一次性收费，火化过程可全程观看，用心服务用行动证明。',4,1);

INSERT INTO `cremation_services` (`icon`,`title`,`description`,`content`,`sort`,`status`) VALUES
('truck','遗体运送','主人可亲自送别，也可预约专车上门接取；全程平稳护送，尊重每一次托付。','我们配备专用遗体接运车辆，接运前对车辆进行清洁消毒，使用一次性防护垫与专用安置舱。市区范围内可预约专车一对一上门接取，也可由主人亲自送爱宠到店。接运过程轻抬轻放、避免颠簸，让爱宠体面走完最后一程。',1,1),
('snow','遗体冷藏','若无法及时火化，可将遗体安置于专业冷藏设备中，保持安详体态，等待家人告别。','服务中心设有独立遗体冷藏柜，单格存放、恒温控制，避免与其他爱宠混放。可根据家属安排临时寄存，等待远方家人前来送别；冷藏期间定期检查温度并做好记录。',2,1),
('sparkle','遗体清理','包括遗体擦拭、毛发梳理、耳道与足垫清洁、遗容整理等，让爱宠干净安详地离开。','由专业礼仪师为爱宠进行全身清洁：温和擦拭身体与面部、梳理打结毛发、清理耳道与眼周分泌物，必要时进行简单造型与除味处理，尽量保留爱宠生前安详可爱的模样。',3,1),
('heart','告别仪式','独立告别空间，可上香、献花、拍照留念，与爱宠安静独处，说出没来得及说的再见。','告别室提供私密安静的环境，鼓励家人共同参与。可摆放爱宠生前喜爱的玩具、零食与照片，进行上香、献花、祈福、合影或朗读告别信等环节，让每一次告别都充满仪式感与爱。',4,1),
('flame','遗体火化','可选择单独火化或集体火化，单独火化可全程陪同观看，一宠一炉，骨灰独立收集。','采用环保火化炉，单独火化坚持一宠一炉，火化前由家属确认爱宠身份并全程可观看；集体火化则将骨灰统一安宁安置。火化完成后按家属意愿进行骨灰整理，可选择保留完整骨块或打粉装罐。',5,1),
('urn','骨灰处理','按主人意愿完成骨灰收集与装罐，可选择骨灰寄存、带回家中、生态安葬或定制纪念品。','提供陶瓷、实木、金属等多种款式骨灰罐，也可将少量骨灰制成骨灰钻石、纪念项链、爪印纪念牌等随身纪念品。骨灰可免费寄存于纪念堂，或由我们陪同进行树葬、花葬等生态安置。',6,1);

INSERT INTO `cremation_packages` (`title`,`subtitle`,`price`,`badge`,`features`,`featured`,`sort`,`status`) VALUES
('异宠套餐','≤10 斤 588 元起 · 按体重分档计价','588','体面告别','上门接宠物宝贝\n宝贝遗体静置\n宝贝遗容遗体清洁整理\n专属佛家助念仪式\n私密告别空间\n无公害化处理（一炉一宠）\n纪念骨灰盒\n骨灰七日祈福寄存\n宝贝骨灰送回\n纪念视频',0,1,1),
('猫咪套餐','≤10 斤 588 元起 · 按体重分档计价','588','温暖善终','上门接宠物宝贝\n宝贝遗体静置\n宝贝遗容遗体清洁整理\n专属佛家助念仪式\n私密告别空间\n无公害化处理（一炉一宠）\n纪念骨灰盒\n骨灰七日祈福寄存\n宝贝骨灰送回\n纪念视频',0,2,1),
('狗狗套餐','≤10 斤 588 元起 · 按体重分档计价','588','安心托付','上门接宠物宝贝\n宝贝遗体静置\n宝贝遗容遗体清洁整理\n专属佛家助念仪式\n私密告别空间\n无公害化处理（一炉一宠）\n纪念骨灰盒\n骨灰七日祈福寄存\n宝贝骨灰送回\n纪念视频',0,3,1);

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
