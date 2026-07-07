<?php
/**
 * A unique identifier is defined to store the options in the database and reference them from the theme.
 * By default it uses the theme name, in lowercase and without spaces, but this can be changed if needed.
 * If the identifier changes, it'll appear as if the options have been reset.
 */

function optionsframework_option_name()
{

    // 从样式表获取主题名称
    $themename = wp_get_theme();
    $themename = preg_replace("/\W/", "_", strtolower($themename));

    $optionsframework_settings = get_option('optionsframework');
    $optionsframework_settings['id'] = $themename;
    update_option('optionsframework', $optionsframework_settings);
}

/**
 * Defines an array of options that will be used to generate the settings page and be saved in the database.
 * When creating the 'id' fields, make sure to use all lowercase and no spaces.
 *
 * If you are making your theme translatable, you should replace 'sakura'
 * with the actual text domain for your theme.
 *
 * Frame from: https://github.com/devinsays/options-framework-plugin/
 */

function optionsframework_options()
{
    // 测试数据
    $test_array = array(
        'one' => __('1', 'fioritura'),
        'two' => __('2', 'fioritura'),
        'three' => __('3', 'fioritura'),
        'four' => __('4', 'fioritura'),
        'five' => __('5', 'fioritura'),
        'six' => __('6', 'fioritura'),
        'seven' => __('7', 'fioritura'),
    );

    // 复选框数组
    $multicheck_array = array(
        'one' => __('1', 'fioritura'),
        'two' => __('2', 'fioritura'),
        'three' => __('3', 'fioritura'),
        'four' => __('4', 'fioritura'),
        'five' => __('5', 'fioritura'),
    );

    // 复选框默认值
    $multicheck_defaults = array(
        'one' => '1',
        'five' => '1',
    );

    // 背景默认值
    $background_defaults = array(
        'color' => '',
        'image' => '',
        'repeat' => 'repeat',
        'position' => 'top center',
        'attachment' => 'scroll');

    // 版式默认值
    $typography_defaults = array(
        'size' => '15px',
        'face' => 'georgia',
        'style' => 'bold',
        'color' => '#bada55');

    // 版式设置选项
    $typography_options = array(
        'sizes' => array('6', '12', '14', '16', '20'),
        'faces' => array('Helvetica Neue' => 'Helvetica Neue', 'Arial' => 'Arial'),
        'styles' => array('normal' => '普通', 'bold' => '粗体'),
        'color' => false,
    );

    // 将所有分类（categories）加入数组
    $options_categories = array();
    $options_categories_obj = get_categories();
    foreach ($options_categories_obj as $category) {
        $options_categories[$category->cat_ID] = $category->cat_name;
    }

    // 将所有标签（tags）加入数组
    $options_tags = array();
    $options_tags_obj = get_tags();
    foreach ($options_tags_obj as $tag) {
        $options_tags[$tag->term_id] = $tag->name;
    }

    // 将所有页面（pages）加入数组
    $options_pages = array();
    $options_pages_obj = get_pages('sort_column=post_parent,menu_order');
    $options_pages[''] = 'Select a page:';
    foreach ($options_pages_obj as $page) {
        $options_pages[$page->ID] = $page->post_title;
    }

    // 如果使用图片单选按钮, define a directory path
    $imagepath = get_template_directory_uri() . '/images/';

    $options = array();

    //基本设置
    $options[] = array(
        'name' => __('Basic settings', 'fioritura'), /*基本设置*/
        'type' => 'heading');

    $options[] = array(
        'name' => __('Site title', 'fioritura'), /*站点名称*/
        'desc' => __('Your site title', 'fioritura'),
        'id' => 'site_name',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Author', 'fioritura'), /*作者*/
        'desc' => __('Your name', 'fioritura'),
        'id' => 'author_name',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Theme style', 'fioritura'), /*主题风格*/
        'id' => 'theme_skin',
        'std' => "#FE9600",
        'desc' => __('Custom theme color', 'fioritura'), /*自定义主题颜色*/
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Theme scheme tool transparency', 'fioritura'), /*切换主题菜单透明度*/
        'desc' => __('Adjust the theme scheme menu transparency, fill  in decimals between 0 and 1, the smaller the value, the more transparent. The default value is 0.8', 'fioritura'), /*调整切换主题菜单透明度，值越小越透明。默认透明度0.8*/
        'id' => 'sakura_skin_alpha',
        'std' => '0.8',
        'type' => 'text');

    $options[] = array(
        'name' => __('Change web background', 'fioritura'), /*切换网页背景*/
        'desc' => __('The foreground switches the background of the webpage. There are 8 urls separated by commas. The order corresponds to the foreground scheme tool button position (the order of the buttons is from left to right, top to bottom). If no background is needed, fill in the corresponding position as none.<strong>Note: If the theme is updated from v3.2.3 and below, be sure to change the [Version Control] parameter under the [Other] tab of this configuration page to any new value!</strong>', 'fioritura'), /*前台切换网页背景，共8个url，使用英文逗号分隔，顺序对应前台切换主题按钮位置（按钮顺序从左至右，从上至下）,如不需要背景则填写对应位置为none。<strong>注意：如果主题是从v3.2.3及以下更新过来的，请务必将本配置页的【其他】标签下的【版本控制】参数修改为任意新值！</strong>*/
        'id' => 'sakura_skin_bg',
        'std' => 'none,none,none,none,none,none,none,none',
        'type' => 'textarea');

    $options[] = array(
        'name' => __('Darkmode', 'fioritura'),
        'desc' => __('Automatically turn on dark mode from 10:00 p.m. to 06:00 a.m.', 'fioritura'),
        'id' => 'darkmode',
        'std' => '1',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Personal avatar', 'fioritura'), /*个人头像*/
        'desc' => __('The best size is 130px*130px.', 'fioritura'), /*最佳尺寸130px*130px。*/
        'id' => 'focus_logo',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Text LOGO', 'fioritura'), /*文字版LOGO*/
        'desc' => __('The home page does not display the avatar above, but displays a paragraph of text (use the avatar above if left blank).The text is recommended not to be too long, about 16 bytes is appropriate.', 'fioritura'), /*首页不显示上方的头像，而是显示一段文字（此处留空则使用上方的头像）。文字建议不要过长，16个字节左右为宜。*/
        'id' => 'focus_logo_text',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('logo', 'fioritura'),
        'desc' => __('The best height size is 40px。', 'fioritura'), /*最佳高度尺寸40px。*/
        'id' => 'akina_logo',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Favicon', 'fioritura'),
        'desc' => __('It is the small logo on the browser tab, fill in the url', 'fioritura'), /*就是浏览器标签栏上那个小 logo，填写url*/
        'id' => 'favicon_link',
        'std' => get_template_directory_uri().'/images/favicon.ico',
        'type' => 'text');

    $options[] = array(
        'name' => __('Custom keywords and descriptions ', 'fioritura'), /*自定义关键词和描述*/
        'desc' => __('Customize keywords and descriptions after opening', 'fioritura'), /*开启之后可自定义填写关键词和描述*/
        'id' => 'akina_meta',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Site keywords', 'fioritura'), /*网站关键词*/
        'desc' => __('Each keyword is divided by a comma "," and the number is within 5.', 'fioritura'), /*各关键字间用半角逗号","分割，数量在5个以内最佳。*/
        'id' => 'akina_meta_keywords',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Site descriptions', 'fioritura'), /*网站描述*/
        'desc' => __('Describe the site in concise text, with a maximum of 120 words.', 'fioritura'), /*用简洁的文字描述本站点，字数建议在120个字以内。*/
        'id' => 'akina_meta_description',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Expand the nav menu', 'fioritura'), /*展开导航菜单*/
        'desc' => __('Check to enable, default shrink', 'fioritura'), /*勾选开启，默认收缩*/
        'id' => 'shownav',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Head decoration', 'fioritura'), /*头部装饰图*/
        'desc' => __('Enable by default, check off, display on the article page, separate page and category page', 'fioritura'), /*默认开启，勾选关闭，显示在文章页面，独立页面以及分类页*/
        'id' => 'patternimg',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Search button', 'fioritura'), /*搜索按钮*/
        'id' => 'top_search',
        'std' => "yes",
        'type' => "radio",
        'options' => array(
            'yes' => __('Open', 'fioritura'),
            'no' => __('Close', 'fioritura'),
        ));

    $options[] = array(
        'name' => __('Home article style', 'fioritura'), /*首页文章风格*/
        'id' => 'post_list_style',
        'std' => "imageflow",
        'type' => "radio",
        'options' => array(
            'standard' => __('Standard', 'fioritura'), /*标准*/
            'imageflow' => __('Graphic', 'fioritura'), /*图文*/
        ));

    $options[] = array(
        'name' => __('Home article feature images (only valid for standard mode)', 'fioritura'), /*首页文章特色图（仅对标准风格生效）*/
        'id' => 'list_type',
        'std' => "round",
        'type' => "radio",
        'options' => array(
            'round' => __('Round', 'fioritura'), /*圆形*/
            'square' => __('Square', 'fioritura'), /*方形*/
        ));

    $options[] = array(
        'name' => __('Home article feature images alignment (only for graphic mode, default left and right alternate)', 'fioritura'), /*首页文章特色图对齐方式（仅对图文风格生效，默认左右交替）*/
        'id' => 'feature_align',
        'std' => "alternate",
        'type' => "radio",
        'options' => array(
            'left' => __('Left', 'fioritura'), /*向左对齐*/
            'right' => __('Right', 'fioritura'), /*向右对齐*/
            'alternate' => __('Alternate', 'fioritura'), /*左右交替*/
        ));

    $options[] = array(
        'name' => __('Comment shrink', 'fioritura'), /*评论收缩*/
        'id' => 'toggle-menu',
        'std' => "yes",
        'type' => "radio",
        'options' => array(
            'yes' => __('Open', 'fioritura'), /*开启*/
            'no' => __('Close', 'fioritura'), /*关闭*/
        ));

    $options[] = array(
        'name' => __('Display author information at the end of the article?', 'fioritura'), /*文章末尾显示作者信息？*/
        'desc' => __('Check to enable', 'fioritura'), /*勾选启用*/
        'id' => 'show_authorprofile',
        'std' => '1',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Paging mode', 'fioritura'), /*分页模式*/
        'id' => 'pagenav_style',
        'std' => "ajax",
        'type' => "radio",
        'options' => array(
            'ajax' => __('Ajax load', 'fioritura'), /*ajax加载*/
            'np' => __('Previous and next page', 'fioritura'), /*上一页和下一页*/
        ));

    $options[] = array(
        'name' => __('Automatically load the next page', 'fioritura'), /*自动加载下一页*/
        'desc' => __('(seconds) Set to automatically load the next page time, the default is not automatically loaded', 'fioritura'), /*（秒）设置自动加载下一页时间，默认不自动加载*/
        'id' => 'auto_load_post',
        'std' => '233',
        'type' => 'select',
        'options' => array(
            '0' => __('0', 'fioritura'),
            '1' => __('1', 'fioritura'),
            '2' => __('2', 'fioritura'),
            '3' => __('3', 'fioritura'),
            '4' => __('4', 'fioritura'),
            '5' => __('5', 'fioritura'),
            '6' => __('6', 'fioritura'),
            '7' => __('7', 'fioritura'),
            '8' => __('8', 'fioritura'),
            '9' => __('9', 'fioritura'),
            '10' => __('10', 'fioritura'),
            '233' => __('Do not load automatically', 'fioritura'), /*不自动加载*/
        ));

    $options[] = array(
        'name' => __('Blogger description', 'fioritura'), /*博主描述*/
        'desc' => __('A self-described statement', 'fioritura'), /*一段自我描述的话*/
        'id' => 'admin_des',
        'std' => '一沙一世界，一花一天堂。君掌盛无边，刹那成永恒。',
        'type' => 'textarea');

    $options[] = array(
        'name' => __('Footer info', 'fioritura'), /*页脚信息*/
        'desc' => __('Footer description, support for HTML code', 'fioritura'), /*页脚说明文字，支持HTML代码*/
        'id' => 'footer_info',
        'std' => 'Copyright &copy; 站长 Your Name. All Rights Reserved.',
        'type' => 'textarea');

    $options[] = array(
        'name' => __('Google analytics', 'fioritura'), /*Google 统计代码*/
        'desc' => __('UA-xxxxx-x', 'fioritura'),
        'id' => 'google_analytics_id',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Customize CSS styles', 'fioritura'), /*自定义CSS样式*/
        'desc' => __('Fill in the CSS code directly, no need to write style tags', 'fioritura'), /*直接填写CSS代码，不需要写style标签*/
        'id' => 'site_custom_style',
        'std' => '',
        'type' => 'textarea');

    //第一屏
    $options[] = array(
        'name' => __('First screen', 'fioritura'), /*第一屏*/
        'type' => 'heading');

    $options[] = array(
        'name' => __('Main switch', 'fioritura'), /*总开关*/
        'desc' => __('Default on, check off', 'fioritura'), /*默认开启，勾选关闭*/
        'id' => 'head_focus',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Social information', 'fioritura'), /*社交信息*/
        'desc' => __('Enable by default, check off, display avatar, signature, SNS', 'fioritura'), /*默认开启，勾选关闭，显示头像、签名、SNS*/
        'id' => 'focus_infos',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Social information style', 'fioritura'), /*社交信息样式*/
        'id' => 'social_style',
        'std' => "v2",
        'type' => "radio",
        'options' => array(
            'v2' => __('Merge with signature', 'fioritura'), /*与签名合并*/
            'v1' => __('Independent line', 'fioritura'), /*独立成行*/
        ));

    $options[] = array(
        'name' => __('Background image filter', 'fioritura'), /*背景图滤镜*/
        'id' => 'focus_img_filter',
        'std' => "filter-nothing",
        'type' => "radio",
        'options' => array(
            'filter-nothing' => __('Nothing', 'fioritura'), /*无*/
            'filter-undertint' => __('Undertint', 'fioritura'), /*浅色*/
            'filter-dim' => __('Dim', 'fioritura'), /*暗淡*/
            'filter-grid' => __('Grid', 'fioritura'), /*网格*/
            'filter-dot' => __('Dot', 'fioritura'), /*点点*/
        ));

    $options[] = array(
        'name' => __('Whether to turn on the top-feature', 'fioritura'), /*是否开启聚焦*/
        'desc' => __('Default on', 'fioritura'),
        'id' => 'top_feature',
        'std' => '1',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Top-feature style', 'fioritura'), /*聚焦样式*/
        'id' => 'top_feature_style',
        'std' => "left_and_right",
        'type' => "radio",
        'options' => array(
            'left_and_right' => __('Alternate left and right', 'fioritura'), /*左右交替*/
            'bottom_to_top' => __('From bottom to top', 'fioritura'), /*从下往上*/
        ));

    $options[] = array(
        'name' => __('Top-feature title', 'fioritura'), /*聚焦标题*/
        'desc' => __('Default is Discovery, you can also change it to other, of course you can\'t use it as an advertisement!Not allowed!!', 'fioritura'), /*默认为聚焦，你也可以修改为其他，当然不能当广告用！不允许！！*/
        'id' => 'feature_title',
        'std' => 'Discovery',
        'class' => 'mini',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 1 image', 'fioritura'), /*聚焦图一*/
        'desc' => __('size 257px*160px', 'fioritura'), /*尺寸257px*160px*/
        'id' => 'feature1_img',
        'std' => $imagepath . '/temp.png',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Top-feature 1 title', 'fioritura'), /*聚焦图一标题*/
        'desc' => __('Top-feature 1 title', 'fioritura'), /*聚焦图一标题*/
        'id' => 'feature1_title',
        'std' => 'feature1',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 1 description', 'fioritura'), /*聚焦图一描述*/
        'desc' => __('Top-feature 1 description', 'fioritura'), /*聚焦图一描述*/
        'id' => 'feature1_description',
        'std' => 'Description goes here 1',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 1 link', 'fioritura'), /*聚焦图一链接*/
        'desc' => __('Top-feature 1 link', 'fioritura'), /*聚焦图一链接*/
        'id' => 'feature1_link',
        'std' => '#',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 2 image', 'fioritura'), /*聚焦图二*/
        'desc' => __('size 257px*160px', 'fioritura'), /*尺寸257px*160px*/
        'id' => 'feature2_img',
        'std' => $imagepath . '/temp.png',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Top-feature 2 title', 'fioritura'), /*聚焦图二标题*/
        'desc' => __('Top-feature 2 title', 'fioritura'), /*聚焦图二标题*/
        'id' => 'feature2_title',
        'std' => 'feature2',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 2 description', 'fioritura'), /*聚焦图二描述*/
        'desc' => __('Top-feature 2 description', 'fioritura'), /*聚焦图二描述*/
        'id' => 'feature2_description',
        'std' => 'Description goes here 2',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 2 link', 'fioritura'), /*聚焦图二链接*/
        'desc' => __('Top-feature 2 link', 'fioritura'), /*聚焦图二链接*/
        'id' => 'feature2_link',
        'std' => '#',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 3 image', 'fioritura'), /*聚焦图三*/
        'desc' => __('size 257px*160px', 'fioritura'), /*尺寸257px*160px*/
        'id' => 'feature3_img',
        'std' => $imagepath . '/temp.png',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Top-feature 3 title', 'fioritura'), /*聚焦图三标题*/
        'desc' => __('Top-feature 3 title', 'fioritura'), /*聚焦图三标题*/
        'id' => 'feature3_title',
        'std' => 'feature3',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 3 description', 'fioritura'), /*聚焦图三描述*/
        'desc' => __('Top-feature 3 description', 'fioritura'), /*聚焦图三描述*/
        'id' => 'feature3_description',
        'std' => 'Description goes here 3',
        'type' => 'text');

    $options[] = array(
        'name' => __('Top-feature 3 link', 'fioritura'), /*聚焦图三链接*/
        'desc' => __('Top-feature 3 link', 'fioritura'), /*聚焦图三链接*/
        'id' => 'feature3_link',
        'std' => '#',
        'type' => 'text');

    //文章页
    $options[] = array(
        'name' => __('Post page', 'fioritura'), /*文章页*/
        'type' => 'heading');

    $options[] = array(
        'name' => __('Post style', 'fioritura'), /*文章样式*/
        'id' => 'entry_content_theme',
        'std' => "sakura",
        'type' => "radio",
        'options' => array(
            'sakura' => __('Sakura', 'fioritura'), /*默认样式*/
            'github' => __('GitHub', 'fioritura'),
        ));

    $options[] = array(
        'name' => __('Post like', 'fioritura'), /*文章点赞*/
        'id' => 'post_like',
        'std' => "yes",
        'type' => "radio",
        'options' => array(
            'yes' => __('Open', 'fioritura'), /*开启*/
            'no' => __('Close', 'fioritura'), /*关闭*/
        ));

    $options[] = array(
        'name' => __('Post share', 'fioritura'), /*文章分享*/
        'id' => 'post_share',
        'std' => "yes",
        'type' => "radio",
        'options' => array(
            'yes' => __('Open', 'fioritura'), /*开启*/
            'no' => __('Close', 'fioritura'), /*关闭*/
        ));

    $options[] = array(
        'name' => __('Previous and Next', 'fioritura'), /*上一篇下一篇*/
        'id' => 'post_nepre',
        'std' => "yes",
        'type' => "radio",
        'options' => array(
            'yes' => __('Open', 'fioritura'), /*开启*/
            'no' => __('Close', 'fioritura'), /*关闭*/
        ));

    $options[] = array(
        'name' => __('Author profile', 'fioritura'), /*博主信息*/
        'id' => 'author_profile',
        'std' => "yes",
        'type' => "radio",
        'options' => array(
            'yes' => __('Open', 'fioritura'), /*开启*/
            'no' => __('Close', 'fioritura'), /*关闭*/
        ));

    $options[] = array(
        'name' => __('Social network', 'fioritura'), /*社交网络*/
        'type' => 'heading');

    $options[] = array(
        'name' => __('Wechat', 'fioritura'), /*微信*/
        'desc' => __('Wechat qrcode', 'fioritura'), /*微信二维码*/
        'id' => 'wechat',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Sina Weibo', 'fioritura'), /*新浪微博*/
        'desc' => __('Sina Weibo address', 'fioritura'), /*新浪微博地址*/
        'id' => 'sina',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Tencent QQ', 'fioritura'), /*腾讯QQ*/
        'desc' => __('tencent://message/?uin={{QQ number}}. for example, tencent://message/?uin=123456', 'fioritura'), /*tencent://message/?uin={{QQ号码}}，如tencent://message/?uin=123456*/
        'id' => 'qq',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Telegram', 'fioritura'),
        'desc' => __('Telegram link', 'fioritura'), /*Telegram链接*/
        'id' => 'telegram',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Qzone', 'fioritura'), /*QQ空间*/
        'desc' => __('Qzone address', 'fioritura'), /*QQ空间地址*/
        'id' => 'qzone',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('GitHub', 'fioritura'),
        'desc' => __('GitHub address', 'fioritura'), /*GitHub地址*/
        'id' => 'github',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Lofter', 'fioritura'),
        'desc' => __('Lofter address', 'fioritura'), /*lofter地址*/
        'id' => 'lofter',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('BiliBili', 'fioritura'),
        'desc' => __('BiliBili address', 'fioritura'), /*B站地址*/
        'id' => 'bili',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Youku video', 'fioritura'), /*优酷视频*/
        'desc' => __('Youku video address', 'fioritura'), /*优酷地址*/
        'id' => 'youku',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Netease Cloud Music', 'fioritura'), /*网易云音乐*/
        'desc' => __('Netease Cloud Music address', 'fioritura'), /*网易云音乐地址*/
        'id' => 'wangyiyun',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Twitter', 'fioritura'),
        'desc' => __('Twitter address', 'fioritura'), /*推特地址*/
        'id' => 'twitter',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Facebook', 'fioritura'),
        'desc' => __('Facebook address', 'fioritura'), /*脸书地址*/
        'id' => 'facebook',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Jianshu', 'fioritura'), /*简书*/
        'desc' => __('Jianshu address', 'fioritura'), /*简书地址*/
        'id' => 'jianshu',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('CSDN', 'fioritura'),
        'desc' => __('CSND community address', 'fioritura'), /*CSND社区地址*/
        'id' => 'csdn',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Zhihu', 'fioritura'), /*知乎*/
        'desc' => __('Zhihu address', 'fioritura'), /*知乎地址*/
        'id' => 'zhihu',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Email-name', 'fioritura'), /*邮箱-用户名*/
        'desc' => __('The name part of name@domain.com, only the frontend has js runtime environment can get the full address, you can rest assured to fill in', 'fioritura'), /*name@domain.com 的 name 部分，前端仅具有js运行环境时才能获取完整地址，可放心填写*/
        'id' => 'email_name',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Email-domain', 'fioritura'), /*邮箱-域名*/
        'desc' => __('The domain.com part of name@domain.com', 'fioritura'), /*ame@domain.com 的 domain.com 部分*/
        'id' => 'email_domain',
        'std' => '',
        'type' => 'text');

    //评论区
    $options[] = array(
        'name' => __('Comment field', 'fioritura'), /*评论区*/
        'type' => 'heading');
 
    $options[] = array(
        'name' => __('Comments reply notification', 'fioritura'), /*邮件回复通知*/
        'desc' => __('WordPress will use email to notify users when their comments receive a reply by default. Tick this item allows users to set their own comments reply notification', 'fioritura'), /*WordPress默认会使用邮件通知用户评论收到回复，开启此项允许用户设置自己的评论收到回复时是否使用邮件通知*/
        'id' => 'mail_notify',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Administrator comment notification', 'fioritura'), /*邮件回复通知管理员*/
        'desc' => __('Whether to use email notification when the administrator\'s comments receive a reply', 'fioritura'), /*当管理员评论收到回复时是否使用邮件通知*/
        'id' => 'admin_notify',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable private comment', 'fioritura'), /*允许私密评论*/
        'desc' => __('Allow users to set their own comments to be invisible to others', 'fioritura'), /*允许用户设置自己的评论对其他人不可见*/
        'id' => 'open_private_message',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Human verification', 'fioritura'), /*机器人验证*/
        'desc' => __('Enable human verification', 'fioritura'), /*开启机器人验证*/
        'id' => 'norobot',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('QQ avatar link encryption', 'fioritura'), /*QQ头像链接加密*/
        'desc' => __('Do not display the user\'s qq avatar links directly.', 'fioritura'), /*不直接暴露用户qq头像链接*/
        'id' => 'qq_avatar_link',
        'std' => "off",
        'type' => "select",
        'options' => array(
            'off' => __('Off (default)', 'fioritura'), /*关闭（默认）*/
            'type_1' => __('use redirect (general security)', 'fioritura'), /*使用 重定向（安全性一般）'*/
            'type_2' => __('fetch data at backend (high security)', 'fioritura'), /*后端获取数据（安全性高）*/
            'type_3' => __('fetch data at backend (high security，slow)', 'fioritura'), /*后端获取数据（安全性高, 慢）*/
        ));

    $options[] = array(
        'name' => __('Comment UA infomation', 'fioritura'), /*评论UA信息*/
        'desc' => __('Check to enable, display the user\'s browser, operating system information', 'fioritura'), /*勾选开启，显示用户的浏览器，操作系统信息*/
        'id' => 'open_useragent',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Comment location infomation', 'fioritura'), /*评论位置信息*/
        'desc' => __('Check to enable, display the user\'s location info', 'fioritura'), /*勾选开启，显示用户的位置信息*/
        'id' => 'open_location',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable disqus', 'fioritura'), /*开启多说插件支持*/
        'desc' => __('Enable disqus for comment', 'fioritura'), /*多说已经凉了*/
        'id' => 'general_disqus_plugin_support',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Time Zone adjustment', 'fioritura'), /*时区调整*/
        'desc' => __('If the comment has a time difference problem adjust here, fill in an integer, the calculation method: actual_time = display_error_time - the_integer_you_entered (unit: hour)', 'fioritura'), /*如果评论出现时差问题在这里调整，填入一个整数，计算方法：实际时间=显示错误的时间-你输入的整数（单位：小时）*/
        'id' => 'time_zone_fix',
        'std' => '0',
        'type' => 'text');
    //后台配置
    $options[] = array(
        'name' => __('Dashboard configuration', 'fioritura'), /*后台配置*/
        'type' => 'heading');

    //后台面板自定义配色方案
    $options[] = array(
        'name' => __('Dashboard panel custom color scheme', 'fioritura'), /*后台面板自定义配色方案*/
        'desc' => __('You can design the dashboard panel (/wp-admin/) style yourself below, but before you start, please go to <a href="/wp-admin/profile.php">here</a> to change the color scheme to custom.(Custom).<br><b>Tip: </b>How to match colors? Maybe this can help you.', 'fioritura'), /*你可以在下面自行设计后台面板（/wp-admin/）样式，不过在开始之前请到<a href="/wp-admin/profile.php">这里</a>将配色方案改为自定义（Custom）。<br><b>Tip: </b>如何搭配颜色？或许这个可以帮到你。*/
        'id' => 'scheme_tip',
        'std' => '',
        'type' => 'typography ');

    $options[] = array(
        'name' => __('Panel main color A', 'fioritura'), /*面板主色调A*/
        'id' => 'dash_scheme_color_a',
        'std' => "#c6742b",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions which are used to give the user a feel for the theme.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Panel main color B', 'fioritura'),
        'id' => 'dash_scheme_color_b',
        'std' => "#d88e4c",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions which are used to give the user a feel for the theme.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Panel main color C', 'fioritura'),
        'id' => 'dash_scheme_color_c',
        'std' => "#695644",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions which are used to give the user a feel for the theme.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Panel main color D', 'fioritura'),
        'id' => 'dash_scheme_color_d',
        'std' => "#a19780",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions which are used to give the user a feel for the theme.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Panel icon color——base', 'fioritura'), /*面板图标配色——base*/
        'id' => 'dash_scheme_color_base',
        'std' => "#e5f8ff",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions used to color any SVG icons.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Panel icon color——focus', 'fioritura'),
        'id' => 'dash_scheme_color_focus',
        'std' => "#fff",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions used to color any SVG icons.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Panel icon color——current', 'fioritura'),
        'id' => 'dash_scheme_color_current',
        'std' => "#fff",
        'desc' => __('<i>(array) (optional)</i> An array of CSS color definitions used to color any SVG icons.', 'fioritura'),
        'type' => "color",
    );

    $options[] = array(
        'name' => __('Other custom panel styles(CSS)', 'fioritura'), /*其他自定义面板样式(CSS)*/
        'desc' => __('If you need to adjust other styles of the panel, put the style here.', 'fioritura'), /*如果还需要对面板其他样式进行调整可以把style放到这里*/
        'id' => 'dash_scheme_css_rules',
        'std' => '#adminmenu .wp-has-current-submenu .wp-submenu a,#adminmenu .wp-has-current-submenu.opensub .wp-submenu a,#adminmenu .wp-submenu a,#adminmenu a.wp-has-current-submenu:focus+.wp-submenu a,#wpadminbar .ab-submenu .ab-item,#wpadminbar .quicklinks .menupop ul li a,#wpadminbar .quicklinks .menupop.hover ul li a,#wpadminbar.nojs .quicklinks .menupop:hover ul li a,.folded #adminmenu .wp-has-current-submenu .wp-submenu a{color:#f3f2f1}#wpcontent{background:rgba(255,255,255,.8)}',
        'type' => 'textarea');

    $options[] = array(
        'name' => __('Login interface background image', 'fioritura'), /*后台登陆界面背景图*/
        'desc' => __('Use the default image if left this blank', 'fioritura'), /*该地址为空则使用默认图片*/
        'id' => 'login_bg',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Login interface logo', 'fioritura'), /*后台登陆界面logo*/
        'desc' => __('Used for login interface display', 'fioritura'), /*用于登录界面显示*/
        'id' => 'logo_img',
        'std' => '',
        'type' => 'upload');

    $options[] = array(
        'name' => __('Login/registration related settings', 'fioritura'), /*登陆/注册相关设定*/
        'desc' => __(' ', 'space', 'fioritura'),
        'id' => 'login_tip',
        'std' => '',
        'type' => 'typography ');

    $options[] = array(
        'name' => __('Specify login address', 'fioritura'), /*指定登录地址*/
        'desc' => __('Forcibly do not use the background address to log in, fill in the new landing page address, such as http://www.xxx.com/login [Note] Before you fill out, test your new page can be opened normally, so as not to enter the background or other problems happening', 'fioritura'), /*强制不使用后台地址登陆，填写新建的登陆页面地址，比如 http://www.xxx.com/login【注意】填写前先测试下你新建的页面是可以正常打开的，以免造成无法进入后台等情况*/
        'id' => 'exlogin_url',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Specify registered address', 'fioritura'), /*指定注册地址*/
        'desc' => __('This link is used on the login page as a registration entry', 'fioritura'), /*该链接使用在登录页面作为注册入口，建议填写*/
        'id' => 'exregister_url',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Allow users to register', 'fioritura'), /*允许用户注册*/
        'desc' => __('Check to allow users to register at the frontend', 'fioritura'), /*勾选开启，允许用户在前台注册*/
        'id' => 'ex_register_open',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Automatically redirect after login', 'fioritura'), /*登录后自动跳转*/
        'desc' => __('After checken, the administrator redirects to the background and the user redirects to the home page.', 'fioritura'), /*勾选开启，管理员跳转至后台，用户跳转至主页*/
        'id' => 'login_urlskip',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Registration verification (frontend only, backend forced open)', 'fioritura'), /*注册验证（仅前端，后端强制开启）*/
        'desc' => __('Check to enable slide verification', 'fioritura'), /*勾选开启滑动验证*/
        'id' => 'login_validate',
        'std' => '0',
        'type' => 'checkbox');

    //CDN 优化
    $options[] = array(
        'name' => __('CDN', 'fioritura'),
        'type' => 'heading');

    $options[] = array(
        'name' => __('Use the front-end library locally (lib.js、lib.css)', 'fioritura'), /*本地调用前端库（lib.js、lib.css）*/
        'desc' => __('The front-end library don\'t load from jsDelivr, not recommand', 'fioritura'), /*前端库不走 jsDelivr，不建议启用*/
        'id' => 'jsdelivr_cdn_test',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Use js and css file of the theme (sakura-app.js、style.css) locally', 'fioritura'), /*本地调用主题 js、css 文件（sakura-app.js、style.css）*/
        'desc' => __('The js and css files of the theme do not load from jsDelivr, please open when DIY', 'fioritura'), /*主题的 js、css 文件不走 jsDelivr，DIY 时请开启*/
        'id' => 'app_no_jsdelivr_cdn',
        'std' => '0',
        'type' => 'checkbox');

    //其他
    $options[] = array(
        'name' => __('Others', 'fioritura'), /*其他*/
        'type' => 'heading');

    $options[] = array(
        'name' => __('About', 'fioritura'), /*关于*/
        'desc' => sprintf(__('Fioritura v %s  |  by 站长 Your Name  |  based on Sakura (GPL-2.0)', 'fioritura'), FIORITURA_VERSION), /*Theme Sakura v'.FIORITURA_VERSION.'  |  <a href="https://2heng.xin/theme-sakura/">主题说明</a>  |  <a href="https://github.com/mashirozx/Sakura/">源码</a><a href="https://github.com/mashirozx/Sakura/releases/latest"><img src="https://img.shields.io/github/release/mashirozx/Sakura.svg?style=flat-square" alt="GitHub release"></a>*/
        'id' => 'theme_intro',
        'std' => '',
        'type' => 'typography ');

    $options[] = array(
        'name' => __('Version Control', 'fioritura'), /*版本控制*/
        'desc' => __('Used to update frontend cookies and browser caches, any string can be used', 'fioritura'), /*用于更新前端 cookie 及浏览器缓存，可使用任意字符串*/
        'id' => 'cookie_version',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Enable PJAX (recommand on)', 'fioritura'), /*开启PJAX局部刷新（建议开启）*/
        'desc' => __('The principle is the same as Ajax', 'fioritura'), /*原理与Ajax相同*/
        'id' => 'poi_pjax',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable NProgress progress bar', 'fioritura'), /*开启NProgress加载进度条*/
        'desc' => __('Default off, check on', 'fioritura'), /*默认不开启，勾选开启*/
        'id' => 'nprogress_on',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable sidebar widget', 'fioritura'), /*支持侧栏小部件*/
        'desc' => __('Default off, check on', 'fioritura'), /*默认不开启，勾选开启*/
        'id' => 'sakura_widget',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable Announcement', 'fioritura'),
        'desc' => __('Default off, check on', 'fioritura'), /*默认不显示，勾选开启*/
        'id' => 'head_notice',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Announcement content', 'fioritura'),
        'desc' => __('Announcement content, the text exceeds 142 bytes will be scrolled display (mobile device is invalid)', 'fioritura'), /*公告内容，文字超出142个字节将会被滚动显示（移动端无效），一个汉字 = 3字节，一个字母 = 1字节，自己计算吧*/
        'id' => 'notice_title',
        'std' => '',
        'type' => 'text');
    $options[] = array(
        'name' => __('The categories of articles that don\'t not show on homepage', 'fioritura'), /*首页不显示的分类文章*/
        'desc' => __('Fill in category ID, multiple IDs are divided by a comma ","', 'fioritura'), /*填写分类ID，多个用英文“ , ”分开*/
        'id' => 'classify_display',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Images category', 'fioritura'), /*图片展示分类*/
        'desc' => __('Fill in category ID, multiple IDs are divided by a comma ","', 'fioritura'), /*填写分类ID，多个用英文“ , ”分开*/
        'id' => 'image_category',
        'std' => '',
        'type' => 'text');

    $options[] = array(
        'name' => __('Enable live search', 'fioritura'), /*启用实时搜索*/
        'desc' => __('Real-time search in the foreground, call the Rest API to update the cache every hour, you can manually set the cache time in api.php', 'fioritura'), /*前台实现实时搜索，调用 Rest API 每小时更新一次缓存，可在 functions.php 里手动设置缓存时间*/
        'id' => 'live_search',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Include comments in live search', 'fioritura'), /*实时搜索包含评论*/
        'desc' => __('Search for comments in real-time search (not recommended if there are too many comments on the site)', 'fioritura'), /*在实时搜索中搜索评论（如果网站评论数量太多不建议开启）*/
        'id' => 'live_search_comment',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable baguetteBox', 'fioritura'), /*启用 baguetteBox*/
        'desc' => __('Default off，please read wiki', 'fioritura'), /*默认禁用，请阅读说明*/
        'id' => 'image_viewer',
        'std' => '0',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Enable lazyload in posts', 'fioritura'), /*文章内图片启用 lazyload*/
        'desc' => __('Default on', 'fioritura'), /*默认启用*/
        'id' => 'lazyload',
        'std' => '1',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('lazyload spinner', 'fioritura'),
        'desc' => __('The placeholder to display when the image loads, fill in the image url', 'fioritura'), /*图片加载时要显示的占位图，填写图片 url*/
        'id' => 'lazyload_spinner',
        'std' => '/wp-content/themes/Fioritura/images/svg/loader/trans.ajax-spinner-preloader.svg',
        'type' => 'text');

    $options[] = array(
        'name' => __('Whether to enable the clipboard copyright', 'fioritura'), /*是否开启剪贴板版权标识*/
        'desc' => __('Automatically add a copyright to the clipboard when copying more than 30 bytes, which is enabled by default.', 'fioritura'), /*复制超过30个字节时自动向剪贴板添加版权标识，默认开启*/
        'id' => 'clipboard_copyright',
        'std' => '1',
        'type' => 'checkbox');

    $options[] = array(
        'name' => __('Email address prefix', 'fioritura'), /*发件地址前缀*/
        'desc' => __('For sending system mail, the sender address displayed in the user\'s mailbox, do not use Chinese, the default system email address is bibi@your_domain_name', 'fioritura'), /*用于发送系统邮件，在用户的邮箱中显示的发件人地址，不要使用中文，默认系统邮件地址为 bibi@你的域名*/
        'id' => 'mail_user_name',
        'std' => 'bibi',
        'type' => 'text');

    return $options;
}
