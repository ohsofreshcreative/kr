@php
	/*
	 * Pojedyncza oferta: sekcje z grupy pól „Sekcje oferty” (app/Fields/OfferFields.php).
	 * Tytuł bannera: pole „Tytuł w bannerze”, a gdy puste — tytuł wpisu.
	 * renderowane widokami bloków motywu. Bez wypełnionych sekcji — treść wpisu.
	 */
	$base = ['section_id' => null, 'section_class' => null, 'sectionClass' => '!mt-0'];
	$thumbId = get_post_thumbnail_id();
	$icon = get_field('offer_icon');

	$banner = [
		'title' => get_field('banner_title') ?: html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8'),
		'text' => get_field('banner_text') ?: null,
		'button1' => get_field('banner_button') ?: null,
		'image' => $thumbId ? [
			'url' => wp_get_attachment_image_url($thumbId, 'full'),
			'alt' => get_post_meta($thumbId, '_wp_attachment_image_alt', true),
		] : null,
		'icon_top' => !empty($icon['url']) ? $icon : null,
	];

	$g_cards = get_field('g_cards') ?: [];
	$r_cards = get_field('r_cards') ?: [];
	$g_mission = get_field('g_mission') ?: [];
	$g_impact = get_field('g_impact') ?: [];
	$r_before = get_field('r_before') ?: [];
	$r_after = get_field('r_after') ?: [];
	$g_proces = get_field('g_proces') ?: [];
	$r_proces = get_field('r_proces') ?: [];
	$g_effect = get_field('g_effect') ?: [];
	$g_faq = get_field('g_faq') ?: [];
	$r_faq = get_field('r_faq') ?: [];

	$works = get_field('selected_work_items');
	if (empty($works) && !empty($g_effect['header'])) {
		$works = get_posts([
			'post_type' => 'work',
			'posts_per_page' => 2,
			'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
		]);
	}

	$g_octa = get_field('g_octa', 'option') ?: [];
	if ($ctaHeader = get_field('cta_header')) {
		$g_octa['header'] = $ctaHeader;
	}
	if ($ctaTxt = get_field('cta_txt')) {
		$g_octa['txt'] = $ctaTxt;
	}

	$hasSections = !empty($r_cards) || !empty($g_mission['header']) || !empty($r_before)
		|| !empty($r_proces) || !empty($g_effect['header']) || !empty($r_faq);

	// Oferta zbudowana z bloków ACF w treści wpisu (bez sekcji) — bloki renderujemy na pełną szerokość,
	// a baner szablonu pomijamy, gdy treść ma własny blok banera (inaczej byłyby dwa banery).
	$hasBlockContent = !$hasSections && preg_match('/<!-- wp:acf\//', get_post()->post_content ?? '');
	$contentHasBanner = $hasBlockContent && has_block('acf/banner', get_post());
@endphp

<article @php(post_class('offer-single'))>
	@unless($contentHasBanner)
	@include('blocks.banner', array_merge($base, [
		'sectionClass' => '',
		'g_banner' => $banner,
		'bgshape' => true,
		'background' => 'none',
	]))
	@endunless

	@if($hasBlockContent)
		{!! apply_filters('the_content', get_the_content()) !!}
	@elseif(!$hasSections)
	<div id="tresc" class="__entry c-main section-py">
		{!! apply_filters('the_content', get_the_content()) !!}
	</div>
	@endif

	@if(!empty($r_cards))
	@include('blocks.cards', array_merge($base, [
		'g_cards' => $g_cards,
		'r_cards' => $r_cards,
		'layout' => 'grid3',
		'background' => 'section-lighter',
	]))
	@endif

	@if(!empty($g_mission['header']))
	@include('blocks.mission', array_merge($base, [
		'g_mission' => array_merge($g_mission, ['image_after' => true]),
		'background' => 'section-bg',
	]))
	@endif

	@if(!empty($r_before) || !empty($r_after))
	@include('blocks.impact', array_merge($base, [
		'g_impact' => $g_impact,
		'before_title' => get_field('before_title'),
		'r_before' => $r_before,
		'after_title' => get_field('after_title'),
		'r_after' => $r_after,
		'background' => 'section-dark-green',
	]))
	@endif

	@if(!empty($r_proces))
	@include('blocks.proces', array_merge($base, [
		'g_proces' => $g_proces,
		'r_proces' => $r_proces,
		'background' => 'section-soft-green',
	]))
	@endif

	@if(!empty($g_effect['header']))
	@include('blocks.effect', array_merge($base, [
		'g_effect' => $g_effect,
		'selected_work_items' => $works,
		'show_excerpt' => true,
		'background' => 'section-brand',
	]))
	@endif

	@if(!empty($r_faq))
	@include('blocks.faq', array_merge($base, [
		'g_faq' => $g_faq,
		'r_faq' => $r_faq,
		'background' => 'section-lighter',
	]))
	@endif

	@include('blocks.cta', array_merge($base, [
		'g_octa' => $g_octa,
		'form' => true,
		'variant' => 'default',
		'person_avatar' => null,
		'background' => 'none',
	]))
</article>
