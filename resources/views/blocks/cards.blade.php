@if (!empty($block->preview))
	@include('blocks.previews.preview-cards')
@else
<!--- cards --->
@php
    $center = ($layout ?? 'grid3') === 'center4';
    $dark = in_array($background, ['section-dark-green', 'section-brand'], true);
@endphp
<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 'b-cards relative overflow-hidden' ,
    $sectionClass=> filled($sectionClass),
    $section_class => filled($section_class),
    $background => filled($background) && $background !== 'none',
    ])>
    <div class="__wrapper c-main relative z-10">
        <div @class(['__top', 'text-center max-w-172 mx-auto' => $center])>
            @if(!empty($g_cards['title']))
            <span @class(['__title', '!text-secondary' => $dark])>{{ $g_cards['title'] }}</span>
            @endif
            @if(!empty($g_cards['header']))
            <h2 data-gsap-element="header" @class(['m-header', 'text-h3' => $center, 'text-h4' => !$center, '!text-white' => $dark])>{{ strip_tags($g_cards['header']) }}</h2>
            @endif
            @if(!empty($g_cards['text']))
            <p data-gsap-element="text" @class(['!text-white' => $dark])>{{ $g_cards['text'] }}</p>
            @endif
        </div>
        @if (!empty($r_cards))
        <div @class([
            'cards-swiper flex overflow-x-auto snap-x snap-mandatory gap-4 -mx-4 px-4 pb-4 scrollbar-none lg:mx-0 lg:px-0 lg:pb-0 lg:grid lg:gap-8 lg:overflow-visible',
            'mt-10 lg:mt-12 lg:grid-cols-3' => !$center,
            'mt-12 lg:mt-18 lg:grid-cols-4' => $center,
        ])>
            @foreach ($r_cards as $item)
            <div data-gsap-element="card" @class([
                '__card relative bg-primary radius px-8 py-10 lg:py-12 flex-shrink-0 w-4/5 max-w-85 snap-center lg:w-auto lg:max-w-none lg:flex-shrink',
                'flex flex-col items-center text-center' => $center,
            ])>

                @if (!empty($item['image']['url']))
                <div class="mb-6 flex h-22 w-22 items-center justify-center rounded-full bg-secondary">
                    <img class="max-h-12 max-w-12 object-contain" src="{{ $item['image']['url'] }}" alt="{{ $item['image']['alt'] ?? '' }}" />
                </div>
                @endif
                @if (!empty($item['title']))
                <h3 class="text-h6 !text-secondary m-title">{{ $item['title'] }}</h3>
                @endif
                @if (!empty($item['text']))
                <p @class(['!text-white', 'text-lg' => $center])>{{ $item['text'] }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
    <img
        class="absolute z-0 pointer-events-none -right-130 top-26 opacity-30"
        src="{{ get_template_directory_uri() }}/resources/images/rk.svg"
        alt="" />
</section>
@endif
