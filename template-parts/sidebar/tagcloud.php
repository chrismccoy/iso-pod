<?php
/**
 * Sidebar tag cloud.
 */

defined( 'ABSPATH' ) || exit;

$iso_pod_tags = iso_pod_tag_cloud();

if ( ! $iso_pod_tags ) {
	return;
}

?>
<h2 class="mx-3 mb-3 mt-6 border-b-2 border-dashed border-b-indigo-200 pb-2 font-mono text-xs font-bold uppercase text-isoright">
	<i class="fa-solid fa-tags mr-2" aria-hidden="true"></i>	<?php esc_html_e( 'Tag cloud', 'iso-pod' ); ?>
</h2>

<nav aria-label="<?php esc_attr_e( 'Tags', 'iso-pod' ); ?>" class="flex flex-wrap items-center gap-1.5 px-3 pb-2">
	<?php foreach ( $iso_pod_tags as $iso_pod_index => $iso_pod_tag ) : ?>
		<?php
		$iso_pod_tag_styles = [
			'border-isotop bg-paper text-isoright',
			'border-isoright bg-isoleft text-white',
			'border-lilac-line bg-lilac text-accright',
			'border-accright bg-accleft text-white',
		];
		$iso_pod_tag_now    = isset( $iso_pod_tag['id'] ) && is_tag( $iso_pod_tag['id'] );
		?>
		<a href="<?php echo esc_url( $iso_pod_tag['url'] ); ?>"<?php echo $iso_pod_tag_now ? ' aria-current="page"' : ''; ?>
			class="inline-flex min-h-8 items-center gap-1 rounded border px-2 py-1 font-mono text-[11px] font-bold uppercase hover:[transform:translate(1px,-1px)] hover:shadow-page-num motion-reduce:hover:[transform:none] aria-[current=page]:outline aria-[current=page]:outline-2 aria-[current=page]:outline-offset-2 aria-[current=page]:outline-accleft md:min-h-0 md:py-0.5 <?php echo esc_attr( $iso_pod_tag_styles[ $iso_pod_index % 4 ] ); ?>">
			<i class="fa-solid fa-hashtag text-[9px]" aria-hidden="true"></i><?php echo esc_html( $iso_pod_tag['name'] ); ?>
		</a>
	<?php endforeach; ?>
</nav>
