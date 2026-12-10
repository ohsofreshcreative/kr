{{--
  Archiwum kategorii wpisów (Wiedza) — frame Figmy „Blog” 71750:6379.
  Jeden widok dla każdej kategorii: banner (pola kategorii z app/setup.php: category_header,
  category_description, category_image), zakładki kategorii (linki, kategoria „wiedza” = „Wszystkie”),
  karty wpisów z głównej pętli z paginacją, CTA (Opcje + nadpisanie z app/Fields/PostCategory.php).
--}}
@extends('layouts.app')

@php
  $term = get_queried_object();
  $termRef = $term instanceof \WP_Term ? $term : null;
  $base = ['section_id' => null, 'section_class' => null, 'sectionClass' => '!mt-0'];

  $field = fn (string $name) => $termRef ? get_field($name, $termRef) : null;
  $categoryImage = $field('category_image');
  $description = $field('category_description') ?: ($termRef ? term_description($termRef) : '');

  $banner = [
    'title' => $field('category_header') ?: ($termRef ? html_entity_decode($termRef->name, ENT_QUOTES, 'UTF-8') : ''),
    'text' => $description ? wpautop($description) : null,
    'icon_top' => !empty($categoryImage['url'])
      ? $categoryImage
      : ['url' => '/wp-content/uploads/2026/08/book.svg', 'alt' => ''],
  ];

  $categories = collect(get_categories(['hide_empty' => false]))
    ->sortByDesc(fn ($category) => $category->slug === 'wiedza');

  $allCategory = get_category_by_slug('wiedza');
  $allUrl = $allCategory ? get_category_link($allCategory) : home_url('/');

  $g_octa = get_field('g_octa', 'option') ?: [];
  if ($ctaHeader = $field('cta_header')) {
    $g_octa['header'] = $ctaHeader;
  }
  if ($ctaTxt = $field('cta_txt')) {
    $g_octa['txt'] = $ctaTxt;
  }
@endphp

@section('content')
  <div class="post-category">
    @include('blocks.banner', array_merge($base, [
      'sectionClass' => '',
      'g_banner' => $banner,
      'bgshape' => true,
      'background' => 'none',
    ]))

    {{-- Entries 71750:6409: tło secondary-600, zakładki 217×48 w boksie secondary, karty 3 × 405 px --}}
    <section data-gsap-anim="section" class="b-post-category relative section-olive-green -spt -spb">
      @if($categories->isNotEmpty())
        {{-- mb na zewnętrznym elemencie: .c-main ma margin 0 auto, który nadpisuje mb-* --}}
        <nav class="mb-16" aria-label="Kategorie wpisów">
        <div class="c-main flex justify-center">
          <div class="inline-flex max-w-full bg-secondary p-2 radius overflow-hidden">
            <div class="swiper category-swiper w-full">
              <div class="swiper-wrapper flex-nowrap xl:gap-2">
                @foreach($categories as $category)
                  @php($active = $termRef && (int) $termRef->term_id === (int) $category->term_id)
                  <div class="swiper-slide !w-auto !h-auto shrink-0">
                    <a
                      href="{{ get_category_link($category->term_id) }}"
                      @if($active) aria-current="page" @endif
                      @class([
                        'flex items-center justify-center min-h-12 min-w-54.25 px-6 radius whitespace-nowrap transition-colors',
                        'bg-primary !text-white' => $active,
                        'text-body hover:bg-primary-100' => !$active,
                      ])>
                      {{ $category->slug === 'wiedza' ? 'Wszystkie' : html_entity_decode($category->name, ENT_QUOTES, 'UTF-8') }}
                    </a>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
        </nav>
      @endif

      <div class="c-main">
        @if(have_posts())
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-center">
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
            <p class="text-h6 m-0 mb-8">Brak wpisów w tej kategorii.</p>
            <x-button :href="$allUrl" variant="primary">Sprawdź wszystkie wpisy</x-button>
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
