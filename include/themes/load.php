<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/*
 * 外部文件加载
 * */
function nicen_theme_load_source() {


	$root = get_template_directory(); //主题路径
	$url  = get_cdn_uri();//主题url

	/*
	 * 底部推荐区域
	 *
	 * CSS 同步加载（18 KB，避免推荐区布局跳动），JS 按需：
	 * 文章页的推荐区在首屏之外，321 KB 的 swiper-bundle 交给
	 * nicen_theme_swiper_lazy_loader() 等它进入视口再拉。
	 * 首页的轮播首屏可见，保持同步加载。
	 *
	 * JS 部分写在 main 入队之后：wp_add_inline_script() 依赖已注册的 handle。
	 * */
	if ( is_active_sidebar( 'content_down' ) ) {
		wp_enqueue_style( 'swiper-styles', $url . '/assets/theme/swiper-bundle.css', array(), filemtime( $root . '/assets/theme/swiper-bundle.css' ) );
	}


	/*主题的JS*/
	wp_enqueue_script( 'jquery' );

	/* 内联的js */
	wp_add_inline_script( "jquery", 'window.$ = jQuery;', 'after' );

	wp_enqueue_script( 'enquire', $url . '/assets/theme/enquire.js', false );


	wp_enqueue_script( 'main-sub', $url . '/common/inline/main.js', array(), filemtime( $root . '/common/inline/main.js' ), false );

	wp_enqueue_script( 'main', $url . '/common/main.js', array(), filemtime( $root . '/common/main.js' ), false );

	/* 推荐区轮播的 JS：首页同步，其余页面按需 */
	if ( is_home() || is_front_page() ) {
		wp_enqueue_script( 'swiper', $url . '/assets/theme/swiper-bundle.js', array(), filemtime( $root . '/assets/theme/swiper-bundle.js' ), false );
	} elseif ( nicen_theme_has_swiper() ) {
		wp_add_inline_script(
			'main',
			nicen_theme_swiper_lazy_loader(
				$url . '/assets/theme/swiper-bundle.js',
				$url . '/common/inline/swiper.js'
			),
			'after'
		);
	}


	/*主题的style.css*/
	wp_enqueue_style( 'main-styles', $url . '/style.css', array(), filemtime( $root . '/style.css' ) );

	/*
	 * 去除无用的css
	 * */
	wp_dequeue_style( 'wp-block-library' );


	/*
	 * 文章页脚本
	 *
	 * monitor.js 里既有「左侧阅读目录」也有「点赞/点踩」的事件绑定，所以不能再用
	 * document_single_show_catalog 决定是否加载——关掉目录（例如改由 Markdown 插件
	 * 输出 TOC）后，点赞就没人绑事件了。没有目录 HTML 时相关选择器匹配不到，逻辑自然跳过。
	 *
	 * 推荐区的 swiper 初始化脚本由 nicen_theme_swiper_lazy_loader() 在 bundle 之后
	 * 自行加载，这里不再单独 enqueue（否则 Swiper 未定义时会报错）。
	 * */
	if ( is_single() ) {
		wp_enqueue_script( 'main-monitor', $url . '/common/inline/monitor.js', array(), filemtime( $root . '/common/inline/monitor.js' ), false );
	}


	if ( is_home() ) {
		if ( nicen_theme_config( "document_show_left_nav", false ) ) {
			wp_enqueue_script( 'main-monitor', $url . '/common/inline/monitor.js', array(), filemtime( $root . '/common/inline/monitor.js' ), false );
		}
	}
	if ( is_category() || is_tag() || is_search() ) {
		if ( nicen_theme_config( "document_show_else_left_nav", false ) ) {
			wp_enqueue_script( 'main-monitor', $url . '/common/inline/monitor.js', array(), filemtime( $root . '/common/inline/monitor.js' ), false );
		}
	}
	/*
	 * 文章和页面加载的资源
	 * */
	if ( is_single() || is_page() ) {

		wp_enqueue_script( 'viewerjs', $url . '/common/viewer/viewer.min.js', array(), filemtime( $root . '/common/viewer/viewer.min.js' ), false );

		/*
		 * 代码高亮：可在 主题选项 → 文章设置 里关闭（例如 Markdown 插件已自带 Prism）
		 * 未设置时按开启处理（老站升级后行为不变）
		 * */
		if ( '0' !== (string) nicen_theme_config( 'document_enable_prism', false ) ) {
			wp_enqueue_script( 'prism', $url . '/common/prism/prism.js', array(), filemtime( $root . '/common/prism/prism.js' ), array( 'strategy' => 'defer' ) );
			wp_enqueue_style( 'prism', $url . '/common/prism/prism.css', array(), filemtime( $root . '/common/prism/prism.css' ) );
			wp_enqueue_style( 'prism-dark', $url . '/common/prism/prism.dark.css', array(), filemtime( $root . '/common/prism/prism.dark.css' ) );
		}

		wp_enqueue_style( 'viewercss', $url . '/common/viewer/viewer.min.css', array(), filemtime( $root . '/common/viewer/viewer.min.css' ) );

		/* 文章页签短代码（[tabs]）的切换逻辑 */
		wp_enqueue_script( 'theme-tabs', $url . '/common/inline/tabs.js', array(), filemtime( $root . '/common/inline/tabs.js' ), false );

		/* 文章操作流程步骤条（[steps]）的展开 / 收起逻辑 */
		wp_enqueue_script( 'theme-steps', $url . '/common/inline/steps.js', array(), filemtime( $root . '/common/inline/steps.js' ), false );

		/*
		 * 相册短代码（[album]）依赖 Swiper
		 * 只在文章内容确实包含相册时加载，避免全站引入轮播库
		 * */
		global $post;

		if ( $post && has_shortcode( $post->post_content, 'album' ) ) {
			wp_enqueue_style( 'album-swiper', $url . '/assets/theme/swiper-bundle.css', array(), filemtime( $root . '/assets/theme/swiper-bundle.css' ) );
			wp_enqueue_script( 'album-swiper', $url . '/assets/theme/swiper-bundle.js', array(), filemtime( $root . '/assets/theme/swiper-bundle.js' ), true );
			wp_enqueue_script( 'theme-album', $url . '/common/inline/album.js', array( 'album-swiper', 'viewerjs' ), filemtime( $root . '/common/inline/album.js' ), true );
		}

	}


	/*
	 * 主页轮播相关资源加载
	 * */
	if ( is_home() ) {
		wp_enqueue_style( 'swiper_self', $url . '/common/swiper/swiper.css', array(), filemtime( $root . '/common/swiper/swiper.css' ) );
		wp_enqueue_script( 'swiper_self', $url . '/common/swiper/swiper.js', array(), filemtime( $root . '/common/swiper/swiper.js' ), true );
		/*
		 * 内联的js代码
		 * */
		wp_add_inline_script( "main", 'const DYNAMIC=' . wp_json_encode( (string) nicen_theme_config( 'document_dynamic', false ) ) . ';const IN_HOME=true;', 'before' );

	} else {
		wp_add_inline_script( "main", 'const DYNAMIC=false;const IN_HOME=false;', 'before' );
	}


	/*
	 * 文章ID
	 * */
	if ( is_singular() ) {

		wp_enqueue_script( 'main-emoji', $url . '/common/inline/emoji.js', array(), filemtime( $root . '/common/inline/emoji.js' ), false );

		/*
		 * 内联的js
		 *
		 * _ts 用客户端时间：原来的 time() 让每个请求的 HTML 都不同，
		 * 整页缓存/预渲染拿不到稳定的内容；view.js 只用它算停留时长。
		 * */
		wp_add_inline_script(
			'main-sub',
			'window._ts=Math.floor(Date.now()/1000);window.Current=' . wp_json_encode( (string) get_the_ID() ) . ';',
			'before'
		);

		/* 阅读数同步和提交 */
		wp_enqueue_script( 'single-view', $url . '/common/inline/view.js', [ 'main-sub' ], filemtime( $root . '/common/inline/view.js' ), false );


	} else {
		wp_enqueue_script( 'main-index', $url . '/common/inline/index.js', array( 'main' ), filemtime( $root . '/common/inline/index.js' ), false );
		/*
		 * 内联的js代码
		 * */
		wp_add_inline_script( "main-index", 'const Auto_load_index=' . wp_json_encode( (string) nicen_theme_config( 'document_paginate_auto_load_index', false ) ) . ';const Auto_load_else=' . wp_json_encode( (string) nicen_theme_config( 'document_paginate_auto_load_else', false ) ) . ';', 'before' );

	}

	/*
	 * 内联的js
	 *
	 * 用 wp_json_encode() 输出，不再用正则去空白压缩：
	 * 原写法会把值里的空格一起删掉，配置一旦含空格就会坏。
	 * */
	wp_add_inline_script(
		'main-sub',
		'window.ROOT=' . wp_json_encode( $url ) . ';window.HOME=' . wp_json_encode( home_url() ) . ';',
		'before'
	);

	/*
	 * 内联的css
	 * */
	wp_add_inline_style( "main-styles", vsprintf( '.personal{--theme-color:%s;--theme-header-bg-color:%s;--theme-header-font-color:%s;--theme-sub-menu-bg-color:%s;--theme-sub-menu-font-color:%s;--theme-header-border-color:%s;--theme-header-shadow-color:%s;--theme-footer-bg-color: %s;--theme-footer-font-color: %s;--theme-bg-color: %s;}',
		[
			nicen_theme_config( 'document_theme_color', false ),
			nicen_theme_config( 'document_header_bg_color', false ),
			nicen_theme_config( 'document_header_font_color', false ),
			nicen_theme_config( 'document_sub_menu_bg_color', false ),
			nicen_theme_config( 'document_sub_menu_font_color', false ),
			nicen_theme_config( 'document_header_border_color', false ),
			nicen_theme_config( 'document_header_shadow_color', false ),
			nicen_theme_config( 'document_footer_bg_color', false ),
			nicen_theme_config( 'document_footer_font_color', false ),
			nicen_theme_config( 'document_theme_bg_color', false )
		] ) );


	/*
	 * 动态加载页面资源
	 *
	 */

	$template = get_page_template_slug( get_queried_object_id() );
	foreach ( PAGES as $key => $value ) {

		/*
		 * 判断当前页面是不是指定的模板
		 * */
		if ( strpos( $template, $value['template'] ) === false ) {
			continue;
		}

		/*
		 * 是否有样式依赖
		 * */
		if ( isset( $value['dependent']['styles'] ) ) {

			foreach ( $value['dependent']['styles'] as $style ) {

				/*
				 * 如果不是外部文件
				 * */
				if ( strpos( $style, 'http' ) === false ) {
					$ver = filemtime( $root . $style );
					wp_enqueue_style( $key, $url . $style, array(), $ver );
				} else {
					wp_enqueue_style( $key, $style, array() );
				}
			}
		}

		/*
		 * 是否有脚本依赖
		 * */
		if ( isset( $value['dependent']['scripts'] ) ) {
			foreach ( $value['dependent']['scripts'] as $script ) {

				/*
				 * 如果不是外部文件
				 * */
				if ( strpos( $script, 'http' ) === false ) {
					$ver = filemtime( $root . $script );
					wp_enqueue_script( $key, $url . $script, array(), $ver );
				} else {
					wp_enqueue_script( $key, $script, array() );
				}
			}
		}
	}

}

/*
 * 前台加载样式和脚本
 * */
add_action( 'wp_enqueue_scripts', 'nicen_theme_load_source' ); //加载前台资源文件


/*
 * 输出前端 AJAX 配置（在所有业务脚本之前，wp_head 早期执行）。
 * 使用 wp_add_inline_script 依赖具体句柄在缓存环境下可能丢数据，
 * 这里直接输出一段内联脚本，保证 view.js / monitor.js 总能拿到配置。
 */
function nicen_theme_print_ajax_config() {
	// 注意：不要在此下发 nonce。整页静态缓存会把内联脚本连同 nonce 一起冻结，
	// 缓存文件被复用给登录用户时（uid / session token 不同）校验必然失败。
	// 公开计数接口改用同源校验 + 频控，见 include/response/response.php。
	$config = array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
	);
	echo '<script>window.nicenTheme=' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';</script>' . "\n";
}
add_action( 'wp_head', 'nicen_theme_print_ajax_config', 1 );


