{{--
  Archiwum kategorii usług (taksonomia offer_category) — frame Figmy „Offer” 71750:5593.
  Jeden widok dla każdego terminu. Dane: nazwa i opis terminu, pola terminu
  (app/Fields/OfferCategoryFields.php), wpisy offer z terminu, Opcje CTA.
  Sekcje renderowane widokami bloków motywu: banner, partnership, services, faq, cta.
--}}
@extends('layouts.app')

@php
  $term = get_queried_object();
  $termRef = $term instanceof \WP_Term ? $term : null;
  $base = ['section_id' => null, 'section_class' => null, 'sectionClass' => '!mt-0'];

  $field = fn (string $name) => $termRef ? get_field($name, $termRef) : null;

  $offers = $termRef ? get_posts([
    'post_type' => 'offer',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    'tax_query' => [[
      'taxonomy' => 'offer_category',
      'field' => 'term_id',
      'terms' => $termRef->term_id,
      'include_children' => true,
    ]],
  ]) : [];

  $offerItems = array_map(function ($post) {
    $thumbId = get_post_thumbnail_id($post->ID);

    return [
      'id' => $post->ID,
      'title' => html_entity_decode(get_the_title($post), ENT_QUOTES, 'UTF-8'),
      'url' => get_permalink($post),
      'icon_url' => $thumbId ? wp_get_attachment_image_url($thumbId, 'medium') : null,
      'icon_alt' => $thumbId ? get_post_meta($thumbId, '_wp_attachment_image_alt', true) : '',
    ];
  }, $offers);

  $description = $termRef ? term_description($termRef) : '';
  $icon = $field('banner_icon');

  $banner = [
    'title' => $termRef ? html_entity_decode($termRef->name, ENT_QUOTES, 'UTF-8') : '',
    'text' => $description ?: null,
    'image' => $field('banner_image') ?: null,
    'icon_top' => !empty($icon['url']) ? $icon : null,
    'button1' => $field('banner_button1') ?: null,
    'button2' => $field('banner_button2') ?: null,
  ];

  $g_partnership = $field('g_partnership') ?: [];
  $r_partnership = $field('r_partnership') ?: [];
  $g_services = $field('g_services') ?: [];
  $g_faq = $field('g_faq') ?: [];
  $r_faq = $field('r_faq') ?: [];

  $g_octa = get_field('g_octa', 'option') ?: [];
  if ($ctaHeader = $field('cta_header')) {
    $g_octa['header'] = $ctaHeader;
  }
  if ($ctaTxt = $field('cta_txt')) {
    $g_octa['txt'] = $ctaTxt;
  }
@endphp

@section('content')
  <div class="offer-category">
    @include('blocks.banner', array_merge($base, [
      'sectionClass' => '',
      'g_banner' => $banner,
      'bgshape' => true,
      'background' => 'none',
    ]))

    @if(!empty($r_partnership) || !empty($g_partnership['header']))
      @include('blocks.partnership', array_merge($base, [
        'sectionClass' => '!mt-0 -spt -spb',
        'g_partnership' => $g_partnership,
        'r_partnership' => $r_partnership,
        'background' => 'section-cream',
      ]))
    @endif

    @if(!empty($offerItems))
      @include('blocks.services', array_merge($base, [
        'g_services' => $g_services,
        'offer_items' => $offerItems,
        'private_items' => [],
        'background' => 'section-olive-green',
      ]))
    @else
      <section class="section-olive-green -spt -spb">
        <div class="c-main text-center">
          <p class="text-h6 m-0">W tej kategorii nie ma jeszcze usług.</p>
        </div>
      </section>
    @endif

    @if(!empty($r_faq))
      @include('blocks.faq', array_merge($base, [
        'sectionClass' => '!mt-0 -spt -spb',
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
  </div>
@endsection
