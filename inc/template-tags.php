<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'iso_pod_breadcrumbs' ) ) :
	/**
	 * Print the breadcrumb trail.
	 */
	function iso_pod_breadcrumbs() {
		$crumbs = iso_pod_get_breadcrumbs();

		if ( count( $crumbs ) < 2 ) {
			return;
		}

		$chip    = 'inline-flex min-h-10 items-center rounded border-2 border-isoright bg-white px-2 py-1 font-mono text-[11px] font-bold uppercase text-isoright hover:bg-paper md:min-h-8';
		$current = 'inline-flex min-h-10 items-center rounded border-2 border-isoright bg-isoright px-2 py-1 font-mono text-[11px] font-bold uppercase text-white md:min-h-8';
		$last    = count( $crumbs ) - 1;

		echo '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'iso-pod' ) . '" class="mb-5 flex flex-wrap items-center gap-1.5">';

		foreach ( $crumbs as $index => $crumb ) {
			$icon = '' !== $crumb['icon'] ? iso_pod_get_icon( $crumb['icon'], 'mr-1.5 text-[10px]' ) : '';

			if ( '' !== $crumb['url'] && $index !== $last ) {
				printf(
					'<a href="%1$s" class="%2$s">%3$s%4$s</a>',
					esc_url( $crumb['url'] ),
					esc_attr( $chip ),
					wp_kses_post( $icon ),
					esc_html( $crumb['label'] )
				);
			} else {
				printf(
					'<span class="%1$s"%2$s>%3$s%4$s</span>',
					esc_attr( $index === $last ? $current : $chip ),
					$index === $last ? ' aria-current="page"' : '',
					wp_kses_post( $icon ),
					esc_html( $crumb['label'] )
				);
			}

			if ( $index !== $last ) {
				echo '<span class="inline-flex items-center font-mono text-xs text-isotop" aria-hidden="true">/</span>';
			}
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'iso_pod_pagination' ) ) :
	/**
	 * Print the numbered pagination control.
	 */
	function iso_pod_pagination( $query = null ) {
		global $wp_query;

		$query = $query instanceof WP_Query ? $query : $wp_query;
		$total = (int) $query->max_num_pages;

		if ( $total < 2 ) {
			return;
		}

		$current = max( 1, (int) get_query_var( 'paged' ) );
		$items   = iso_pod_get_pagination_items( $current, $total );

		$number  = 'inline-flex h-11 w-11 items-center justify-center rounded-sharp border-2 border-isoright font-mono text-sm font-bold md:h-10 md:w-10 bg-white text-slate-900 shadow-page-num hover:bg-paper';
		$active  = 'inline-flex h-11 w-11 items-center justify-center rounded-sharp border-2 border-isoright font-mono text-sm font-bold md:h-10 md:w-10 bg-isoleft text-white shadow-page-num';
		$step    = 'inline-flex h-11 items-center gap-2 rounded-sharp px-4 text-sm font-semibold md:h-10 bg-isoleft text-white shadow-iso-btn hover:shadow-iso-btn-hover hover:[transform:translate(2px,-2px)] motion-reduce:hover:[transform:none]';
		$dimmed  = 'inline-flex h-11 items-center gap-2 rounded-sharp px-4 text-sm font-semibold md:h-10 border-2 border-slate-300 bg-white text-slate-400';

		echo '<nav aria-label="' . esc_attr__( 'Pagination', 'iso-pod' ) . '" class="mt-14 flex flex-wrap items-center justify-center gap-3">';

		if ( $current > 1 ) {
			printf(
				'<a href="%1$s" class="%2$s" aria-label="%3$s"><i class="fa-solid fa-chevron-left text-[9px]" aria-hidden="true"></i> %4$s</a>',
				esc_url( (string) get_pagenum_link( $current - 1 ) ),
				esc_attr( $step ),
				esc_attr__( 'Previous page', 'iso-pod' ),
				esc_html__( 'Prev', 'iso-pod' )
			);
		} else {
			printf(
				'<span class="%1$s" aria-disabled="true"><i class="fa-solid fa-chevron-left text-[9px]" aria-hidden="true"></i> %2$s</span>',
				esc_attr( $dimmed ),
				esc_html__( 'Prev', 'iso-pod' )
			);
		}

		foreach ( $items as $item ) {
			if ( 'gap' === $item['type'] ) {
				echo '<span class="px-1 font-mono font-bold text-isoright" aria-hidden="true">&hellip;</span>';

				continue;
			}

			if ( $item['current'] ) {
				printf(
					'<a href="%1$s" class="%2$s" aria-current="page">%3$s</a>',
					esc_url( (string) $item['url'] ),
					esc_attr( $active ),
					esc_html( number_format_i18n( $item['page'] ) )
				);

				continue;
			}

			printf(
				'<a href="%1$s" class="%2$s">%3$s</a>',
				esc_url( (string) $item['url'] ),
				esc_attr( $number ),
				esc_html( number_format_i18n( $item['page'] ) )
			);
		}

		if ( $current < $total ) {
			printf(
				'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s <i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i></a>',
				esc_url( (string) get_pagenum_link( $current + 1 ) ),
				esc_attr( $step ),
				esc_attr__( 'Next page', 'iso-pod' ),
				esc_html__( 'Next', 'iso-pod' )
			);
		} else {
			printf(
				'<span class="%1$s" aria-disabled="true">%2$s <i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i></span>',
				esc_attr( $dimmed ),
				esc_html__( 'Next', 'iso-pod' )
			);
		}

		echo '</nav>';

		printf(
			'<p class="mt-5 text-center font-mono text-xs uppercase text-slate-500">%s</p>',
			esc_html(
				sprintf(
					__( 'page %1$s of %2$s &middot; %3$s items', 'iso-pod' ),
					number_format_i18n( $current ),
					number_format_i18n( $total ),
					number_format_i18n( (int) $query->found_posts )
				)
			)
		);
	}
