<?php
/**
 * Plugin Name: Course CPT
 * Description: 课程自定义类型 — 名称用标题、描述用正文、时长存 meta、难度存 taxonomy
 * Version: 1.0.0
 * Text Domain: course-cpt
 */

defined( 'ABSPATH' ) || exit;

// ── 注册 course 类型：名称=标题，描述=正文 ──
function course_cpt_register_post_type() {
	register_post_type( 'course', array(
		'labels'       => array(
			'name'          => '课程',
			'singular_name' => '课程',
			'add_new_item'  => '新建课程',
			'edit_item'     => '编辑课程',
		),
		'public'       => true,
		'has_archive'  => true,              // 有列表页 /course/
		'rewrite'      => array( 'slug' => 'course' ),
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor' ),
		'show_in_rest' => true,              // 块编辑器 + REST 可用
	) );
}
add_action( 'init', 'course_cpt_register_post_type' );

// ── 注册难度 taxonomy：入门/进阶/高级，可筛选归档 ──
function course_cpt_register_taxonomy() {
	register_taxonomy( 'course_difficulty', 'course', array(
		'labels'            => array(
			'name'          => '难度',
			'singular_name' => '难度',
		),
		'hierarchical'      => false,        // 平铺标签式，难度没有父子
		'show_admin_column' => true,        // 课程列表页直接显示"难度"列
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'difficulty' ),   // 归档页 /difficulty/入门/
	) );
}
add_action( 'init', 'course_cpt_register_taxonomy' );

// ── 课程时长 meta：编辑侧栏输入框 ──
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'course_duration_box', '课程时长（分钟）', function ( $post ) {
		$value = get_post_meta( $post->ID, 'course_duration', true );
		wp_nonce_field( 'course_duration_save', 'course_duration_nonce' );
		echo '<input type="number" min="0" name="course_duration" value="' . esc_attr( $value ) . '" style="width:100%">';
	}, 'course', 'side' );
} );

add_action( 'save_post_course', function ( $post_id ) {
	if ( ! isset( $_POST['course_duration_nonce'] )
		|| ! wp_verify_nonce( $_POST['course_duration_nonce'], 'course_duration_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['course_duration'] ) ) {
		update_post_meta( $post_id, 'course_duration', absint( $_POST['course_duration'] ) );
	}
} );

// ── 课程列表页加"时长"列 ──
add_filter( 'manage_course_posts_columns', function ( $columns ) {
	$columns['course_duration'] = '时长（分钟）';
	return $columns;
} );

add_action( 'manage_course_posts_custom_column', function ( $column, $post_id ) {
	if ( 'course_duration' !== $column ) {
		return;
	}
	$value = get_post_meta( $post_id, 'course_duration', true );
	echo $value ? esc_html( $value ) : '—';
}, 10, 2 );

// ── 让编辑器也显示 hooked blocks（WP 7.0 REST 白名单默认只有 post/page/wp_block/wp_navigation）──
add_filter( 'rest_block_hooks_post_types', function ( $post_types ) {
	$post_types[] = 'course';
	return $post_types;
} );

// ── 启停时刷新 rewrite 规则，否则 /course/ 404 ──
register_activation_hook( __FILE__, function () {
	course_cpt_register_post_type();
	course_cpt_register_taxonomy();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
