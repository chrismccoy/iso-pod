<?php
/**
 * Comments area.
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$iso_pod_count = (int) get_comments_number();
$iso_pod_user  = wp_get_current_user();

?>
<section id="comments" aria-labelledby="ip-comments-heading" class="mt-12">

	<h2 id="ip-comments-heading" class="ip-eyebrow mb-6 text-lg font-bold tracking-tight text-slate-900">
		<?php esc_html_e( 'Comments', 'iso-pod' ); ?>
		<span class="rounded bg-paper px-2 font-mono text-sm text-isoright"><?php echo esc_html( number_format_i18n( $iso_pod_count ) ); ?></span>
	</h2>

	<?php if ( comments_open() ) : ?>
		<?php
		$iso_pod_consent   = empty( $_COOKIE[ 'comment_author_' . COOKIEHASH ] ) ? '' : ' checked="checked"';
		$iso_pod_commenter = wp_get_current_commenter();

		$iso_pod_fields = [
			'author' => sprintf(
				'<div><label for="author" class="mb-1.5 block font-mono text-xs font-bold uppercase text-isoright">%1$s</label><input id="author" name="author" type="text" class="w-full rounded-sharp border-2 border-isoright bg-paper px-3 py-2.5 font-[family-name:inherit] text-slate-900 outline-none placeholder:text-slate-500 focus:bg-white" value="%2$s" required></div>',
				esc_html__( 'Name *', 'iso-pod' ),
				esc_attr( $iso_pod_commenter['comment_author'] )
			),
			'email'  => sprintf(
				'<div><label for="email" class="mb-1.5 block font-mono text-xs font-bold uppercase text-isoright">%1$s</label><input id="email" name="email" type="email" class="w-full rounded-sharp border-2 border-isoright bg-paper px-3 py-2.5 font-[family-name:inherit] text-slate-900 outline-none placeholder:text-slate-500 focus:bg-white" value="%2$s" required></div>',
				esc_html__( 'Email *', 'iso-pod' ),
				esc_attr( $iso_pod_commenter['comment_author_email'] )
			),
			'url'    => sprintf(
				'<div><label for="url" class="mb-1.5 block font-mono text-xs font-bold uppercase text-isoright">%1$s</label><input id="url" name="url" type="url" class="w-full rounded-sharp border-2 border-isoright bg-paper px-3 py-2.5 font-[family-name:inherit] text-slate-900 outline-none placeholder:text-slate-500 focus:bg-white" value="%2$s" placeholder="https://"></div>',
				esc_html__( 'Website', 'iso-pod' ),
				esc_attr( $iso_pod_commenter['comment_author_url'] )
			),
			'cookies' => sprintf(
				'<label class="mt-4 inline-flex items-center gap-2 text-sm text-slate-600"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="rounded border-2 border-isoright"%1$s> %2$s</label>',
				$iso_pod_consent,
				esc_html__( 'Save my name, email and site in this browser', 'iso-pod' )
			),
		];

		comment_form(
			[
				'class_form'           => 'ip-comment-form mt-4 grid gap-4 rounded-panel border-2 border-isoright bg-white p-5 shadow-iso-card sm:grid-cols-2 sm:[&>*]:col-span-2 sm:[&>div:has(#author)]:col-span-1 sm:[&>div:has(#email)]:col-span-1',
				'class_submit'         => 'inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-sharp bg-isoleft px-5 text-sm font-semibold text-white shadow-iso-btn hover:shadow-iso-btn-hover hover:[transform:translate(2px,-2px)] disabled:opacity-60 motion-reduce:hover:[transform:none] sm:w-auto md:min-h-10',
				'title_reply'          => '',
				'title_reply_before'   => '<h3 class="screen-reader-text">',
				'title_reply_after'    => '</h3>',
				'label_submit'         => esc_html__( 'Post comment', 'iso-pod' ),
				'comment_notes_before' => sprintf(
					'<div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-dashed border-b-indigo-200 pb-3"><p class="font-mono text-xs uppercase text-slate-500"><i class="fa-solid fa-user-slash mr-1.5 text-isoleft" aria-hidden="true"></i>%1$s</p><a href="%2$s" class="inline-flex min-h-10 items-center font-mono text-xs font-bold uppercase text-isoleft hover:text-isoright md:min-h-0"><i class="fa-solid fa-right-to-bracket mr-1" aria-hidden="true"></i>%3$s</a></div>',
					esc_html__( 'Commenting as guest', 'iso-pod' ),
					esc_url( wp_login_url( get_permalink() ) ),
					esc_html__( 'Log in', 'iso-pod' )
				),
				'comment_notes_after'  => sprintf(
					'<p class="font-mono text-xs text-slate-500">%s</p>',
					esc_html__( 'Your email is never published.', 'iso-pod' )
				),
				'logged_in_as'         => sprintf(
					'<div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-dashed border-b-indigo-200 pb-3"><p class="inline-flex items-center gap-2 text-sm text-slate-600"><span class="flex h-8 w-8 items-center justify-center rounded-[8px] border-2 border-isoright bg-isotop font-mono text-xs font-bold text-white" aria-hidden="true">%1$s</span>%2$s <a href="%3$s" class="font-bold text-slate-900 hover:text-isoleft">%4$s</a></p><a href="%5$s" class="inline-flex min-h-10 items-center font-mono text-xs font-bold uppercase text-accleft hover:text-accright md:min-h-0"><i class="fa-solid fa-right-from-bracket mr-1" aria-hidden="true"></i>%6$s</a></div>',
					esc_html( strtoupper( mb_substr( (string) $iso_pod_user->display_name, 0, 2 ) ) ),
					esc_html__( 'Logged in as', 'iso-pod' ),
					esc_url( get_edit_user_link() ),
					esc_html( (string) $iso_pod_user->display_name ),
					esc_url( wp_logout_url( get_permalink() ) ),
					esc_html__( 'Log out', 'iso-pod' )
				),
				'fields'               => $iso_pod_fields,
				'comment_field'        => sprintf(
					'<div><label for="comment" class="mb-1.5 block font-mono text-xs font-bold uppercase text-isoright">%1$s</label><textarea id="comment" name="comment" rows="4" class="w-full rounded-sharp border-2 border-isoright bg-paper px-3 py-2.5 font-[family-name:inherit] text-slate-900 outline-none placeholder:text-slate-500 focus:bg-white" placeholder="%2$s" required></textarea></div>',
					esc_html__( 'Comment', 'iso-pod' ),
					esc_attr__( 'Say something&hellip;', 'iso-pod' )
				),
				'submit_button'        => '<button type="submit" name="%1$s" id="%2$s" class="%3$s">' . esc_html__( 'Post comment', 'iso-pod' ) . '</button>',
				'submit_field'         => '<div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2"><p class="ip-comment-status font-mono text-xs text-slate-600" role="status" aria-live="polite"></p>%1$s %2$s</div>',
			]
		);
		?>
	<?php elseif ( $iso_pod_count ) : ?>
		<p class="rounded-panel border-2 border-isoright bg-white p-4 text-sm text-slate-600 shadow-page-num">
			<?php esc_html_e( 'Comments are closed for this post.', 'iso-pod' ); ?>
		</p>
	<?php endif; ?>

	<?php if ( have_comments() ) : ?>
		<?php
		$iso_pod_authors = [];

		foreach ( (array) $GLOBALS['wp_query']->comments as $iso_pod_thread_comment ) {
			if ( ! empty( $iso_pod_thread_comment->user_id ) ) {
				$iso_pod_authors[] = (int) $iso_pod_thread_comment->user_id;
			}
		}

		if ( $iso_pod_authors ) {
			cache_users( array_values( array_unique( $iso_pod_authors ) ) );
		}
		?>

		<ol class="ip-comment-list mt-6 space-y-4">
			<?php
			wp_list_comments(
				[
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 36,
					'callback'    => 'iso_pod_comment',
				]
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			[
				'class'              => 'ip-comment-pages mt-6 flex flex-wrap items-center justify-center gap-2',
				'aria_label'         => esc_attr__( 'Comment pagination', 'iso-pod' ),
				'prev_text'          => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>',
				'next_text'          => '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
				'screen_reader_text' => esc_html__( 'Comment navigation', 'iso-pod' ),
			]
		);
		?>
	<?php endif; ?>
</section>
