@if (!empty($block->preview))
	@include('blocks.previews.preview-overview')
@else
<!-- overview  -->
<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 'b-overview relative overflow-hidden' ,
    $sectionClass=> filled($sectionClass),
    $section_class => filled($section_class),
    $background => filled($background) && $background !== 'none',
    ])
    >

    <div class="c-main relative z-10">
        <div class="flex flex-col lg:grid lg:grid-cols-[7fr_3fr] gap-12 lg:gap-16">

            @if(!empty($box_title) || !empty($r_box))
            <aside class="__box order-1 lg:order-2 self-start relative">
                <div class="absolute z-0 w-44 h-44 -top-16 -right-16 rounded-full bg-primary-100"></div>

                <div class="__inside relative z-10 bg-primary-500 text-white radius p-6">
                    @if(!empty($box_title))
                    <h3 class="__title text-h5 text-secondary mb-5">
                        {{ $box_title }}
                    </h3>
                    @endif

                    @if(!empty($box_text))
                    <div class="__text pb-4">
                        {!! $box_text !!}
                    </div>
                    @endif

                    @if(!empty($r_box))
                    <div class="__items space-y-5 border-t border-secondary pt-4">
                        @foreach($r_box as $item)
                        <div class="__item">
                            @if(!empty($item['header']))
                            <span class="text-secondary">
                                {{ $item['header'] }}
                            </span>
                            @endif

                            @if(!empty($item['text']))
                            <div class="__text text-white text-xl">
                                {!! $item['text'] !!}
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </aside>
            @endif

            <div class="c-main order-2 lg:order-1">

                @if(!empty($g_overview))
                <div class="__challenge mb-16 lg:mb-20">
                    @if(!empty($g_overview['header']))
                    <h2 class="__header text-h3 m-header">{{ $g_overview['header'] }}</h2>
                    @endif

                    @if(!empty($g_overview['text']))
                    <div class="__text">
                        {!! $g_overview['text'] !!}
                    </div>
                    @endif
                </div>
                @endif

                @if(!empty($g_overview2))
                <div class="__goals mb-16 lg:mb-20">
                    @if(!empty($g_overview2['header']))
                    <h2 class="__header text-h3 m-header">{{ $g_overview2['header'] }}</h2>
                    @endif

                    @if(!empty($g_overview2['text']))
                    <div class="__text">
                        {!! $g_overview2['text'] !!}
                    </div>
                    @endif
                </div>
                @endif

                @if(!empty($g_overview3))
                <div class="__solutions mb-12 lg:mb-20">
                    @if(!empty($g_overview3['header']))
                    <h2 class="__header text-h3 m-header">{{ $g_overview3['header'] }}</h2>
                    @endif

                    @if(!empty($g_overview3['text']))
                    <div class="__text">
                        {!! $g_overview3['text'] !!}
                    </div>
                    @endif
                </div>
                @endif

                @if(!empty($g_overview4))
                <div class="__results mb-16 lg:mb-24">
                    @if(!empty($g_overview4['header']))
                    <h2 class="__header text-h3 m-header mb-8">{{ $g_overview4['header'] }}</h2>
                    @endif

                    @if(!empty($g_overview4['items']))
                    <div class="__items space-y-6">
                        @foreach($g_overview4['items'] as $item)
                        <div class="__item">
                            @if(!empty($item['title']))
                            <h3 class="__item-title text-h6">{{ $item['title'] }}</h3>
                            @endif

                            @if(!empty($item['text']))
                            <div class="__item-text">
                                {!! $item['text'] !!}
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                @if(!empty($g_overview5))
                <div class="__quote my-20 lg:my-28">
                    <span class=""> <img class="w-8 " src="/wp-content/uploads/2026/08/quote.svg" alt="" /></span>

                    @if(!empty($g_overview5['header']))
                    <h3 class="__header text-primary-400 ">
                        {{ $g_overview5['header'] }}
                    </h3>
                    @endif

                    @if(!empty($g_overview5['text']))
                    <div class="__text">
                        {!! $g_overview5['text'] !!}
                    </div>
                    @endif
                </div>
                @endif

                @if(!empty($g_overview6))
                <div class="__success pb-12">
                    @if(!empty($g_overview6['header']))
                    <h2 class="__header text-h3 m-header">{{ $g_overview6['header'] }}</h2>
                    @endif

                    @if(!empty($g_overview6['text']))
                    <div class="__text">
                        {!! $g_overview6['text'] !!}
                    </div>
                    @endif
                </div>
                @endif

            </div>

        </div>
    </div>
</section>
@endif