endif;

if ( ! function_exists( 'iso_pod_card_meta_row' ) ) :
	/**
	 * Print the views, likes and relative date row shown under a card title.
	 */
	function iso_pod_card_meta_row( $post_id ) {
		$post_id = absint( $post_id );
		?>
		<p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-xs uppercase text-slate-500">
			<span>
				<i class="fa-solid fa-eye mr-1 text-isoleft" aria-hidden="true"></i>
				<?php echo esc_html( iso_pod_format_count( iso_pod_get_views( $post_id ) ) ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'views', 'iso-pod' ); ?></span>
			</span>
			<span class="text-accleft">
				<i class="fa-solid fa-heart mr-1" aria-hidden="true"></i>
				<?php echo esc_html( iso_pod_format_count( iso_pod_get_likes( $post_id ) ) ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'likes', 'iso-pod' ); ?></span>
			</span>
			<span><?php echo esc_html( iso_pod_get_time_ago( $post_id ) ); ?></span>
		</p>
		<?php
	}
endif;

if ( ! function_exists( 'iso_pod_card_taxonomy' ) ) :
	/**
	 * Print the category badge and first tags for a card.
	 */
	function iso_pod_card_taxonomy( $post_id ) {
		$post_id  = absint( $post_id );
		$category = iso_pod_get_primary_category( $post_id );
		$tags     = iso_pod_get_limited_tags( $post_id, 2 );

		if ( ! $category && ! $tags ) {
			return;
		}

		echo '<div class="mt-2.5 flex flex-wrap items-center gap-1.5">';

		if ( $category instanceof WP_Term ) {
			printf(
				'<a href="%1$s" class="inline-flex min-h-8 items-center gap-1.5 rounded border px-2 py-1 font-mono text-[11px] font-bold uppercase md:min-h-0 md:py-0.5 %4$s">%2$s %3$s</a>',
				esc_url( (string) get_category_link( $category->term_id ) ),
				wp_kses_post( iso_pod_get_icon( iso_pod_get_term_icon( $category->term_id ), 'text-[10px]' ) ),
				esc_html( $category->name ),
				esc_attr( iso_pod_term_tint( $category->term_id, 'chip' ) )
			);
		}

		foreach ( $tags as $tag ) {
			printf(
				'<a href="%1$s" class="inline-flex min-h-8 items-center gap-1 rounded border border-isotop bg-paper px-2 py-1 font-mono text-[11px] font-bold uppercase text-isoright hover:border-isoright hover:bg-white md:min-h-0 md:py-0.5"><i class="fa-solid fa-hashtag text-[9px]" aria-hidden="true"></i> %2$s</a>',
				esc_url( (string) get_tag_link( $tag->term_id ) ),
				esc_html( $tag->name )
			);
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'iso_pod_like_button' ) ) :
	/**
	 * Print the like button.
	 */
	function iso_pod_like_button( $post_id ) {
		$post_id = absint( $post_id );
		$liked   = iso_pod_has_liked( $post_id );
		?>
		<button type="button"
			class="inline-flex min-h-11 items-center gap-2 rounded-sharp border-2 border-accright bg-white px-4 text-sm font-semibold text-accleft shadow-iso-violet-sm hover:[transform:translate(1px,-1px)] aria-pressed:bg-accleft aria-pressed:text-white motion-reduce:hover:[transform:none] md:min-h-10 ip-like<?php echo $liked ? ' is-liked' : ''; ?>"
			data-post="<?php echo esc_attr( (string) $post_id ); ?>"
			aria-pressed="<?php echo $liked ? 'true' : 'false'; ?>">
			<i class="fa-solid fa-heart" aria-hidden="true"></i>
			<span class="ip-like-count"><?php echo esc_html( iso_pod_format_count( iso_pod_get_likes( $post_id ) ) ); ?></span>
		</button>
		<?php
	}
