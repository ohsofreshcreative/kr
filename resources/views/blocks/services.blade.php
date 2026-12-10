@if (!empty($block->preview))
	@include('blocks.previews.preview-services')
@else
<!-- services -->
<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 'b-services relative -spt -spb' ,
    $sectionClass=> filled($sectionClass),
    $section_class => filled($section_class),
    $background => filled($background) && $background !== 'none',
    ])>

    <div class="__wrapper c-main relative z-10 flex flex-col items-center">
        @if (!empty($g_services['title']) || !empty($g_services['header']))
        <div class="__top text-center max-w-3xl mx-auto mb-8 md:mb-14">
            @if (!empty($g_services['title']))
            <span data-gsap-element="header" class="__title">{{ $g_services['title'] }}</span>
            @endif
            @if (!empty($g_services['header']))
            <h2 data-gsap-element="header" class=" text-h3 text-black/80">{{ $g_services['header'] }}</h2>
            @endif
        </div>
        @endif
        
        <div class="w-full flex flex-col gap-8 md:gap-16 relative">
            <div class="absolute w-28 h-28 rounded-full -right-14 top-14 bg-primary pointer-events-none"></div>
            
            @if (!empty($offer_items))
            <div data-gsap-element="card" class="__category-card bg-white radius p-6 md:p-12 shadow-sm border border-primary-100/50 flex flex-col items-center text-center w-full overflow-hidden md:overflow-visible">
                <h3 data-gsap-element="header" class="mb-8 md:mb-10 text-left md:text-center w-full text-h4">
                    Oferta dla firm
                </h3>
                
                <div class="swiper services-swiper w-full overflow-hidden md:!overflow-visible">
                    <div class="swiper-wrapper py-2 md:py-0 md:!transform-none md:!grid md:!grid-cols-4 md:gap-x-8 md:gap-y-12">
                        @foreach ($offer_items as $item)
                        <a href="{{ $item['url'] }}" class="swiper-slide w-[240px] md:!w-auto group relative hover:z-10 flex flex-col items-center h-full p-2">
                            <div class="flex flex-col items-center w-full">
                                <div class="w-20 h-20 md:w-28 md:h-28 rounded-full bg-primary flex items-center justify-center p-4 mb-4 transition-transform duration-300 group-hover:scale-105 will-change-transform">
                                    @if (!empty($item['icon_url']))
                                    <img src="{{ $item['icon_url'] }}" alt="{{ $item['icon_alt'] ?: $item['title'] }}" class="w-10 h-10 md:w-12 md:h-12 object-contain">
                                    @endif
                                </div>
                                <h4 class="text-h7 text-black/80 min-h-[48px] md:min-h-[56px] flex items-start justify-center">
                                    {{ $item['title'] }}
                                </h4>
                            </div>
                            <div class="mt-auto pt-4 w-full flex justify-center group-hover:translate-x-1 transition-transform duration-300">
                                <img src="{{ get_template_directory_uri() }}/resources/images/green-arrow.svg" alt="arrow">
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if (!empty($private_items))
            <div class="relative">
                <div class="absolute -left-10 -top-8 w-28 h-28 rounded-full bg-primary z-0 pointer-events-none"></div>
                <div data-gsap-element="card" class="__category-card relative isolate bg-white radius p-6 md:p-12 flex flex-col items-center text-center w-full overflow-hidden md:overflow-visible">
                    <h3 data-gsap-element="header" class="mb-8 md:mb-10 text-left md:text-center w-full text-h4">
                        Oferta dla klientów prywatnych
                    </h3>
                    
                    <div class="swiper services-swiper w-full overflow-hidden md:!overflow-visible">
                        <div class="swiper-wrapper py-2 md:py-0 md:!transform-none md:!grid md:!grid-cols-4 md:gap-x-8 md:gap-y-12">
                            @foreach ($private_items as $item)
                            <a href="{{ $item['url'] }}" class="swiper-slide w-[240px] md:!w-auto group relative hover:z-10 flex flex-col items-center h-full p-2">
                                <div class="flex flex-col items-center w-full">
                                    <div class="w-20 h-20 md:w-28 md:h-28 rounded-full bg-primary flex items-center justify-center p-4 mb-4 transition-transform duration-300 group-hover:scale-105 will-change-transform">
                                        @if (!empty($item['icon_url']))
                                        <img src="{{ $item['icon_url'] }}" alt="{{ $item['icon_alt'] ?: $item['title'] }}" class="w-10 h-10 md:w-12 md:h-12 object-contain">
                                        @endif
                                    </div>
                                    <h4 class="text-h7 text-black/80 min-h-[48px] md:min-h-[56px] flex items-start justify-center">
                                        {{ $item['title'] }}
                                    </h4>
                                </div>
                                <div class="mt-auto pt-4 w-full flex justify-center group-hover:translate-x-1 transition-transform duration-300">
                                    <img src="{{ get_template_directory_uri() }}/resources/images/green-arrow.svg" alt="arrow">
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif
