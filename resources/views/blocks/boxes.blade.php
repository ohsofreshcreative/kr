@if (!empty($block->preview))
	@include('blocks.previews.preview-boxes')
@else
<!--- boxes --->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-boxes relative  overflow-hidden' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main text-center text-white py-16">
		<div class="__top w-full md:max-w-2xl mx-auto mb-12">
			@if(!empty($g_boxes['title']))
				<span class="__title !text-secondary">{{ $g_boxes['title'] }}</span>
			@endif
			<h2 data-gsap-element="header" class="m-header text-white text-h3">
				{{ strip_tags($g_boxes['header']) }}
			</h2>
		</div>

		@if (!empty($r_boxes))
		@php
		$itemCount = count($r_boxes);
		$gridCols = 1;
		if ($itemCount == 2) $gridCols = 2;
		if ($itemCount == 3) $gridCols = 3;
		if ($itemCount >= 4) $gridCols = 4;
		$gridClass = $gridCols > 1 ? 'grid-cols-1 md:grid-cols-2 lg:grid-cols-' . $gridCols : 'grid-cols-1';
		@endphp

		<div class="grid {{ $gridClass }} gap-6 relative z-10">
			@foreach ($r_boxes as $item)
			<div data-gsap-element="card" class="__card relative bg-primary p-8 rounded-2xl flex flex-col items-center text-center">
				@if (!empty($item['image']['url']))
				<div class="w-22 h-22 rounded-full bg-secondary flex items-center justify-center mb-6 shrink-0">
					<img class="w-12 h-12 object-contain" src="{{ $item['image']['url'] }}" alt="{{ $item['image']['alt'] ?? '' }}" />
				</div>
				@endif
				
				@if (!empty($item['title']))
				<h3 class="text-h6 m-title">{{ $item['title'] }}</h3>
				@endif
				
				@if (!empty($item['text']))
				<p class="">{{ $item['text'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
		@endif

	</div>
    <img
        class="absolute top-1/2 md:-left-60 -left-100  -translate-y-1/2 max-w-none w-200 h-auto pointer-events-none z-0"
        src="{{ get_template_directory_uri() }}/resources/images/kr.svg"
        alt="" />
		    <img
        class="absolute  -right-160 w-200 z-2 -top-90 h-auto pointer-events-none z-0"
        src="/wp-content/uploads/2026/08/rk-linear.svg"
        alt="" />
</section>
@endif