endif;

if ( ! function_exists( 'iso_pod_single_meta' ) ) :
	/**
	 * Print the icon meta row shown under a single post title.
	 */
	function iso_pod_single_meta( $post_id ) {
		$post_id    = absint( $post_id );
		$categories = get_the_category( $post_id );
		$tags       = get_the_tags( $post_id );
		?>
		<div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-3 border-b-2 border-dashed border-b-indigo-200 pb-5 font-mono text-xs uppercase">
			<span class="inline-flex items-center gap-2 text-slate-600">
				<i class="fa-solid fa-calendar text-isoleft" aria-hidden="true"></i>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_date( '', $post_id ) ); ?></time>
			</span>

			<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
				<span class="inline-flex flex-wrap items-center gap-1.5 text-slate-600">
					<i class="fa-solid fa-folder-open text-isoleft" aria-hidden="true"></i>
					<?php foreach ( $categories as $category ) : ?>
						<a href="<?php echo esc_url( (string) get_category_link( $category->term_id ) ); ?>" class="inline-flex min-h-8 items-center gap-1.5 rounded border border-isoright bg-isoright px-2 py-1 font-mono text-[11px] font-bold text-white hover:bg-isoleft md:min-h-0 md:py-0.5">
							<?php echo wp_kses_post( iso_pod_get_icon( iso_pod_get_term_icon( $category->term_id ), 'text-[10px]' ) ); ?>
							<?php echo esc_html( $category->name ); ?>
						</a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
				<span class="inline-flex flex-wrap items-center gap-1.5 text-slate-600">
					<i class="fa-solid fa-tags text-isoleft" aria-hidden="true"></i>
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( (string) get_tag_link( $tag->term_id ) ); ?>" class="inline-flex min-h-8 items-center gap-1 rounded border border-isotop bg-paper px-2 py-1 font-mono text-[11px] font-bold text-isoright hover:border-isoright hover:bg-white md:min-h-0 md:py-0.5">
							<i class="fa-solid fa-hashtag text-[9px]" aria-hidden="true"></i> <?php echo esc_html( $tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<?php if ( iso_pod_is_gallery_mode() ) : ?>
				<span class="inline-flex items-center gap-2 text-slate-600">
					<i class="fa-solid fa-images text-isoleft" aria-hidden="true"></i>
					<?php
					$count = iso_pod_get_gallery_count( $post_id );

					printf(
						esc_html( _n( '%s photo', '%s photos', $count, 'iso-pod' ) ),
						esc_html( number_format_i18n( $count ) )
					);
					?>
				</span>
			<?php else : ?>
				<?php $duration = iso_pod_get_video_duration( $post_id ); ?>
				<?php if ( '' !== $duration ) : ?>
					<span class="inline-flex items-center gap-2 text-slate-600">
						<i class="fa-solid fa-clock text-isoleft" aria-hidden="true"></i>
						<?php echo esc_html( $duration ); ?>
					</span>
				<?php endif; ?>
			<?php endif; ?>

			<span class="inline-flex items-center gap-2 text-slate-600">
				<i class="fa-solid fa-eye text-isoleft" aria-hidden="true"></i>
				<?php
				printf(
					esc_html__( '%s views', 'iso-pod' ),
					esc_html( iso_pod_format_count( iso_pod_get_views( $post_id ) ) )
				);
				?>
			</span>

			<span class="inline-flex items-center gap-2 text-accleft">
				<i class="fa-solid fa-heart" aria-hidden="true"></i>
				<span class="ip-like-count" data-post="<?php echo esc_attr( (string) $post_id ); ?>">
					<?php echo esc_html( iso_pod_format_count( iso_pod_get_likes( $post_id ) ) ); ?>
				</span>
			</span>

			<?php if ( comments_open( $post_id ) || get_comments_number( $post_id ) ) : ?>
				<a href="#comments" class="inline-flex items-center gap-2 text-slate-600 transition-colors hover:text-isoleft">
					<i class="fa-solid fa-comments text-isoleft" aria-hidden="true"></i>
					<?php
					$comment_count = (int) get_comments_number( $post_id );

					printf(
						esc_html( _n( '%s comment', '%s comments', $comment_count, 'iso-pod' ) ),
						esc_html( number_format_i18n( $comment_count ) )
					);
					?>
				</a>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'iso_pod_comment' ) ) :
	/**
	 * Render a single comment.
	 */
	function iso_pod_comment( $comment, $args, $depth ) {
		static $moderators = [];

		$tag       = ! empty( $args['style'] ) && 'div' === $args['style'] ? 'div' : 'li';
		$author    = get_comment_author( $comment );
		$author_id = (int) $comment->user_id;
		$post_id   = (int) $comment->comment_post_ID;
		$is_author = $author_id && $author_id === (int) get_post_field( 'post_author', $post_id );

		if ( $author_id && ! isset( $moderators[ $author_id ] ) ) {
			$moderators[ $author_id ] = user_can( $author_id, 'moderate_comments' );
		}

		$is_mod = $author_id && $moderators[ $author_id ];
		?>
		<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'rounded-panel border-2 border-isoright bg-white p-4 shadow-page-num', $comment ); ?>>
			<div class="flex items-start gap-3">
				<?php if ( get_option( 'show_avatars' ) ) : ?>
					<span class="shrink-0 overflow-hidden rounded-[10px] border-2 border-isoright bg-paper shadow-page-num">
						<?php echo get_avatar( $comment, 40, '', '', [ 'class' => 'block h-10 w-10' ] ); ?>
					</span>
				<?php else : ?>
					<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] border-2 border-isoright bg-isotop font-bold text-white shadow-page-num" aria-hidden="true">
						<?php echo esc_html( strtoupper( mb_substr( $author, 0, 2 ) ) ); ?>
					</span>
				<?php endif; ?>

				<div class="min-w-0 flex-1">
					<div class="flex flex-wrap items-center gap-2">
						<span class="text-sm font-bold tracking-tight text-slate-900">
							<?php comment_author_link( $comment ); ?>
						</span>

						<?php if ( $is_author ) : ?>
							<span class="rounded bg-isoleft px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-white">
								<?php esc_html_e( 'Author', 'iso-pod' ); ?>
							</span>
						<?php elseif ( $is_mod ) : ?>
							<span class="rounded bg-accleft px-1.5 py-0.5 font-mono text-[10px] font-bold uppercase text-white">
								<?php esc_html_e( 'Moderator', 'iso-pod' ); ?>
							</span>
						<?php endif; ?>

						<a href="<?php echo esc_url( (string) get_comment_link( $comment ) ); ?>"
							class="font-mono text-[11px] uppercase text-slate-500 hover:text-isoleft">
							<time datetime="<?php echo esc_attr( get_comment_time( 'c', false, false, $comment ) ); ?>">
								<?php
								printf(
									esc_html__( '%1$s &middot; %2$s', 'iso-pod' ),
									esc_html( get_comment_date( '', $comment ) ),
									esc_html( get_comment_time( '', false, true, $comment ) )
								);
								?>
							</time>
						</a>
					</div>

					<?php if ( '0' === (string) $comment->comment_approved ) : ?>
						<p class="mt-2 font-mono text-xs font-bold uppercase text-accleft">
							<?php esc_html_e( 'Awaiting moderation', 'iso-pod' ); ?>
						</p>
					<?php endif; ?>

					<div class="ip-copy mt-2 [&>p]:!text-[15px]">
						<?php comment_text( $comment ); ?>
					</div>

					<div class="mt-3 flex items-center gap-1.5">
						<?php
						comment_reply_link(
							array_merge(
								$args,
								[
									'depth'      => $depth,
									'max_depth'  => isset( $args['max_depth'] ) ? $args['max_depth'] : 5,
									'reply_text' => '<i class="fa-solid fa-reply mr-1" aria-hidden="true"></i> ' . esc_html__( 'Reply', 'iso-pod' ),
									'before'     => '<span class="ip-reply">',
									'after'      => '</span>',
								]
							),
							$comment
						);
						?>

						<?php edit_comment_link( esc_html__( 'Edit', 'iso-pod' ), '<span class="ip-comment-edit">', '</span>' ); ?>
					</div>
				</div>
			</div>
		<?php
	}
