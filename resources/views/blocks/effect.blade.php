@if (!empty($block->preview))
	@include('blocks.previews.preview-effect')
@else
<!-- effect  -->
<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([
        'b-effect relative overflow-hidden bg-primary  -spt -spb',
        $sectionClass => filled($sectionClass),
        $section_class => filled($section_class),
        $background => filled($background) && $background !== 'none',
    ])
>

<div class="c-main relative z-10">
    <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div class="flex flex-col items-start text-white">
            @if(!empty($g_effect['title']))
                <span class="__title !text-white/90">{{ $g_effect['title'] }}</span>
            @endif

            @if(!empty($g_effect['header']))
                <h2 class="text-h3 m-header !text-white">
                    {!! $g_effect['header'] !!}
                </h2>
            @endif

            @if(!empty($g_effect['text']))
                <div class="text-white/80">
                    {!! $g_effect['text'] !!}
                </div>
            @endif

            @if(!empty($g_effect['button1']))
                <a href="{{ $g_effect['button1']['url'] }}" target="{{ ($g_effect['button1']['target'] ?? '') ?: '_self' }}" class="btn-secondary btn !text-black m-btn">
                    {{ $g_effect['button1']['title'] }}
                </a>
            @endif
        </div>

        @if(!empty($selected_work_items))
        <div class="flex flex-col gap-6">
            @foreach($selected_work_items as $work)
                <div class="relative">
                    @if($loop->first)
                        <div class="absolute -top-12 -left-12 w-28 h-28 rounded-full bg-primary-100 z-0 pointer-events-none"></div>
                    @endif

                    <a href="{{ get_permalink($work->ID) }}" class="relative z-10 bg-secondary radius p-5 sm:p-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-6 sm:gap-8 group hover:shadow-lg transition-shadow duration-300">
                        @if(has_post_thumbnail($work->ID))
                            <div class="w-full h-48 sm:w-38 sm:h-37 radius overflow-hidden shrink-0">
                                {!! get_the_post_thumbnail($work->ID, 'medium', ['class' => 'w-full h-full object-cover']) !!}
                            </div>
                        @endif

                        <div class="flex-1 flex items-center justify-between gap-8">
                            <div class="flex-1">
                                <h3 class="text-h6 m-title text-left !text-black">
                                    {{ get_the_title($work->ID) }}
                                </h3>

                                @if($show_excerpt && get_the_excerpt($work->ID))
                                    <div class="text-left !text-black">
                                        {{ get_the_excerpt($work->ID) }}
                                    </div>
                                @endif
                            </div>

                            <span class="w-14 h-14 rounded-full bg-primary flex items-center justify-center shrink-0 transition-all duration-300 group-hover:bg-primary-dark group-hover:scale-110">
                                <svg class="w-5 h-5 stroke-white transition-transform duration-300 group-hover:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7V17"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<img class="h-130 top-10 md:-left-50 -left-180 z-0 absolute pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/m_icon.svg" alt="" />
<img class="-right-40 w-170 -top-30 z-0 absolute pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/ellipse.svg" alt="" />
</section>
@endif
