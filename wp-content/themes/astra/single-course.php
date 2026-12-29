<?php
/**
 * Course single template — 详情页专属：标题 + 难度 + 时长 + 正文
 */

defined( 'ABSPATH' ) || exit;

get_header();

?>
<main id="main" class="site-main">
	<div class="ast-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>

				<div class="course-meta">
					<?php
					$duration = get_post_meta( get_the_ID(), 'course_duration', true );
					echo '<p><strong>时长：</strong>' . ( $duration ? esc_html( $duration ) . ' 分钟' : '—' ) . '</p>';

					$difficulty = get_the_term_list( get_the_ID(), 'course_difficulty', '', '、' );
					if ( $difficulty && ! is_wp_error( $difficulty ) ) {
						echo '<p><strong>难度：</strong>' . $difficulty . '</p>';
					}
					?>
				</div>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php

get_footer();
