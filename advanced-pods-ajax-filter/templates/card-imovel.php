<div class="apaf-card">
    <div class="apaf-card-image" style="background-image: url('<?php echo esc_url($thumb); ?>');"></div>
    <div class="apaf-card-content">
        <h3 class="apaf-card-title"><?php the_title(); ?></h3>
        <div class="apaf-card-price">R$ <?php echo number_format( floatval($price), 2, ',', '.' ); ?></div>
        <div class="apaf-card-specs">
            <span><i class="dashicons dashicons-admin-home"></i> <?php echo esc_html($quartos); ?> Quartos</span>
            <span><i class="dashicons dashicons-money-alt"></i> <?php echo esc_html($banheiros); ?> Banheiros</span>
            <span><i class="dashicons dashicons-car"></i> <?php echo esc_html($vagas); ?> Vagas</span>
        </div>
    </div>
</div>