endif;

if ( ! function_exists( 'iso_pod_term_pagination' ) ) :
	/**
	 * Print pagination for a term listing.
	 */
	function iso_pod_term_pagination( $current, $total ) {
		$current = max( 1, absint( $current ) );
		$total   = max( 1, absint( $total ) );

		if ( $total < 2 ) {
			return;
		}

		$items  = iso_pod_get_pagination_items( $current, $total );
		$number = 'inline-flex h-10 w-10 items-center justify-center rounded-sharp border-2 border-isoright bg-white font-mono text-sm font-bold text-slate-900 shadow-page-num hover:bg-paper';
		$active = 'inline-flex h-10 w-10 items-center justify-center rounded-sharp border-2 border-isoright bg-isoleft font-mono text-sm font-bold text-white shadow-page-num';

		echo '<nav aria-label="' . esc_attr__( 'Pagination', 'iso-pod' ) . '" class="mt-10 flex flex-wrap items-center justify-center gap-1.5">';

		foreach ( $items as $item ) {
			if ( 'gap' === $item['type'] ) {
				echo '<span class="px-1 font-mono font-bold text-isoright" aria-hidden="true">&hellip;</span>';

				continue;
			}

			printf(
				'<a href="%1$s" class="%2$s"%3$s>%4$s</a>',
				esc_url( (string) $item['url'] ),
				esc_attr( $item['current'] ? $active : $number ),
				$item['current'] ? ' aria-current="page"' : '',
				esc_html( number_format_i18n( $item['page'] ) )
			);
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'iso_pod_month_calendar' ) ) :
	function iso_pod_month_calendar( $year, $month ) {
		if ( $year < 1 || $month < 1 || $month > 12 ) {
			return;
		}

		$days_with_posts = [];
		$posts           = get_posts(
			[
				'post_type'        => 'post',
				'post_status'      => 'publish',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => false,
				'date_query'       => [
					[
						'year'  => $year,
						'month' => $month,
					],
				],
			]
		);

		foreach ( $posts as $post_id ) {
			$days_with_posts[ (int) get_the_date( 'j', $post_id ) ] = true;
		}

		$first       = mktime( 0, 0, 0, $month, 1, $year );
		$days        = (int) gmdate( 't', $first );
		$start_of_wk = (int) get_option( 'start_of_week', 1 );
		$offset      = ( (int) gmdate( 'w', $first ) - $start_of_wk + 7 ) % 7;

		global $wp_locale;
		$labels = [];

		for ( $i = 0; $i < 7; $i++ ) {
			$labels[] = $wp_locale->get_weekday_initial( $wp_locale->get_weekday( ( $i + $start_of_wk ) % 7 ) );
		}

		$cell = 'inline-flex h-9 w-9 items-center justify-center rounded-[8px] font-mono text-[13px]';
		?>
		<p class="mb-2 font-mono text-xs font-bold uppercase text-white/80"><?php echo esc_html( date_i18n( 'M Y', $first ) ); ?></p>
		<div class="grid grid-cols-7 gap-1.5">
			<?php foreach ( $labels as $label ) : ?>
				<span class="<?php echo esc_attr( $cell ); ?> text-white/70" aria-hidden="true"><?php echo esc_html( $label ); ?></span>
			<?php endforeach; ?>
			<?php for ( $i = 0; $i < $offset; $i++ ) : ?>
				<span aria-hidden="true"></span>
			<?php endfor; ?>
			<?php for ( $day = 1; $day <= $days; $day++ ) : ?>
				<?php if ( isset( $days_with_posts[ $day ] ) ) : ?>
					<a href="<?php echo esc_url( get_day_link( $year, $month, $day ) ); ?>" class="<?php echo esc_attr( $cell ); ?> bg-white font-bold text-isoright shadow-page-num hover:[transform:translate(1px,-1px)] motion-reduce:hover:[transform:none]"><span class="screen-reader-text"><?php echo esc_html( date_i18n( get_option( 'date_format' ), mktime( 0, 0, 0, $month, $day, $year ) ) ); ?></span><span aria-hidden="true"><?php echo esc_html( $day ); ?></span></a>
				<?php else : ?>
					<span class="<?php echo esc_attr( $cell ); ?> text-white/60" aria-hidden="true"><?php echo esc_html( $day ); ?></span>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
		<?php
	}
endif;
