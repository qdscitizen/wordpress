/**
 * Editor face of wpex/helpful — shows the live PHP render (via ServerSideRender)
 * at the hooked position (end of post content) in the block editor canvas.
 */
(function (wp) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;

	registerBlockType('wpex/helpful', {
		usesContext: ['postId', 'postType'],
		edit: function (props) {
			var SSR = wp.serverSideRender;
			var ServerSideRender = SSR && (SSR.ServerSideRender || SSR.default || SSR);
			return el(ServerSideRender, {
				block: 'wpex/helpful',
				context: props.context,
			});
		},
		save: function () {
			return null;
		},
	});
})(window.wp);
