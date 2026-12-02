<section class="contact_form-section pt-24 pb-24 bg-darker-green">
    <div class="container grid grid-cols-1 lg:grid-cols-4 gap-0 lg:gap-4 lg:mx-auto">
        <div class="col-span-1"></div>
        <div class="col-span-1 px-8 lg:px-0 lg:col-span-2 section-form">
            <?php $kontakt_form = get_field( 'contact_form_shortcode' );?>
			<?php echo do_shortcode( $kontakt_form ); ?>
        </div>
        <div class="col-span-1"></div>
    </div>
</section>

<section class="contact_map-section">
<?php 
$location = get_field('map');
if( $location ): ?>
    <?php // The map is only loaded with Cookiebot consent or after a click (GDPR), see assets/js/google-maps.js. ?>
    <div class="map-consent">
        <div class="acf-map" data-zoom="16">
            <div class="marker" data-lat="<?php echo esc_attr($location['lat']); ?>" data-lng="<?php echo esc_attr($location['lng']); ?>"></div>
        </div>
        <div class="map-consent__placeholder">
            <div class="map-consent__content">
                <p class="map-consent__text">
                    <?php esc_html_e( 'Beim Laden der Karte werden Daten an Google übertragen.', 'parsberg' ); ?>
                    <?php
                    $privacy_url = get_privacy_policy_url();
                    if ( ! $privacy_url ) :
                        // Fallback: no privacy page set in Settings → Privacy.
                        $privacy_page = get_page_by_path( 'datenschutzerklaerung-hotel-parsberg-in-puchheim' );
                        $privacy_url  = $privacy_page ? get_permalink( $privacy_page ) : '';
                    endif;
                    if ( $privacy_url ) :
                        ?>
                        <a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Mehr erfahren', 'parsberg' ); ?></a>
                    <?php endif; ?>
                </p>
                <button type="button" class="map-consent__button js-map-consent-load"><?php esc_html_e( 'Karte laden', 'parsberg' ); ?></button>
            </div>
        </div>
    </div>
<?php endif; ?>
</section>