<?php
/**
 * 后台内容模块字段定义（列表与表单由本配置驱动）
 */

/** 读取某模块下的分类下拉选项（来自 categories 表，空时回退默认） */
function category_options($module, $fallback = array()) {
    $opts = array();
    try {
        $rows = fetch_all('SELECT name, status FROM categories WHERE module=? ORDER BY sort ASC, id ASC', array($module));
        foreach ($rows as $r) {
            $opts[$r['name']] = $r['name'] . ((int)$r['status'] ? '' : '（已停用）');
        }
    } catch (Exception $e) {}
    return $opts ? $opts : $fallback;
}

function admin_modules() {
    return array(
        'categories' => array(
            'title' => '分类管理', 'table' => 'categories', 'can_add' => true,
            'add_text' => '新增分类', 'search' => array('name'),
            'tabs' => array('services' => '服务项目', 'cases' => '专家案例', 'news' => '信息资讯'),
            'desc' => '统一管理服务项目、专家案例、信息资讯的分类，前台筛选标签与后台内容表单实时同步',
            'columns' => array(
                array('key' => 'name', 'label' => '分类名称'),
                array('key' => 'use_count', 'label' => '内容数量'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'module', 'label' => '所属模块', 'type' => 'select', 'options' => array('services' => '服务项目', 'cases' => '专家案例', 'news' => '信息资讯')),
                array('name' => 'name', 'label' => '分类名称', 'type' => 'text', 'required' => true, 'tip' => '改名后，该分类下已有内容的分类名称会自动同步更新'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'banners' => array(
            'title' => '轮播图管理', 'table' => 'banners', 'can_add' => true,
            'search' => array('title', 'subtitle'), 'desc' => '首页顶部大图，建议尺寸 1920×720',
            'columns' => array(
                array('key' => 'image', 'label' => '图片', 'type' => 'thumb'),
                array('key' => 'title', 'label' => '主标题'),
                array('key' => 'subtitle', 'label' => '副标题', 'type' => 'cut'),
                array('key' => 'link', 'label' => '跳转链接'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'title', 'label' => '主标题', 'type' => 'text', 'required' => true),
                array('name' => 'subtitle', 'label' => '副标题', 'type' => 'textarea'),
                array('name' => 'image', 'label' => '轮播图片', 'type' => 'image'),
                array('name' => 'link', 'label' => '跳转链接', 'type' => 'text', 'tip' => '如 /services.html，留空则跳转服务页'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'services' => array(
            'title' => '服务项目', 'table' => 'services', 'can_add' => true,
            'search' => array('title', 'summary'), 'category' => true, 'desc' => '管理官网展示的全部宠物医疗与养护服务',
            'columns' => array(
                array('key' => 'image', 'label' => '封面', 'type' => 'thumb'),
                array('key' => 'title', 'label' => '服务名称'),
                array('key' => 'category', 'label' => '分类', 'type' => 'badge'),
                array('key' => 'price', 'label' => '参考价格'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'title', 'label' => '服务名称', 'type' => 'text', 'required' => true),
                array('name' => 'category', 'label' => '服务分类', 'type' => 'select', 'required' => true, 'options' => category_options('services', array('医疗服务' => '医疗服务', '预防保健' => '预防保健', '检验检测' => '检验检测', '美容洗护' => '美容洗护'))),
                array('name' => 'summary', 'label' => '简短介绍', 'type' => 'textarea'),
                array('name' => 'content', 'label' => '详细介绍', 'type' => 'editor'),
                array('name' => 'image', 'label' => '服务图片', 'type' => 'image'),
                array('name' => 'price', 'label' => '参考价格', 'type' => 'text', 'tip' => '如 ¥120 起'),
                array('name' => 'duration', 'label' => '预计耗时', 'type' => 'text', 'tip' => '如 30-60分钟'),
                array('name' => 'icon', 'label' => '图标样式', 'type' => 'text'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'cases' => array(
            'title' => '专家案例', 'table' => 'cases', 'can_add' => true,
            'search' => array('title', 'summary'), 'category' => true, 'desc' => '真实诊疗案例，支持填写患宠类型与主诊医生',
            'columns' => array(
                array('key' => 'image', 'label' => '封面', 'type' => 'thumb'),
                array('key' => 'title', 'label' => '案例标题'),
                array('key' => 'category', 'label' => '分类', 'type' => 'badge'),
                array('key' => 'pet_type', 'label' => '患宠'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'title', 'label' => '案例标题', 'type' => 'text', 'required' => true),
                array('name' => 'category', 'label' => '案例分类', 'type' => 'select', 'required' => true, 'options' => category_options('cases', array('疾病诊疗' => '疾病诊疗', '常规手术' => '常规手术', '化验检测' => '化验检测', '宠物美容' => '宠物美容'))),
                array('name' => 'pet_type', 'label' => '患宠类型', 'type' => 'text', 'tip' => '如：猫 · 布偶'),
                array('name' => 'doctor_id', 'label' => '主诊医生', 'type' => 'doctors'),
                array('name' => 'summary', 'label' => '案例摘要', 'type' => 'textarea'),
                array('name' => 'content', 'label' => '诊疗详情', 'type' => 'editor'),
                array('name' => 'image', 'label' => '案例封面', 'type' => 'image'),
                array('name' => 'before_image', 'label' => '治疗前图片', 'type' => 'image'),
                array('name' => 'after_image', 'label' => '治疗后图片', 'type' => 'image'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'doctors' => array(
            'title' => '医生风采', 'table' => 'doctors', 'can_add' => true,
            'search' => array('name', 'specialty'), 'desc' => '管理医师团队资料与专长介绍',
            'columns' => array(
                array('key' => 'avatar', 'label' => '头像', 'type' => 'thumb'),
                array('key' => 'name', 'label' => '姓名'),
                array('key' => 'title', 'label' => '职称'),
                array('key' => 'specialty', 'label' => '擅长领域', 'type' => 'cut'),
                array('key' => 'experience', 'label' => '从业年限'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'name', 'label' => '医生姓名', 'type' => 'text', 'required' => true),
                array('name' => 'title', 'label' => '职称职务', 'type' => 'select', 'options' => array(
                    '院长 / 主任医师' => '院长 / 主任医师',
                    '副院长 / 外科主任' => '副院长 / 外科主任',
                    '主治医生 / 影像科负责人' => '主治医生 / 影像科负责人',
                    '主治医生 / 猫科专科' => '主治医生 / 猫科专科',
                    '主治医生 / 检验与预防保健' => '主治医生 / 检验与预防保健',
                    '住院部 / 麻醉与重症医师' => '住院部 / 麻醉与重症医师',
                )),
                array('name' => 'specialty', 'label' => '擅长领域', 'type' => 'text'),
                array('name' => 'experience', 'label' => '临床经验', 'type' => 'text', 'tip' => '如：10年临床经验'),
                array('name' => 'education', 'label' => '毕业院校 / 学历', 'type' => 'text'),
                array('name' => 'bio', 'label' => '医师简介', 'type' => 'editor'),
                array('name' => 'avatar', 'label' => '医生照片', 'type' => 'image'),
                array('name' => 'tags', 'label' => '专长标签', 'type' => 'text', 'tip' => '英文逗号分隔，如：外科,骨科,微创'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'news' => array(
            'title' => '信息资讯', 'table' => 'news', 'can_add' => true,
            'search' => array('title', 'summary'), 'category' => true, 'desc' => '发布诊所动态与养宠科普文章',
            'columns' => array(
                array('key' => 'cover', 'label' => '封面', 'type' => 'thumb'),
                array('key' => 'title', 'label' => '资讯标题'),
                array('key' => 'category', 'label' => '分类', 'type' => 'badge'),
                array('key' => 'published_at', 'label' => '发布日期'),
                array('key' => 'views', 'label' => '阅读量'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'title', 'label' => '资讯标题', 'type' => 'text', 'required' => true),
                array('name' => 'category', 'label' => '资讯分类', 'type' => 'select', 'required' => true, 'options' => category_options('news', array('诊所动态' => '诊所动态', '养宠科普' => '养宠科普'))),
                array('name' => 'summary', 'label' => '摘要', 'type' => 'textarea'),
                array('name' => 'content', 'label' => '正文内容', 'type' => 'editor'),
                array('name' => 'cover', 'label' => '封面图片', 'type' => 'image'),
                array('name' => 'published_at', 'label' => '发布日期', 'type' => 'date', 'default_today' => true),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'reviews' => array(
            'title' => '客户评价', 'table' => 'reviews', 'can_add' => true,
            'search' => array('customer_name', 'content'), 'desc' => '审核前台提交的评价，或手动录入精选好评；综合好评与殡葬评价分开管理',
            'tabs' => array('general' => '综合好评（客户评价页）', 'cremation' => '殡葬评价（宠物殡葬页）'),
            'columns' => array(
                array('key' => 'customer_name', 'label' => '客户'),
                array('key' => 'pet_name', 'label' => '爱宠'),
                array('key' => 'rating', 'label' => '评分', 'type' => 'stars'),
                array('key' => 'content', 'label' => '评价内容', 'type' => 'cut'),
                array('key' => 'created_at', 'label' => '提交时间'),
                array('key' => 'status', 'label' => '审核状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'customer_name', 'label' => '客户称呼', 'type' => 'text', 'required' => true),
                array('name' => 'pet_name', 'label' => '爱宠昵称', 'type' => 'text'),
                array('name' => 'rating', 'label' => '评分', 'type' => 'select', 'options' => array(5 => '5星', 4 => '4星', 3 => '3星', 2 => '2星', 1 => '1星')),
                array('name' => 'tag', 'label' => '印象标签', 'type' => 'text'),
                array('name' => 'category', 'label' => '评价归属', 'type' => 'select', 'options' => array('general' => '综合好评（首页/客户评价页）', 'cremation' => '殡葬评价（宠物殡葬页）'), 'tip' => '按当前所在标签页自动归属'),
                array('name' => 'content', 'label' => '评价内容', 'type' => 'textarea', 'required' => true),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '审核通过', 'type' => 'status'),
            ),
        ),
        'jobs' => array(
            'title' => '人才招聘', 'table' => 'jobs', 'can_add' => true,
            'search' => array('title', 'department'), 'desc' => '发布与管理招聘岗位',
            'columns' => array(
                array('key' => 'title', 'label' => '岗位名称'),
                array('key' => 'department', 'label' => '所属部门', 'type' => 'badge'),
                array('key' => 'salary', 'label' => '薪资'),
                array('key' => 'education', 'label' => '学历'),
                array('key' => 'headcount', 'label' => '招聘人数'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'title', 'label' => '岗位名称', 'type' => 'text', 'required' => true),
                array('name' => 'department', 'label' => '所属部门', 'type' => 'select', 'options' => array('医疗部' => '医疗部', '医技部' => '医技部', '美容部' => '美容部', '护理部' => '护理部', '运营部' => '运营部')),
                array('name' => 'salary', 'label' => '薪资范围', 'type' => 'text', 'tip' => '如 6000-10000元/月'),
                array('name' => 'education', 'label' => '学历要求', 'type' => 'select', 'options' => array('不限' => '不限', '大专及以上' => '大专及以上', '本科及以上' => '本科及以上', '硕士及以上' => '硕士及以上')),
                array('name' => 'experience', 'label' => '经验要求', 'type' => 'select', 'options' => array('经验不限' => '经验不限', '应届毕业生' => '应届毕业生', '1年以上' => '1年以上', '3年以上' => '3年以上', '5年以上' => '5年以上')),
                array('name' => 'headcount', 'label' => '招聘人数', 'type' => 'number', 'default' => 1),
                array('name' => 'description', 'label' => '岗位职责', 'type' => 'textarea'),
                array('name' => 'requirements', 'label' => '任职要求', 'type' => 'editor'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '招聘状态', 'type' => 'status'),
            ),
        ),
        'about_honors' => array(
            'title' => '资质荣誉', 'table' => 'about_honors', 'can_add' => true,
            'search' => array('title', 'description'), 'desc' => '关于我们页「资质荣誉」轮播内容，建议图片比例 4:3',
            'columns' => array(
                array('key' => 'image', 'label' => '图片', 'type' => 'thumb'),
                array('key' => 'title', 'label' => '荣誉名称'),
                array('key' => 'description', 'label' => '说明', 'type' => 'cut'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'image', 'label' => '荣誉图片', 'type' => 'image', 'required' => true),
                array('name' => 'title', 'label' => '荣誉名称', 'type' => 'text', 'required' => true),
                array('name' => 'description', 'label' => '说明文字', 'type' => 'textarea', 'tip' => '显示在图片下方，建议 30 字以内'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'about_history' => array(
            'title' => '发展历程', 'table' => 'about_history', 'can_add' => true,
            'search' => array('year', 'title', 'description'), 'desc' => '关于我们页「发展历程」时间轴，按排序值从小到大展示',
            'columns' => array(
                array('key' => 'year', 'label' => '年份'),
                array('key' => 'title', 'label' => '里程碑标题'),
                array('key' => 'description', 'label' => '说明', 'type' => 'cut'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'year', 'label' => '年份', 'type' => 'text', 'required' => true, 'tip' => '如：2014'),
                array('name' => 'title', 'label' => '里程碑标题', 'type' => 'text', 'required' => true),
                array('name' => 'description', 'label' => '说明文字', 'type' => 'textarea'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0, 'tip' => '数值越小越靠前'),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'about_facilities' => array(
            'title' => '设备与环境', 'table' => 'about_facilities', 'can_add' => true,
            'search' => array('title', 'description'), 'desc' => '关于我们页「设备与环境」展示卡片',
            'columns' => array(
                array('key' => 'image', 'label' => '图片', 'type' => 'thumb'),
                array('key' => 'title', 'label' => '标题'),
                array('key' => 'description', 'label' => '说明', 'type' => 'cut'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'image', 'label' => '环境图片', 'type' => 'image', 'required' => true),
                array('name' => 'title', 'label' => '标题', 'type' => 'text', 'required' => true),
                array('name' => 'description', 'label' => '说明文字', 'type' => 'textarea'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'cremation_features' => array(
            'title' => '服务优势', 'table' => 'cremation_features', 'can_add' => true,
            'search' => array('title', 'description'), 'desc' => '宠物殡葬页「为什么选择我们」四栏优势卡片',
            'columns' => array(
                array('key' => 'title', 'label' => '标题'),
                array('key' => 'description', 'label' => '说明', 'type' => 'cut'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'icon', 'label' => '图标', 'type' => 'select', 'options' => array(
                    'shield' => '盾牌（正规安全）', 'clock' => '时钟（24小时）', 'heart' => '爱心（贴心陪伴）', 'eye' => '眼睛（透明公开）',
                )),
                array('name' => 'title', 'label' => '优势标题', 'type' => 'text', 'required' => true),
                array('name' => 'description', 'label' => '说明文字', 'type' => 'textarea'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'cremation_services' => array(
            'title' => '殡葬服务项目', 'table' => 'cremation_services', 'can_add' => true,
            'search' => array('title', 'description', 'content'), 'desc' => '宠物殡葬页「我们为你提供」六项服务，点击可展开详情',
            'columns' => array(
                array('key' => 'title', 'label' => '服务名称'),
                array('key' => 'description', 'label' => '简介', 'type' => 'cut'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'icon', 'label' => '图标', 'type' => 'select', 'options' => array(
                    'truck' => '车辆（遗体运送）', 'snow' => '雪花（遗体冷藏）', 'sparkle' => '星光（遗体清理）',
                    'heart' => '爱心（告别仪式）', 'flame' => '火焰（遗体火化）', 'urn' => '骨灰罐（骨灰处理）',
                )),
                array('name' => 'title', 'label' => '服务名称', 'type' => 'text', 'required' => true),
                array('name' => 'description', 'label' => '简短介绍', 'type' => 'textarea'),
                array('name' => 'content', 'label' => '展开详情', 'type' => 'textarea', 'tip' => '前台点击「了解详情」后展开显示'),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'cremation_packages' => array(
            'title' => '服务套餐', 'table' => 'cremation_packages', 'can_add' => true,
            'search' => array('title', 'subtitle'), 'desc' => '宠物殡葬页服务套餐（异宠/猫咪/狗狗三类），含参考价与服务内容',
            'columns' => array(
                array('key' => 'title', 'label' => '套餐名称'),
                array('key' => 'price', 'label' => '参考价'),
                array('key' => 'badge', 'label' => '角标'),
                array('key' => 'sort', 'label' => '排序', 'type' => 'sort'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
            'fields' => array(
                array('name' => 'title', 'label' => '套餐名称', 'type' => 'text', 'required' => true),
                array('name' => 'subtitle', 'label' => '套餐副标题', 'type' => 'text', 'tip' => '如：≤10 斤 588 元起 · 按体重分档计价'),
                array('name' => 'price', 'label' => '参考价（数字）', 'type' => 'text', 'required' => true, 'tip' => '仅填写数字，如 588'),
                array('name' => 'badge', 'label' => '角标文字', 'type' => 'text', 'tip' => '如：推荐、热门；留空不显示'),
                array('name' => 'features', 'label' => '包含服务', 'type' => 'textarea', 'tip' => '每行填写一项，前台按列表展示'),
                array('name' => 'featured', 'label' => '高亮推荐', 'type' => 'select', 'options' => array('0' => '普通样式', '1' => '高亮推荐')),
                array('name' => 'sort', 'label' => '排序', 'type' => 'number', 'default' => 0),
                array('name' => 'status', 'label' => '显示状态', 'type' => 'status'),
            ),
        ),
        'appointments' => array(
            'title' => '在线预约', 'table' => 'appointments', 'can_add' => false, 'business' => true,
            'search' => array('name', 'phone', 'pet_name'), 'desc' => '处理官网提交的就诊预约',
            'status_text' => array(0 => '待确认', 1 => '已确认', 2 => '已完成', 3 => '已取消'),
            'columns' => array(
                array('key' => 'name', 'label' => '预约人'),
                array('key' => 'phone', 'label' => '电话'),
                array('key' => 'pet_name', 'label' => '爱宠'),
                array('key' => 'pet_weight', 'label' => '体重（斤）'),
                array('key' => 'estimate_price', 'label' => '预估价格'),
                array('key' => 'service_name', 'label' => '预约服务'),
                array('key' => 'appointment_date', 'label' => '预约日期'),
                array('key' => 'appointment_time', 'label' => '预约时段'),
                array('key' => 'created_at', 'label' => '提交时间'),
                array('key' => 'status', 'label' => '处理状态', 'type' => 'biz_status'),
            ),
            'fields' => array(
                array('name' => 'status', 'label' => '处理状态', 'type' => 'select', 'options' => array(0 => '待确认', 1 => '已确认', 2 => '已完成', 3 => '已取消')),
                array('name' => 'note', 'label' => '备注（仅内部查看）', 'type' => 'textarea'),
            ),
        ),
        'messages' => array(
            'title' => '留言咨询', 'table' => 'messages', 'can_add' => false, 'business' => true,
            'search' => array('name', 'phone', 'subject', 'content'), 'desc' => '查看并回复官网留言',
            'status_text' => array(0 => '未处理', 1 => '已处理'),
            'columns' => array(
                array('key' => 'name', 'label' => '留言人'),
                array('key' => 'phone', 'label' => '电话'),
                array('key' => 'subject', 'label' => '主题'),
                array('key' => 'content', 'label' => '内容', 'type' => 'cut'),
                array('key' => 'created_at', 'label' => '提交时间'),
                array('key' => 'status', 'label' => '状态', 'type' => 'status'),
            ),
        ),
        'applications' => array(
            'title' => '简历投递', 'table' => 'applications', 'can_add' => false, 'business' => true,
            'search' => array('name', 'phone', 'job_title'), 'desc' => '管理应聘者资料与简历附件',
            'status_text' => array(0 => '待筛选', 1 => '已联系', 2 => '不合适'),
            'columns' => array(
                array('key' => 'name', 'label' => '姓名'),
                array('key' => 'phone', 'label' => '电话'),
                array('key' => 'job_title', 'label' => '应聘岗位'),
                array('key' => 'resume_file', 'label' => '简历', 'type' => 'file'),
                array('key' => 'created_at', 'label' => '投递时间'),
                array('key' => 'status', 'label' => '状态', 'type' => 'biz_status'),
            ),
        ),
    );
}

function admin_module($key) {
    $all = admin_modules();
    return $all[$key] ?? null;
}
