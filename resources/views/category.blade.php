@extends('layouts.app')

@section('content')

@php
$term = get_queried_object();
$categories = get_categories();
$category_header = get_field('category_header', $term);
$category_description = get_field('category_description', $term);
$category_image = get_field('category_image', $term);
$cta = get_field('g_octa', 'option');
$form = !empty($cta['shortcode']);
$unique_id = 'clip_'.uniqid();
@endphp

<div class="hero category-header relative bg-primary-900 overflow-hidden">
    <img class="__bg-shape absolute pointer-events-none z-0 max-w-none bottom-0 left-1/2 -translate-x-1/2 translate-y-[70%] w-[85vw] max-w-[360px] h-auto lg:bottom-auto lg:top-1/2 lg:right-0 lg:left-auto lg:translate-x-1/2 lg:-translate-y-1/2 lg:w-auto lg:h-[180%] lg:max-w-none" src="/wp-content/uploads/2026/08/circle-white.svg" alt="" />
    <div class="__wrapper c-main relative z-10 md:pt-60 pt-30 pb-16 lg:pb-20">
        <div data-gsap-element="bread" class="__breadcrumb mb-16">
            @if(function_exists('yoast_breadcrumb'))
            {!! yoast_breadcrumb('<p id="breadcrumbs">','</p>') !!}
            @endif
        </div>
        <div class="__content w-full md:w-2/3 lg:w-1/2 relative">
            <img class="h-20 lg:h-32 w-auto pointer-events-none absolute z-10 -top-10 right-0 lg:-top-20 lg:right-auto lg:-left-50" src="/wp-content/uploads/2026/08/book.svg" alt="" />
            <h2 class="text-white m-header relative z-10">
                Wiedza, która pomaga lepiej rozumieć ludzi, zespoły i rozwój zawodowy.
            </h2>
        </div>
    </div>
</div>

<div class="bg-secondary-600 -spt -spb">
    <div class="c-main flex justify-center mb-10">
        <div class="inline-flex max-w-full bg-white p-2 radius overflow-hidden">
            <div class="swiper category-swiper w-full">
                <div class="swiper-wrapper flex-nowrap">
                    @php
                        $sorted_categories = collect($categories)->sortByDesc(function($cat) {
                            return $cat->slug === 'wiedza';
                        });
                    @endphp
                    @foreach($sorted_categories as $category)
                        @php
                            $active = (int) $term->term_id === (int) $category->term_id;
                        @endphp
                        <div class="swiper-slide !w-auto !h-auto shrink-0">
                            <a href="{{ get_category_link($category->term_id) }}" @class([
                                'px-6 py-3 radius transition flex items-center justify-center whitespace-nowrap',
                                'bg-primary-500 !text-white' => $active,
                                'bg-white text-primary-500 hover:bg-primary hover:text-white' => !$active,
                            ])>
                                {{ $category->slug === 'wiedza' ? 'Wszystkie' : $category->name }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if (have_posts())
    <div class="__posts c-main !mt-10 posts grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @while (have_posts()) @php(the_post())
            @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
        @endwhile
    </div>
    {!! the_posts_pagination() !!}
    @else
    <div class="mt-20 mb-20">
        <div class="c-main">
            <h3>Brak wpisów w tej kategorii.</h3>
            <a class="main-btn m-btn" href="/wszystkie-wpisy/">Sprawdź wszystkie wpisy</a>
        </div>
    </div>
    @endif
</div>
<!-- cta  -->
<section class="relative overflow-hidden bg-primary-900 py-20">
@if (!empty($cta['image']['url']))
<figure class="absolute inset-0 m-0 z-0">
    <img src="{{ $cta['image']['url'] }}" alt="" class="w-full h-full object-cover object-right">
</figure>
@endif
    <div class="absolute inset-0 bg-primary-900/80"></div>
    <div class="__inside c-main grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10 lg:gap-12 relative z-20 items-stretch">
        <div class="__content h-full radius bg-card-100 p-10 relative flex flex-col">
            @if (!empty($cta['header']))
                <p data-gsap-element="header" class="block text-h4 !m-header mb-6">{{ $cta['header'] }}</p>
            @endif
            @if (!empty($cta['txt']))
                <div data-gsap-element="txt" class="mb-6">{!! $cta['txt'] !!}</div>
            @endif
            @if (!empty($cta['phone']))
                <p data-gsap-element="phone" class="block __phone mb-2">{{ $cta['phone'] }}</p>
            @endif
            @if (!empty($cta['mail']))
                <p data-gsap-element="mail" class="block __mail">{{ $cta['mail'] }}</p>
            @endif
            <img class="w-70 bottom-2 right-4 z-0 absolute pointer-events-none" src="/wp-content/uploads/2026/08/large_phone.svg" alt="" />
        </div>
        @if ($form)
            <div data-gsap-element="form" class="h-full bg-secondary radius p-10 flex flex-col">
                @if (!empty($cta['title']))
                    <h4 class="!text-primary mb-4">{!! $cta['title'] !!}</h4>
                @endif
                {!! do_shortcode($cta['shortcode']) !!}
            </div>
        @endif
    </div>
</section>

@endsection