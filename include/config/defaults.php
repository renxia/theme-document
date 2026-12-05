<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * 主题前台默认配置（常量 CONFIG）
 *
 * 2026-12 从 include/config.php 拆出，逻辑未改动。
 * */

define( "CONFIG", [

	//显示主题自带的tdk
	"document_subtitle"           => '与你共享美好生活',
	//主题首页副标题
	"document_keywords"           => 'desitination主题',
	//主题关键字
	"document_description"        => '一款自由的博客主题',
	//主题描述

	//时区校准
	'document_switch_adjust_date' => 0,

	'document_else_pagination'          => 1,
	//显示分页的类型，默认动态分页
	'document_else_show_sidebar'        => 1,
	/* 自动加载下一页 */
	"document_paginate_auto_load_index" => 1,
	//分类、标签栏目是否显示侧边栏
	'document_show_else_left_nav'       => 1,
	//栏目文章导航
	"document_theme_bg_color"           => "#f2f3f5",
	"document_theme_Gutenberg"          => 0,

	'document_rewrite_author'        => 'who',
	//作者信息前缀开关
	'document_rewrite_search'        => 'keyword',
	//搜索信息前缀开关
	'document_rewrite_page'          => 'much',
	//分页信息前缀开关
	'document_rewrite_author_prefix' => 'who',
	//作者信息前缀
	'document_rewrite_search_prefix' => 'keyword',
	//搜索信息前缀
	'document_rewrite_page_prefix'   => 'much',
	//分页信息前缀
	'document_show_left_nav'         => 1,
	//首页文章导航
	'document_show_sidebar'          => 1,
	//首页显示侧边栏
	"document_publish_show"          => '30',
	//发布30天的文章显示日期
	"document_dynamic"               => 0,
	"document_dynamic_list"          => '',

	"document_no_display"              => '',
	"document_paginate_auto_load_else" => 1,
	"document_pagination"              => 1,
	//显示分页的类型，默认动态分页
	'document_index_excerpt_number'    => 200,
	//文章摘要字数

	'document_thumbnail'          => 1,
	"document_thumbnail_position" => "right",
	'document_thumbnail_default'  => get_template_directory_uri() . '/assets/images/default.png',
	'document_thumbnail_rewrite'  => 0, // 是否启用缩略图伪静态
	"document_Gravatar"           => 'gravatar.loli.net/avatar',
	//默认替换的gavatar源
	'document_cdn_uri'  	      => '',
	"document_theme_color"        => '#3eaf7c',
	"document_show_copyright"     => 1,
	//主题色
	"document_searchnum"          => 1,
	//显示搜索数量
	'document_view_add'           => 0,
	//阅读量增加
	'document_post_views_field'   => 'post_views_count',
	//文章阅读量字段名称
	'document_post_nice_field'    => 'post_nice_count',
	//文章点赞字段名称
	'document_post_bad_field'    => 'post_bad_count',
	//文章点踩字段名称
	'document_switch_theme'       => 1,
	//主题色切换
	'document_catelog_mode'       => 'meta',
	//插件目录生成模式

	//捐赠和版权
	"document_show_donate"        => 1,
	"document_donate_url"         => site_url(),
	"document_copyright"          => "赠人玫瑰，手有余香",

	"document_smtp_open"     => 0,
	//是否开启smtp
	"document_smtp_server"   => '',
	//smtp服务器
	"document_smtp_port"     => '',
	//服务器端口
	"document_smtp_protocol" => '',
	//传输协议
	"document_smtp_acccount" => '',
	//邮件账户
	"document_smtp_password" => '',
	//邮件密码

	'document_footer_bg_color'   => 'transparent',
	'document_footer_font_color' => '#262626',
	"document_footer_tongji"     => '',
	//插入页脚的内容
	"document_footer_extra"      => '<span>基于<a href="https://wordpress.org" target="_blank" rel="nofollow" title="Wordpress">Wordpress.</a> Theme By <a href="https://github.com/friend-nicen/theme-document" title="Document" target="_blank" rel="nofollow">Document.</a> ICP备案号 </span>
    <a href="https://beian.miit.gov.cn/" title="工信部ICP备案" target="_blank" rel="nofollow" style="color:"> ICP备10086号</a>',
	//插入页脚的内容

	'document_seo_og'  => 0,
	"document_baidu"   => '',
	//百度站长

	"document_tdk"                   => 1,
	"document_article_tdk"           => 1,

	/*
	 * 文章设置
	 * */
	'document_single_show_info'      => 1,
	'document_single_show_comments'  => 1,
	'document_single_show_sidebar'   => 1,
	'document_single_show_bread'     => 1,
	'document_single_show_structrue' => 1,
	'document_single_show_catalog'   => 0,
	'document_enable_prism'          => 1,
	'document_assiciate_type'        => 1,
	/*
	 * 页面设置
	 * */
	'document_page_show_info'        => 1,
	'document_page_show_comments'    => 1,
	'document_page_show_sidebar'     => 1,
	'document_page_show_bread'       => 1,
	'document_page_show_structrue'   => 1,

	/*
	 * 导航栏设置
	 * */
	'document_header_show_readmode'  => 1,
	'document_header_show_title'     => 1,
	'document_header_show_logo'      => 1,
	'document_header_bg_color'       => '#fff',
	'document_header_font_color'     => '#262626',
	'document_sub_menu_bg_color'     => '#fff',
	'document_sub_menu_font_color'   => 'rgba(0,0,0,0.65)',
	"document_logo_url"              => get_template_directory_uri() . '/assets/images/logo.png',
	//主题logo
	'document_header_border_color'   => '#e1e1e1',
	'document_header_shadow_color'   => 'hsl(230deg 68% 14% / 1%)',
] );
