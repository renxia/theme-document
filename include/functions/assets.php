<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * 前端资源相关辅助函数
 *
 * 2026-12 新增，用于把体积较大的第三方库改成按需加载。
 * */

/**
 * 当前侧栏是否需要 Swiper（推荐区轮播）。
 *
 * 只有 content_down 侧栏里放了 recommend 小部件才需要；swiper-bundle.js
 * 约 321 KB，文章页每篇都加载它不划算，改由前端进入视口再拉取。
 *
 * @return bool
 */
function nicen_theme_has_swiper() {
	static $has = null;

	if ( null !== $has ) {
		return $has;
	}

	$sidebars = wp_get_sidebars_widgets();
	$widgets  = isset( $sidebars['content_down'] ) ? (array) $sidebars['content_down'] : array();

	$has = false;

	foreach ( $widgets as $widget ) {
		if ( 0 === strpos( (string) $widget, 'recommend-' ) ) {
			$has = true;
			break;
		}
	}

	return $has;
}

/**
 * Swiper 的按需加载器：推荐区进入视口前 300px 才拉 bundle 与初始化脚本。
 *
 * 先加载 swiper-bundle.js，成功后再加载初始化脚本（后者依赖全局 Swiper）。
 * 不支持 IntersectionObserver 的浏览器直接加载，行为与原来一致。
 *
 * @param string $bundle swiper-bundle.js 的地址。
 * @param string $init   初始化脚本的地址。
 * @return string 可直接输出到页面的内联 JS。
 */
function nicen_theme_swiper_lazy_loader( $bundle, $init ) {
	$code = '(function(){'
		. 'var done=false;'
		. 'function boot(){'
		. 'if(done){return;}done=true;'
		. 'var s=document.createElement("script");'
		. 's.src=' . wp_json_encode( $bundle ) . ';'
		. 's.onload=function(){var i=document.createElement("script");'
		. 'i.src=' . wp_json_encode( $init ) . ';document.body.appendChild(i);};'
		. 'document.body.appendChild(s);'
		. '}'
		. 'function run(){var el=document.getElementById("swiper");'
		. 'if(!el){return;}'
		. 'if(!("IntersectionObserver" in window)){boot();return;}'
		. 'var io=new IntersectionObserver(function(es){'
		. 'for(var i=0;i<es.length;i++){if(es[i].isIntersecting){io.disconnect();boot();return;}}'
		. '},{rootMargin:"300px"});'
		. 'io.observe(el);'
		. '}'
		. 'if("loading"===document.readyState){document.addEventListener("DOMContentLoaded",run);}else{run();}'
		. '})();';

	return $code;
}
