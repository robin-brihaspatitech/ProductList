<?php

/**
 * Single Product page — PHP override (no Elementor markup/classes).
 *
 * DYNAMIC per product:
 *   1. Image gallery slider   -> .ud-gallery-image-wrap / .ud-gallery-slider   (WooCommerce product images)
 *   2. Nutrition Facts table  -> .ud-nutrition-col                            (custom fields, see inc/nutrition-meta-box.php)
 *   3. Related products strip -> .ud-related-grid                            (WooCommerce related products)
 *
 * Everything else is intentionally hardcoded/static, per spec — including the
 * "Products, Vitamin D Milk" heading and empty button in .ud-gallery-col.
 * Swap to `echo esc_html( get_the_title() );` if you want the real product
 * name there instead — flagged below.
 *
 * Place this file in the root of your active theme (or child theme).
 * Requires: WooCommerce active, theme supports woocommerce.
 */

defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();

    global $product;
    if (! $product instanceof WC_Product) {
        $product = wc_get_product(get_the_ID());
    }
    if (! $product) {
        continue;
    }

    /* -----------------------------------------------------------
	 * 1. Gather gallery images (main image + gallery images)
	 * --------------------------------------------------------- */
    $gallery_image_ids = array();
    if ($product->get_image_id()) {
        $gallery_image_ids[] = $product->get_image_id();
    }
    $gallery_image_ids = array_merge($gallery_image_ids, $product->get_gallery_image_ids());
    $gallery_image_ids = array_filter(array_unique($gallery_image_ids));

    $gallery_urls = array();
    foreach ($gallery_image_ids as $img_id) {
        $url = wp_get_attachment_image_url($img_id, 'full');
        if ($url) {
            $gallery_urls[] = $url;
        }
    }
    if (empty($gallery_urls)) {
        $gallery_urls[] = wc_placeholder_img_src('full');
    }

    /* -----------------------------------------------------------
	 * 2. Nutrition facts values (custom post meta, see inc/nutrition-meta-box.php)
	 * --------------------------------------------------------- */
    $pid = $product->get_id();
    $n = array(
        'serving_size'           => ud_get_nutrition_field('_nutrition_serving_size', $pid),
        'servings_per_container' => ud_get_nutrition_field('_nutrition_servings_per_container', $pid),
        'vitamin_d'               => ud_get_nutrition_field('_nutrition_vitamin_d', $pid),
        'iron'                    => ud_get_nutrition_field('_nutrition_iron', $pid),
        'calcium'                 => ud_get_nutrition_field('_nutrition_calcium', $pid),
        'potassium'               => ud_get_nutrition_field('_nutrition_potassium', $pid),
        'ingredients'             => ud_get_nutrition_field('_nutrition_ingredients', $pid),
        'upc'                     => ud_get_nutrition_field('_nutrition_upc', $pid),
        'calories'                => ud_get_nutrition_field('_nutrition_calories', $pid),
        'fat_calories'            => ud_get_nutrition_field('_nutrition_fat_calories', $pid),
        'total_fat'               => ud_get_nutrition_field('_nutrition_total_fat', $pid),
        'total_fat_dv'            => ud_get_nutrition_field('_nutrition_total_fat_dv', $pid),
        'sat_fat'                 => ud_get_nutrition_field('_nutrition_sat_fat', $pid),
        'sat_fat_dv'              => ud_get_nutrition_field('_nutrition_sat_fat_dv', $pid),
        'trans_fat'               => ud_get_nutrition_field('_nutrition_trans_fat', $pid),
        'cholesterol'             => ud_get_nutrition_field('_nutrition_cholesterol', $pid),
        'cholesterol_dv'          => ud_get_nutrition_field('_nutrition_cholesterol_dv', $pid),
        'sodium'                  => ud_get_nutrition_field('_nutrition_sodium', $pid),
        'sodium_dv'               => ud_get_nutrition_field('_nutrition_sodium_dv', $pid),
        'total_carb'              => ud_get_nutrition_field('_nutrition_total_carb', $pid),
        'total_carb_dv'           => ud_get_nutrition_field('_nutrition_total_carb_dv', $pid),
        'fiber'                   => ud_get_nutrition_field('_nutrition_fiber', $pid),
        'fiber_dv'                => ud_get_nutrition_field('_nutrition_fiber_dv', $pid),
        'sugars'                  => ud_get_nutrition_field('_nutrition_sugars', $pid),
        'added_sugars'            => ud_get_nutrition_field('_nutrition_added_sugars', $pid),
        'added_sugars_dv'         => ud_get_nutrition_field('_nutrition_added_sugars_dv', $pid),
        'protein'                 => ud_get_nutrition_field('_nutrition_protein', $pid),
    );

    /* -----------------------------------------------------------
	 * 3. Related products (WooCommerce native, falls back to category)
	 * --------------------------------------------------------- */
    $related_ids = wc_get_related_products($pid, 4);
