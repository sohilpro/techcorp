<?php $uid = wp_unique_id( 'search-' ); ?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>">جستجو</label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="جستجو در سایت…">
	<button type="submit" aria-label="جستجو"><?php echo tc_icon( 'search', 20 ); // phpcs:ignore ?></button>
</form>