<?php
// Social media icons. A network shows only when its full address is filled in under "social" in content/site.json.
$networks = array(
	'facebook'  => array( 'Facebook', 'M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.5V11H7v4h2.500v8h4v-8h3l.7-4h-3.700V9c0-.6.4-1 .5-1z' ),
	'instagram' => array( 'Instagram', 'M7.500 2h9A5.500 5.500 0 0 1 22 7.500v9a5.500 5.500 0 0 1-5.500 5.500h-9A5.500 5.500 0 0 1 2 16.500v-9A5.500 5.500 0 0 1 7.500 2zm0 2A3.500 3.500 0 0 0 4 7.500v9A3.500 3.500 0 0 0 7.500 20h9a3.500 3.500 0 0 0 3.500-3.500v-9A3.500 3.500 0 0 0 16.500 4zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.300-3.500a1.200 1.200 0 1 1 0 2.400 1.200 1.200 0 0 1 0-2.400z' ),
	'x'         => array( 'X', 'M18.900 2H22l-7 8 8.200 12h-6.400l-5-7.200L6 22H2.900l7.500-8.600L2.500 2H9l4.500 6.500zm-1.100 18h1.700L8 3.800H6.200z' ),
	'youtube'   => array( 'YouTube', 'M5 4.500h14a4 4 0 0 1 4 4v7a4 4 0 0 1-4 4H5a4 4 0 0 1-4-4v-7a4 4 0 0 1 4-4zm4.800 4v7l6-3.500z' ),
	'linkedin'  => array( 'LinkedIn', 'M3 9h4v12H3zM5 3a2.200 2.200 0 1 1 0 4.400A2.200 2.200 0 0 1 5 3zm4.500 6h3.800v1.700c.7-1.200 2-2 3.700-2 3 0 4.500 1.900 4.500 5.200V21h-4v-6.500c0-1.500-.6-2.400-1.900-2.400-1.400 0-2.100 1-2.100 2.500V21h-4z' ),
	'tiktok'    => array( 'TikTok', 'M12.600 2H16c.3 2.500 1.700 4.100 4 4.300v3.500c-1.500 0-2.800-.4-4-1.200v7A6.200 6.200 0 1 1 10.700 9.500V13a2.700 2.700 0 1 0 1.900 2.600z' ),
);
$links    = array_filter( array_intersect_key( $site['social'] ?? array(), $networks ), fn( $url ) => str_starts_with( $url, 'https://' ) );
?>
<?php if ( $links ) : ?>
	<ul class="social" aria-label="Follow us">
		<?php foreach ( $links as $key => $url ) : ?>
			<li><a href="<?= e( $url ) ?>" target="_blank" rel="noopener" aria-label="<?= e( $networks[ $key ][0] ) ?> (opens in a new tab)"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="<?= e( $networks[ $key ][1] ) ?>"/></svg></a></li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
