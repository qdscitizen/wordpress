<?php
/**
 * 临时实验插件（演示完删除）：把 duration 字段登记进 REST 发货清单
 * 只做一件事：register_post_meta + show_in_rest => true
 */
add_action( 'init', function () {
    register_post_meta( 'post', 'duration', array(
        'show_in_rest'      => true,   // GET 响应里出现这个字段；POST 保存时也认它
        'type'              => 'integer',
        'single'            => true,
        'sanitize_callback' => 'absint',
    ) );
} );
