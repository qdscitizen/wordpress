/* 课程时长面板 — createElement 写法，免构建。
   依赖的五个包由 PHP 侧 wp_enqueue_script 依赖数组保证先加载。 */
( function () {
	var el = wp.element.createElement;
	var registerPlugin = wp.plugins.registerPlugin;
	var PluginDocumentSettingPanel = wp.editPost.PluginDocumentSettingPanel;
	var TextControl = wp.components.TextControl;
	var useEntityProp = wp.coreData.useEntityProp;

	function DurationPanel() {
		// 读：编辑器打开时 REST GET 已把 meta 装进内存 store，之后读值零请求
		// 写：只改内存并标脏，点「保存」时随 title/content 打包成一个 PUT 发出
		var pair = useEntityProp( 'postType', 'course', 'meta', 'course_duration' );
		var duration = pair[ 0 ];
		var setDuration = pair[ 1 ];

		return el(
			PluginDocumentSettingPanel,
			{ title: '课程时长' },
			el( TextControl, {
				type: 'number',
				value: duration,
				onChange: function ( value ) {
					setDuration( parseInt( value, 10 ) || 0 );
				},
			} )
		);
	}

	registerPlugin( 'course-duration-panel', { render: DurationPanel } );
} )();
