<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * @author 友人a丶
 * @date 2022-08-14
 * 主题前台设置
 * 主题后台设置
 *
 * 所有表单本质都可以看做类似json的配置结构
 * */


/*
 * 已定义的表单组件
 * nicen_theme_form_input
 * nicen_theme_form_number
 * nicen_theme_form_password
 * nicen_theme_form_textarea
 * nicen_theme_form_select  @option 数组或者回调函数代表选项
 * nicen_theme_form_switch
 * nicen_theme_form_color
 * */

/*
 * 后台所有表单
 *
 * 初始化函数在admin/setting.php
 *
 * document_menu_register ,初始化菜单
 * document_config_register，表单初始化
 *
 * 初始化函数在admin/admin.php
 *
 * do_settings_sections_user ,初始化分节
 * do_settings_fields_user，初始化所有输入组件
 *
 * */

/*
 * 主题版本
 * */
const DOCUMENT_VERSION = "1.2.9";

/*
 * 配置拆分为三个文件，便于维护：
 *   config/theme.php    后台设置表单（ADMIN）
 *   config/defaults.php 前台默认配置（CONFIG）
 *   config/pages.php    自定义页面模板（PAGES）
 * */
require_once __DIR__ . '/config/theme.php';
require_once __DIR__ . '/config/defaults.php';
require_once __DIR__ . '/config/pages.php';

