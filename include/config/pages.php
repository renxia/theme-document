<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * 主题自定义页面模板（常量 PAGES）
 *
 * 2026-12 从 include/config.php 拆出，逻辑未改动。
 * */

const PAGES = [
	'文章聚合' => [
		'template'  => 'template/page/posts.php', //模板文件
		'dependent' => [
			/*
			 * 依赖的样式
			 * 可以使远程资源
			 * */
			'styles' => [
				'/common/page/page.css'
			],
			/*依赖的脚本*/
			'script' => [

			]
		]
	],
	'友情链接' => [
		'template'  => 'template/page/friend.php', //模板文件
		'dependent' => [
			/*
			 * 依赖的样式
			 * 可以使远程资源
			 * */
			'styles'  => [
				'/common/friend/friend.css'
			],
			/*依赖的脚本*/
			'scripts' => [
				'/common/friend/friend.js'
			]
		]
	],
	'友情链接list'   => [
		'template' => 'template/page/link.php',
		'dependent' => [
			'styles'  => [
				'/common/friend/link.css'
			],
			'scripts' => [
				'/common/friend/link.js'
			]
		]
	],
	'留言板'   => [
		'template' => 'template/page/board.php',
	]
];
