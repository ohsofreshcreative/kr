@if (!empty($block->preview))
	@include('blocks.previews.preview-split')
@else
<!--- split --->

<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 
        'b-split relative',
        $sectionClass => filled($sectionClass),
        $section_class => filled($section_class),
        $background => filled($background) && $background !== 'none',
    ])>
    <div class="__wrapper grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-10 items-start">

        <div class="__top relative z-10">
            @if(!empty($g_split['header']))
                <h2 data-gsap-element="header" class="text-h6">
                    {!! strip_tags($g_split['header']) !!}
                </h2>
            @endif
        </div>
        @if(!empty($g_split['text']))
            <div data-gsap-element="text" class="__text">
                {!! $g_split['text'] !!}
            </div>
        @endif
    </div>
</section>
@endif
