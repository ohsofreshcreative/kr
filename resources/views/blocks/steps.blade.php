@if (!empty($block->preview))
	@include('blocks.previews.preview-steps')
@else
<!--- steps --->

<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 
        'b-steps relative',
        $sectionClass => filled($sectionClass),
        $section_class => filled($section_class),
        $background => filled($background) && $background !== 'none',
    ])>
    <div class="__wrapper grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-10 items-start">
        <div class="__top relative z-10 sticky top-10">
            @if(!empty($g_steps['header']))
                <h2 data-gsap-element="header" class="text-h6">
                    {!! strip_tags($g_steps['header']) !!}
                </h2>
            @endif
            @if(!empty($g_steps['text']))
                <p data-gsap-element="text" class="">{{ $g_steps['text'] }}</p>
            @endif
        </div>
        @if (!empty($r_steps))
            <div class="steps-list flex flex-col gap-4">
                @foreach ($r_steps as $index => $item)
                    <div data-gsap-element="card" class="__card relative bg-[#E1FFC0] radius p-6 lg:p-8">
                        @if (!empty($item['title']))
                            <h5 class=" text-black m-title gap-2 flex items-baseline">
                                <span class="font-mirage">{{ $loop->iteration }}.</span>
                                <span class="font-mirage">{{ $item['title'] }}</span>
                            </h5>
                        @endif
                        
                        @if (!empty($item['text']))
                            <p class="">
                                {{ $item['text'] }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif
