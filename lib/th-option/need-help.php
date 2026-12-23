<div class="theme_link">
    <h3><?php _e('Contact Support','zita'); ?></h3>
    <p><?php _e('If you need any help you can contact to our support team','zita'); ?></p>
    <p>
    <a target="_blank" href="https://themehunk.com/contact-us/"><?php _e('Need help ?','zita'); ?></a>
    </p>
</div>

<div class="theme_link">
    <h3><?php _e('Share','zita'); ?></h3>
    <p> <?php _e('Love using this theme? Spread the word and let the world know you’ve crafted an awesome website for your store! Share your experience and showcase your stunning online presence to inspire others.','zita');?></p> 

    <?php
	$zita_tweet = add_query_arg(
		array(
			'url'  => rawurlencode( 'https://themehunk.com/zita-pro-wordpress-theme/' ),
			/* translators: %s: site address */
			'text' => rawurlencode( sprintf( __( "As a proud user of this amazing multipurpose theme, I'm excited to share how it's transformed my website! %s It's super versatile and easy to customize. Check out Zita by @ThemeHunk #WooCommerce #WordPress", 'zita' ), home_url() ) ),
		),
		'https://twitter.com/intent/tweet'
	);
	?>
    <a href="<?php echo esc_url( $zita_tweet ); ?>" target="_blank" rel="external noreferrer noopener" class="x-gropup is-link">
        <span class="x-image"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/lib/th-option/assets/images/x.png" alt="" /></span>
        <span><?php _e(' Click to Tweet','zita'); ?></span></a>
</div>

<div class="theme_link">
    <h3><?php _e('Create a child theme','zita'); ?></h3>
    <p><?php _e("Before modifying theme core files. You should create child theme to make those changes update proof. Please follow this link to create child theme.",'zita'); ?></p>
    <p>
    <a target="_blank" href="https://themehunk.com/docs/how-to-create-a-child-theme-using-themehunk-themes/">
        <?php _e('Create Child Theme','zita'); ?></a>
    </p>
</div>


<div class="theme_link">

    <h3><?php _e('Documentation','zita'); ?></h3>
    <p><?php _e('Our WordPress Theme is well documented, you can go with our documentation and learn to customize Zita.','zita'); ?></p>
    <p><a target="_blank" href="https://wpzita.com/docs-cate/zita/"><?php _e(' Go to docs','zita'); ?></a></p>
    
</div>
