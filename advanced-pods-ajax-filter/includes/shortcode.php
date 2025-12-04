<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'advanced_pods_filter', 'apaf_shortcode_render' );

function apaf_shortcode_render() {
    // Get Terms for Dropdowns
    $cidades = get_terms( array( 'taxonomy' => 'cidade', 'hide_empty' => false ) );
    $bairros = get_terms( array( 'taxonomy' => 'bairro', 'hide_empty' => false ) );
    $tipos   = get_terms( array( 'taxonomy' => 'tipo_imovel', 'hide_empty' => false ) );
    $pretensoes = get_terms( array( 'taxonomy' => 'pretensao', 'hide_empty' => false ) );

    ob_start();
    ?>
    <div class="apaf-wrapper">

        <!-- Sticky Bar -->
        <div class="apaf-sticky-bar">
            <div class="apaf-sticky-content">
                <!-- Toggle for Pretensao (Buy/Rent) -->
                <div class="apaf-toggle-container">
                    <?php if ( ! empty($pretensoes) ) : ?>
                        <!-- Simple Toggle Switch or Dropdown acting as Toggle -->
                        <div class="apaf-switch-toggle">
                            <?php
                            // Try to find 'venda' and 'aluguel' logic or just list first two
                            foreach($pretensoes as $index => $pretensao):
                                $checked = ($index === 0) ? 'checked' : '';
                                ?>
                                <label>
                                    <input type="radio" name="sticky_pretensao" value="<?php echo esc_attr($pretensao->slug); ?>" <?php echo $checked; ?>>
                                    <span><?php echo esc_html($pretensao->name); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <span class="apaf-no-tax">Imóveis</span>
                    <?php endif; ?>
                </div>

                <div class="apaf-quick-filters">
                    <select id="apaf-quick-cidade" class="apaf-select2" name="cidade">
                        <option value="">Cidade</option>
                        <?php foreach ( $cidades as $cidade ) : ?>
                            <option value="<?php echo esc_attr( $cidade->slug ); ?>"><?php echo esc_html( $cidade->name ); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="apaf-quick-bairro" class="apaf-select2" name="bairro">
                        <option value="">Bairro</option>
                         <?php foreach ( $bairros as $bairro ) : ?>
                            <option value="<?php echo esc_attr( $bairro->slug ); ?>"><?php echo esc_html( $bairro->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button id="apaf-open-advanced" class="apaf-btn-advanced">Filtros Avançados</button>
                <button id="apaf-search-btn-sticky" class="apaf-btn-search"><span class="dashicons dashicons-search"></span></button>
            </div>
        </div>

        <!-- Advanced Modal -->
        <div id="apaf-modal" class="apaf-modal">
            <div class="apaf-modal-content">
                <span class="apaf-close-modal">&times;</span>

                <div class="apaf-modal-header">
                    <h2>Filtros</h2>
                    <p>Selecione as opções que desejar e clique em buscar</p>
                </div>

                <form id="apaf-advanced-form">
                    <input type="hidden" name="pretensao" id="apaf-modal-pretensao" value="">

                    <!-- Row 1: Location -->
                    <div class="apaf-row apaf-grid-3">
                        <div class="apaf-field">
                            <label>Cidade *</label>
                            <select id="apaf-cidade" class="apaf-select2-modal" name="cidade" required>
                                <option value="">Pesquise pela cidade</option>
                                <?php foreach ( $cidades as $cidade ) : ?>
                                    <option value="<?php echo esc_attr( $cidade->slug ); ?>"><?php echo esc_html( $cidade->name ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="apaf-field">
                            <label>Bairro</label>
                            <select id="apaf-bairro" class="apaf-select2-modal" name="bairro">
                                <option value="">Pesquise pelo bairro</option>
                                <?php foreach ( $bairros as $bairro ) : ?>
                                    <option value="<?php echo esc_attr( $bairro->slug ); ?>"><?php echo esc_html( $bairro->name ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="apaf-field">
                            <label>Rua</label>
                            <input type="text" name="rua" placeholder="Pesquise">
                        </div>
                    </div>

                    <!-- Row 2: Type -->
                    <div class="apaf-row">
                        <label>Tipo do imóvel</label>
                        <div class="apaf-checkbox-grid">
                            <?php foreach ( $tipos as $tipo ) : ?>
                                <label class="apaf-checkbox-item">
                                    <input type="checkbox" name="tipo_imovel[]" value="<?php echo esc_attr( $tipo->slug ); ?>">
                                    <span><?php echo esc_html( $tipo->name ); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Row 3: Price -->
                    <div class="apaf-row">
                        <label>Valor do imóvel</label>
                        <div class="apaf-price-slider-container">
                            <div id="apaf-price-slider"></div>
                            <div class="apaf-price-inputs">
                                <input type="number" id="apaf-min-price" name="min_price" value="20000">
                                <input type="number" id="apaf-max-price" name="max_price" value="1000000">
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Bedrooms -->
                    <div class="apaf-row">
                        <label>Dormitórios</label>
                        <div class="apaf-btn-group" data-field="quartos">
                            <button type="button" class="apaf-num-btn active" data-val="0">0</button>
                            <?php for($i=1; $i<=9; $i++) echo '<button type="button" class="apaf-num-btn" data-val="'.$i.'">'.$i.'</button>'; ?>
                            <button type="button" class="apaf-num-btn" data-val="10">10+</button>
                            <input type="hidden" name="quartos" value="0">
                        </div>
                        <small class="apaf-helper-text">Se escolher 0 virá todos os dormitórios</small>
                    </div>

                    <!-- Row 5: Baths -->
                    <div class="apaf-row">
                        <label>Quantidade de Banheiros</label>
                        <div class="apaf-btn-group" data-field="banheiros">
                            <button type="button" class="apaf-num-btn active" data-val="0">0</button>
                            <?php for($i=1; $i<=9; $i++) echo '<button type="button" class="apaf-num-btn" data-val="'.$i.'">'.$i.'</button>'; ?>
                            <button type="button" class="apaf-num-btn" data-val="10">10+</button>
                             <input type="hidden" name="banheiros" value="0">
                        </div>
                        <small class="apaf-helper-text">Se escolher 0 virá todos os banheiros</small>
                    </div>

                    <!-- Row 6: Garages -->
                    <div class="apaf-row">
                        <label>Quantidade de vagas na garagem</label>
                        <div class="apaf-btn-group" data-field="vagas">
                            <button type="button" class="apaf-num-btn active" data-val="0">0</button>
                            <?php for($i=1; $i<=9; $i++) echo '<button type="button" class="apaf-num-btn" data-val="'.$i.'">'.$i.'</button>'; ?>
                            <button type="button" class="apaf-num-btn" data-val="10">10</button>
                             <input type="hidden" name="vagas" value="0">
                        </div>
                        <small class="apaf-helper-text">Se escolher 0 virá todas as vagas na garagem</small>
                    </div>

                    <div class="apaf-modal-footer">
                        <button type="button" id="apaf-modal-search-btn" class="apaf-btn-primary">Buscar</button>
                    </div>

                </form>
            </div>
        </div>

        <!-- Results Grid -->
        <div id="apaf-results" class="apaf-results-grid">
            <!-- Results will be loaded here -->
        </div>

    </div>
    <?php
    return ob_get_clean();
}
