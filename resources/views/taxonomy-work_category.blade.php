{{--
  Archiwum kategorii realizacji (taksonomia work_category) — frame Figmy „Case studies” 71750:6081.
  Jeden widok dla każdego terminu: banner (pola terminu + opis), zakładki kategorii (linki),
  karty realizacji z głównej pętli z paginacją, CTA z Opcji.
--}}
@extends('layouts.app')

@php
  $term = get_queried_object();
  $termRef = $term instanceof \WP_Term ? $term : null;
  $base = ['section_id' => null, 'section_class' => null, 'sectionClass' => '!mt-0'];

  $field = fn (string $name) => $termRef ? get_field($name, $termRef) : null;
  $icon = $field('banner_icon');
  $description = $termRef ? term_description($termRef) : '';

  $banner = [
    'title' => $field('banner_header') ?: ($termRef ? html_entity_decode($termRef->name, ENT_QUOTES, 'UTF-8') : ''),
    'text' => $description ?: null,
    'icon_top' => !empty($icon['url']) ? $icon : null,
  ];

  $tabs = get_terms([
    'taxonomy' => 'work_category',
    'hide_empty' => true,
    'parent' => 0,
  ]);
  $tabs = is_wp_error($tabs) ? [] : $tabs;
  $allUrl = get_post_type_archive_link('work') ?: home_url('/realizacje/');

  $g_octa = get_field('g_octa', 'option') ?: [];
  if ($ctaHeader = $field('cta_header')) {
    $g_octa['header'] = $ctaHeader;
  }
  if ($ctaTxt = $field('cta_txt')) {
    $g_octa['txt'] = $ctaTxt;
  }
@endphp

@section('content')
  <div class="work-category">
    @include('blocks.banner', array_merge($base, [
      'sectionClass' => '',
      'g_banner' => $banner,
      'bgshape' => true,
      'background' => 'none',
    ]))

    {{-- Cases (CPT) 71750:6111: tło section-olive-green (secondary-600), zakładki 234×48 w boksie secondary, karty 3 × 405 px --}}
    <section data-gsap-anim="section" class="b-work-category relative section-olive-green -spt -spb">
      <div class="c-main">
        @if(!empty($tabs))
          <nav class="flex justify-center mb-16" aria-label="Kategorie realizacji">
            <ul class="flex flex-col sm:flex-row w-full sm:w-auto gap-2 p-2 m-0 list-none bg-secondary radius">
              <li>
                <a href="{{ $allUrl }}" class="flex items-center justify-center min-h-12 sm:min-w-58.5 px-6 radius text-body transition-colors hover:bg-primary-100">
                  Wszystkie
                </a>
              </li>
              @foreach($tabs as $tab)
                @php($active = $termRef && (int) $termRef->term_id === (int) $tab->term_id)
                <li>
                  <a
                    href="{{ get_term_link($tab) }}"
                    @if($active) aria-current="page" @endif
                    @class([
                      'flex items-center justify-center min-h-12 sm:min-w-58.5 px-6 radius transition-colors',
                      'bg-primary !text-white' => $active,
                      'text-body hover:bg-primary-100' => !$active,
                    ])>
                    {{ html_entity_decode($tab->name, ENT_QUOTES, 'UTF-8') }}
                  </a>
                </li>
              @endforeach
            </ul>
          </nav>
        @endif

        @if(have_posts())
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @while(have_posts()) @php(the_post())
              <article data-gsap-element="card" @php(post_class('h-full'))>
                <a href="{{ get_permalink() }}" class="group flex flex-col h-full bg-secondary radius p-8">
                  @if(has_post_thumbnail())
                    <div class="overflow-hidden radius mb-8">
                      {!! get_the_post_thumbnail(null, 'large', ['class' => 'w-full h-44 object-cover transition-transform duration-300 group-hover:scale-105', 'alt' => '']) !!}
                    </div>
                  @endif
                  <h2 class="text-h7 m-0 mb-6 transition-colors group-hover:text-primary">
                    {{ html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8') }}
                  </h2>
                  <span class="mt-auto inline-flex items-center gap-2 text-base text-body">
                    Przeczytaj historię
                    <x-icon.arrow-right class="__arrow w-3" />
                  </span>
                </a>
              </article>
            @endwhile
          </div>

          <div class="mt-12">
            {!! get_the_posts_pagination() !!}
          </div>
        @else
          <div class="text-center">
            <p class="text-h6 m-0 mb-8">W tej kategorii nie ma jeszcze realizacji.</p>
            <x-button :href="$allUrl" variant="primary">Zobacz wszystkie realizacje</x-button>
          </div>
        @endif
      </div>
    </section>

    @include('blocks.cta', array_merge($base, [
      'g_octa' => $g_octa,
      'form' => true,
      'variant' => 'default',
      'person_avatar' => null,
      'background' => 'none',
    ]))
  </div>
@endsection
