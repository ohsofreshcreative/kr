@if (!empty($block->preview))
	@include('blocks.previews.preview-quote')
@else
<!--- quote -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-quote relative -spt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<img class="h-120 hidden lg:block -right-70 top-1/2 -translate-y-1/2 z-0 absolute pointer-events-none opacity-20 " src="{{ get_template_directory_uri() }}/resources/images/rk.svg" alt="" />

<div class="__wrapper c-main relative z-10 pt-10 lg:pt-0">
    <div class="relative ">
        <img class="w-16 h-16  absolute -top-16 -left-6 md:-top-12 md:-left-12 z-10 pointer-events-none" src="/wp-content/uploads/2026/08/quote.svg" alt="" />

        <div data-gsap-element="txt" class="__txt relative z-20 ">
            {!! $g_quote['txt'] !!}
        </div>
    </div>
</div>
</section>
@endif
