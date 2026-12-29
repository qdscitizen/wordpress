<?php
/**
 * Plugin Name: Course Duration Panel
 * Description: 在课程编辑器右侧加「课程时长」面板，读写 course_duration meta。前台 single-course.php 模板直接消费这个 meta，改完即见效。
 * Version:     1.0.0
 * Author:      sunchongzhou
 */

defined( 'ABSPATH' ) || exit;

// REST 暴露 course_duration meta。没这段，useEntityProp 读回来是 undefined，改了保存也会被 REST 丢弃。
add_action( 'init', function () {
	register_post_meta( 'course', 'course_duration', array(
		'type'              => 'integer',
		'single'            => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'absint',
	) );
} );

// 只在块编辑器加载面板 JS，前台零加载
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script(
		'course-duration-panel',
		plugins_url( 'edit.js', __FILE__ ),
		array( 'wp-plugins', 'wp-edit-post', 'wp-core-data', 'wp-components', 'wp-element' ),
		'1.0.0',
		true
	);
} );