?>

    <article id="product-<?php the_ID(); ?>" <?php post_class('ud-product'); ?>>
        <div class="ud-product-content">

            <!-- =========================================================
			     TOP ROW
			     Left col: gallery image + description
			     Right col: nutrition facts
			========================================================== -->

<div class="top-title">

              <h1 class="ud-gallery-title">
                        <?php echo esc_html(get_the_title()); ?>
                    </h1>

                    </div>
            <div class="ud-top-row">
                <div class="ud-gallery-col">

                    <div class="ud-gallery-image-wrap">
                        <div class="ud-gallery-slider" data-images='<?php echo esc_attr(wp_json_encode($gallery_urls)); ?>'>
                            <img id="ud-gallery-main-img-<?php echo esc_attr($pid); ?>"
                                class="ud-gallery-main-img"
                                src="<?php echo esc_url($gallery_urls[0]); ?>"
                                alt="<?php echo esc_attr(get_the_title()); ?>"
                                data-product-id="<?php echo esc_attr($pid); ?>">
                        </div>
                    </div>

                    <h1 class="ud-gallery-title">
                        <?php echo esc_html(get_the_title()); ?>
                    </h1>

                    <div class="ud-gallery-desc">
                        <?php echo wp_kses_post($product->get_description()); ?>
                    </div>

                    <div class="ud-gallery-arrows">
                        <span class="ud-gallery-prev" role="button" aria-label="Previous image" tabindex="0">&#10094;</span>
                        <span class="ud-gallery-next" role="button" aria-label="Next image" tabindex="0">&#10095;</span>
                    </div>

                </div>

                <div class="ud-nutrition-col">
                    <div class="ud-nutrition-inner">


                        <h3 class="ud-section-heading">Nutritional Facts</h3>

                        <div class="ud-divider ud-divider--thick"></div>

                        <div class="ud-nutrition-summary">
                            <p>Nutritional information may change. Variations may occur due to formula and ingredient changes.</p>
                            <ol>
                                <?php
                                $fact_rows = array(
                                    '_nutrition_serving_size'           => $n['serving_size'],
                                    '_nutrition_servings_per_container' => $n['servings_per_container'],
                                    '_nutrition_vitamin_d'              => $n['vitamin_d'],
                                    '_nutrition_iron'                   => $n['iron'],
                                    '_nutrition_calcium'                => $n['calcium'],
                                    '_nutrition_potassium'              => $n['potassium'],
                                );

                                foreach ($fact_rows as $label_key => $value) :
                                    $label = ud_get_nutrition_label($label_key, $pid);
                                    $value = is_string($value) ? trim($value) : $value;

                                    if ('' === trim((string) $label) || '' === (string) $value) {
                                        continue;
                                    }
                                ?>
                                    <li><?php echo esc_html($label); ?>: <?php echo esc_html($value); ?></li>
                                <?php endforeach; ?>
                            </ol>

                            <?php
                            $ingredients_label = ud_get_nutrition_label('_nutrition_ingredients', $pid);
                            $ingredients_value = isset($n['ingredients']) ? trim((string) $n['ingredients']) : '';
                            if ('' !== $ingredients_label && '' !== $ingredients_value) :
                            ?>
                                 <p><strong><?php echo esc_html(strtoupper($ingredients_label)); ?>: </strong><?php echo wp_kses_post($ingredients_value); ?></p>
                            <?php endif; ?>

                            <p>* Servings per container may vary based on the size of the container.</p>

                            <?php
                            $upc_label = ud_get_nutrition_label('_nutrition_upc', $pid);
                            $upc_value = isset($n['upc']) ? trim((string) $n['upc']) : '';
                            if ('' !== $upc_label && '' !== $upc_value) :
                            ?>
                                <p><strong><?php echo esc_html($upc_label); ?>:</strong> <?php echo esc_html($upc_value); ?></p>
                            <?php endif; ?>

                            <?php
                            $extra_facts = get_post_meta($pid, '_nutrition_extra_facts', true);
                            if (is_array($extra_facts) && ! empty($extra_facts)) :
                            ?>
                                <ul class="ud-nutrition-extra-list">
                                    <?php foreach ($extra_facts as $row) :
                                        $label = isset($row['label']) ? trim((string) $row['label']) : '';
                                        $value = isset($row['value']) ? trim((string) $row['value']) : '';
                                        if ('' === $label || '' === $value) {
                                            continue;
                                        }
                                    ?>
                                        <li><strong><?php echo esc_html($label); ?>:</strong> <?php echo esc_html($value); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <h3 class="ud-section-heading">Amount Per Serving</h3>

                        <div class="ud-divider ud-divider--thick"></div>

                        <div class="ud-nutrition-table-wrap">
                            <table class="ud-nutrition-table">
                                <thead>
                                    <tr>
                                        <?php
                                        $cal_label = ud_get_nutrition_label('_nutrition_calories', $pid);
                                        $cal_value = isset($n['calories']) ? trim((string) $n['calories']) : '';
                                        $fat_label = ud_get_nutrition_label('_nutrition_fat_calories', $pid);
                                        $fat_value = isset($n['fat_calories']) ? trim((string) $n['fat_calories']) : '';
                                        ?>
                                        <?php if ('' !== $cal_label && '' !== $cal_value) : ?>
                                            <th class="ud-nutrition-th"><?php echo esc_html($cal_label); ?> <?php echo esc_html($cal_value); ?></th>
                                        <?php endif; ?>
                                        <?php if ('' !== $fat_label && '' !== $fat_value) : ?>
                                            <th class="ud-nutrition-th"><?php echo esc_html($fat_label); ?> <?php echo esc_html($fat_value); ?></th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $rows = array(
                                        '_nutrition_total_fat'    => array('amount' => $n['total_fat'], 'dv' => $n['total_fat_dv']),
                                        '_nutrition_sat_fat'      => array('amount' => $n['sat_fat'], 'dv' => $n['sat_fat_dv']),
                                        '_nutrition_trans_fat'    => array('amount' => $n['trans_fat'], 'dv' => ''),
                                        '_nutrition_cholesterol'  => array('amount' => $n['cholesterol'], 'dv' => $n['cholesterol_dv']),
                                        '_nutrition_sodium'       => array('amount' => $n['sodium'], 'dv' => $n['sodium_dv']),
                                        '_nutrition_total_carb'   => array('amount' => $n['total_carb'], 'dv' => $n['total_carb_dv']),
                                        '_nutrition_fiber'        => array('amount' => $n['fiber'], 'dv' => $n['fiber_dv']),
                                        '_nutrition_sugars'       => array('amount' => $n['sugars'], 'dv' => ''),
                                        '_nutrition_added_sugars' => array('amount' => $n['added_sugars'], 'dv' => $n['added_sugars_dv']),
                                        '_nutrition_protein'      => array('amount' => $n['protein'], 'dv' => ''),
                                    );

                                    foreach ($rows as $label_key => $data) :
                                        $label  = ud_get_nutrition_label($label_key, $pid);
                                        $amount = is_string($data['amount']) ? trim($data['amount']) : $data['amount'];
                                        $dv     = is_string($data['dv']) ? trim($data['dv']) : $data['dv'];

                                        if ('' === trim((string) $label) && '' === (string) $amount) {
                                            continue;
                                        }
                                    ?>
                                        <tr>
                                            <td class="ud-nutrition-td"><?php echo esc_html($label); ?> </td>
                                            <td class="ud-nutrition-td"><?php echo esc_html($amount); ?></td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <?php
                                    $extra_serving = get_post_meta($pid, '_nutrition_extra_serving', true);
                                    if (is_array($extra_serving) && ! empty($extra_serving)) :
                                        foreach ($extra_serving as $row) :
                                            $label = isset($row['label']) ? trim((string) $row['label']) : '';
                                            $value = isset($row['value']) ? trim((string) $row['value']) : '';
                                            if ('' === $label || '' === $value) {
                                                continue;
                                            }
                                    ?>
                                            <tr>
                                                <td class="ud-nutrition-td"><?php echo esc_html($label); ?> <?php echo esc_html($value); ?></td>
                                                <td class="ud-nutrition-td"></td>
                                            </tr>
                                    <?php
                                        endforeach;
                                    endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- =========================================================
			     TRUST / ICON BOX ROW (fully static)
			========================================================== -->
            <div class="ud-trust-row">
                <div class="ud-trust-row-inner">

                    <div class="ud-trust-item">
                        <div class="ud-icon-box">
                            <!-- <div class="ud-icon-box-icon ud-icon-box-icon--blue">
                                <svg aria-hidden="true" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M488.6 250.2L392 214V105.5c0-15-9.3-28.4-23.4-33.7l-100-37.5c-8.1-3.1-17.1-3.1-25.3 0l-100 37.5c-14.1 5.3-23.4 18.7-23.4 33.7V214l-96.6 36.2C9.3 255.5 0 268.9 0 283.9V394c0 13.6 7.7 26.1 19.9 32.2l100 50c10.1 5.1 22.1 5.1 32.2 0l103.9-52 103.9 52c10.1 5.1 22.1 5.1 32.2 0l100-50c12.2-6.1 19.9-18.6 19.9-32.2V283.9c0-15-9.3-28.4-23.4-33.7zM358 214.8l-85 31.9v-68.2l85-37v73.3zM154 104.1l102-38.2 102 38.2v.6l-102 41.4-102-41.4v-.6zm84 291.1l-85 42.5v-79.1l85-38.8v75.4zm0-112l-102 41.4-102-41.4v-.6l102-38.2 102 38.2v.6zm240 112l-85 42.5v-79.1l85-38.8v75.4zm0-112l-102 41.4-102-41.4v-.6l102-38.2 102 38.2v.6z"></path>
                                </svg>
                            </div> -->
                            <div class="ud-icon-box-content">
                                <h3 class="ud-icon-box-title">Pure Milk. Honest <br> Promise.</h3>
                                <p class="ud-icon-box-desc">We proudly deliver farm-fresh milk sourced from trusted family-owned farms. Rich in essential vitamins and minerals, our milk is free from antibiotics and artificial growth hormones — just pure, wholesome goodness in every drop.</p>
                            </div>
                        </div>
                    </div>

                    <div class="ud-trust-item">
                        <div class="ud-icon-box">
                            <!-- <div class="ud-icon-box-icon ud-icon-box-icon--red">
                                <svg aria-hidden="true" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M184.561 261.903c3.232 13.997-12.123 24.635-24.068 17.168l-40.736-25.455-50.867 81.402C55.606 356.273 70.96 384 96.012 384H148c6.627 0 12 5.373 12 12v40c0 6.627-5.373 12-12 12H96.115c-75.334 0-121.302-83.048-81.408-146.88l50.822-81.388-40.725-25.448c-12.081-7.547-8.966-25.961 4.879-29.158l110.237-25.45c8.611-1.988 17.201 3.381 19.189 11.99l25.452 110.237zm98.561-182.915l41.289 66.076-40.74 25.457c-12.051 7.528-9 25.953 4.879 29.158l110.237 25.45c8.672 1.999 17.215-3.438 19.189-11.99l25.45-110.237c3.197-13.844-11.99-24.719-24.068-17.168l-40.687 25.424-41.263-66.082c-37.521-60.033-125.209-60.171-162.816 0l-17.963 28.766c-3.51 5.62-1.8 13.021 3.82 16.533l33.919 21.195c5.62 3.512 13.024 1.803 16.536-3.817l17.961-28.743c12.712-20.341 41.973-19.676 54.257-.022zM497.288 301.12l-27.515-44.065c-3.511-5.623-10.916-7.334-16.538-3.821l-33.861 21.159c-5.62 3.512-7.33 10.915-3.818 16.536l27.564 44.112c13.257 21.211-2.057 48.96-27.136 48.96H320V336.02c0-14.213-17.242-21.383-27.313-11.313l-80 79.981c-6.249 6.248-6.249 16.379 0 22.627l80 79.989C302.689 517.308 320 510.3 320 495.989V448h95.88c75.274 0 121.335-82.997 81.408-146.88z"></path>
                                </svg>
                            </div> -->
                            <div class="ud-icon-box-content">
                                <h3 class="ud-icon-box-title">From Local Farms to<br> Your Family</h3>
                                <p class="ud-icon-box-desc">We work closely with over 300 local dairy farmers who share our commitment to quality and care. By supporting local farms, we help strengthen our communities while ensuring fresh, high-quality milk for your home.</p>
                            </div>
                        </div>
                    </div>

                    <div class="ud-trust-item">
                        <div class="ud-icon-box">
                            <!-- <div class="ud-icon-box-icon ud-icon-box-icon--green">
                                <svg aria-hidden="true" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M64 96H0c0 123.7 100.3 224 224 224v144c0 8.8 7.2 16 16 16h32c8.8 0 16-7.2 16-16V320C288 196.3 187.7 96 64 96zm384-64c-84.2 0-157.4 46.5-195.7 115.2 27.7 30.2 48.2 66.9 59 107.6C424 243.1 512 147.9 512 32h-64z"></path>
                                </svg>
                            </div> -->
                            <div class="ud-icon-box-content">
                                <h3 class="ud-icon-box-title">Quality You Can<br> Trust</h3>
                                <p class="ud-icon-box-desc">At United Dairy, transparency and excellence matter. From farm to table, every step of our process is focused on safety, nutrition, and taste — because your family deserves nothing but the best.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- =========================================================
			     PRODUCT QUALITY FAQ (static)
		
            <div class="ud-faq-section">
                <div class="ud-faq-inner">
                    <h3 class="ud-section-heading">Product Quality</h3>
                    <div class="ud-accordion">

                        <details class="ud-accordion-item" open>
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">What do the dates on the container mean?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>For our customers with gluten intolerance or celiac disease, our gluten-free products are a healthy alternative. A large list of dairy products and beverages is available to choose from. View our gluten free products. Please note that our dairy foods and beverages not listed here may contain gluten.</p>
                            </div>
                        </details>

                        <details class="ud-accordion-item">
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">Which of United Dairy's products are gluten-free?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>For our customers with gluten intolerance or celiac disease, our gluten-free products are a healthy alternative. A large list of dairy products and beverages is available to choose from. View our <a href="/gluten-free-information">gluten free products</a>. Please note that our dairy foods and beverages not listed here may contain gluten.</p>
                            </div>
                        </details>

                        <details class="ud-accordion-item">
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">Can I use my United Dairy products after the date on the container?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>If properly refrigerated, milk generally stays fresh for several days after the "sell by" date.</p>
                            </div>
                        </details>

                        <details class="ud-accordion-item">
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">Where does United Dairy get its milk?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>You can count on us for the freshest, best-tasting products around. When you choose United Dairy, you know you're getting hometown quality and freshness from a dairy farm near you. We're proud of our farmer-owners who operate dairy farms with care to ensure we deliver the purest, most wholesome products to your table. The best part is that most of United's farmer-owners live within a 100-mile radius of our processing plants&mdash;giving true meaning to "From the farm to your fridge within 24 hours."</p>
                            </div>
                        </details>

                        <details class="ud-accordion-item">
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">Are United Dairy containers recyclable?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>Yes. All United Dairy paper and plastic containers are recyclable. Check with your local recycling facility to determine which products they may or may not accept for recycling. <a href="/mission">Visit our sustainability page</a>.</p>
                            </div>
                        </details>

                    </div>
                </div>
            </div>
            	========================================================== -->

            <!-- =========================================================
			     BUSINESS INQUIRIES (static)
			========================================================== -->
            <div class="ud-business-section">
                <div class="ud-business-inner">
                    <h3 class="ud-section-heading">Business Inquiries </h3>
                    <div class="ud-accordion">

                        <details class="ud-accordion-item" open>
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">Will United Dairy make a delivery to my small business?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>To contact a sales representative in your area, please submit your request <a href="/contact">here</a>.</p>
                            </div>
                        </details>

                        <details class="ud-accordion-item">
                            <summary class="ud-accordion-item-title">
                                <span class="ud-accordion-item-title-text">What should I do if my milk delivery did not come?</span>
                                <span class="ud-accordion-item-title-icon" aria-hidden="true"></span>
                            </summary>
                            <div class="ud-accordion-item-content">
                                <p>To contact a sales representative in your area, please submit your request <a href="/contact">here</a>.</p>
                            </div>
                        </details>

                    </div>
                </div>
            </div>

            <!-- =========================================================
			     EMPLOYMENT (static)

            <div class="ud-employment-section">
                <div class="ud-employment-inner">
                    <h2 class="ud-section-heading-lg">Employment</h2>
                    <p class="ud-employment-text">United Dairy does accept online employment applications, you may also contact the United Dairy location of your choice or the local State Department of Employment Security. Applications are accepted only if there is a current job opening.</p>
                    <p class="ud-employment-text">For employment opportunities, you may contact the United Dairy location of your choice or the local State Department of Employment Security. Applications are accepted only if there is a current job opening.</p>
                </div>
            </div>
            			========================================================== -->
             <!-- =========================================================
			     RELATED PRODUCTS  [DYNAMIC]
			========================================================== -->
            <div class="ud-related-section">
                <div class="ud-related-inner">
                    <h2 class="ud-related-heading">Explore more fairlife products</h2>

                    <div class="ud-related-grid">
                        <?php if (! empty($related_ids)) : ?>
                            <?php foreach ($related_ids as $related_id) :
                                $related_product = wc_get_product($related_id);
                                if (! $related_product) {
                                    continue;
                                }
                                $rel_image = wp_get_attachment_image_url($related_product->get_image_id(), 'full');
                                if (! $rel_image) {
                                    $rel_image = wc_placeholder_img_src('full');
                                }
                            ?>
                                <div class="ud-related-card">
                                    <a href="<?php echo esc_url($related_product->get_permalink()); ?>">
                                        <img class="ud-related-image" loading="lazy" decoding="async" src="<?php echo esc_url($rel_image); ?>" alt="<?php echo esc_attr($related_product->get_name()); ?>">
                                    </a>
                                    <a class="ud-btn ud-btn--blue" href="<?php echo esc_url($related_product->get_permalink()); ?>">
                                        <span class="ud-btn-text"><?php echo esc_html($related_product->get_name()); ?></span>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <p><?php esc_html_e('No related products found.', 'united-dairy'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- =========================================================
			     RECOVERY BANNER (static)
			========================================================== -->
            <div class="ud-recovery-row">
                <div class="ud-recovery-text-col">
                    <h2 class="ud-recovery-heading">Next-Level <br> Healing <br>Starts Here</h2>
                </div>
                <div class="ud-recovery-image-col">
                    <img class="ud-recovery-image" decoding="async" width="416" height="427" src="https://dev.uniteddairymilk.com/wp-content/uploads/2026/02/78253005_2516836411684860_8990738380262211584_n-2.jpg" alt="">
                </div>
            </div>

            <!-- =========================================================
			     PERFORMANCE BANNER (static)
			========================================================== -->
            <div class="ud-performance-banner">
                <div class="ud-performance-inner">
                    <h2 class="ud-performance-heading">Where Recovery <br> Meets Performance</h2>
                    <p class="ud-performance-text">At United Dairy, we proudly source milk from trusted local farms, supporting hardworking families and strengthening our community. By choosing local partnerships, we ensure freshness, quality, and sustainability while helping keep jobs close to home and our regional economy thriving.</p>
                    <a class="ud-btn ud-btn--red" href="/meet-our-farmers/">
                        <span class="ud-btn-text">Learn More</span>
                    </a>
                </div>
            </div>

           

            <!-- =========================================================
			     BOTTOM CTA (static)
			========================================================== -->
            <div class="ud-cta-banner">
                <div class="ud-cta-inner">
                    <h2 class="ud-cta-heading">rise to a<br> new level of recovery</h2>
                    <p class="ud-cta-text">Fuel your body with 26g of elite-quality protein designed to support lean muscle growth, faster recovery, and sustained strength.</p>
                </div>
            </div>

        </div>
    </article>

    

<?php
endwhile;

get_footer();