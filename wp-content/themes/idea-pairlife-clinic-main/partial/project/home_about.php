<section class="u-Margin_B-0g">

    <h2 class="s-page_section_ttl">
        <span class="s-page_section_subttl u-en">About us</span>
        ペアライフクリニックとは
    </h2>

    <p class="l-cts_block s-cts_section_desc u-ft _mid u-txt_align-left">
        当院は性感染症専門の医療機関です。性に関するお悩みを持った患者様がどこよりも手軽に受診していただくために、「プライバシーへの配慮」「専門性の高さ」「通いやすさ」を追求し、患者様第一のクリニックであり続けます。男性・女性・LGBTの方・パートナー同士でも受診いただけますのでお気軽にご来院ください。
    </p>

    <?php get_template_part('partial/project/home_about_slider'); ?>


    <?php
    global $visits_count_top, $tests_count_top, $treatments_count_top;
    $achievements_args = array(
        'ttl' => '',
        'visits_count' => $visits_count_top,
        'tests_count' => $tests_count_top,
        'treatments_count' => $treatments_count_top,
    );
    get_template_part('partial/component/achievements', null, $achievements_args); ?>


</section>
<!-- /.c-experience -->
