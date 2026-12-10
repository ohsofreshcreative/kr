@if (!empty($block->preview))
	@include('blocks.previews.preview-impact')
@else
<!--- impact -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-impact relative  overflow-hidden ',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
		$background => filled($background) && $background !== 'none',
	])>
	<div class="c-main relative z-10">
		<div class="text-center max-w-4xl mx-auto mb-12 lg:mb-14">
			@if(!empty($g_impact['title']))
				<span class="__title text-secondary">
					{{ $g_impact['title'] }}
				</span>
			@endif
			@if(!empty($g_impact['header']))
				<h2 data-gsap-element="header" class="text-h4 text-white">
					{{ $g_impact['header'] }}
				</h2>
			@endif
			@if(!empty($g_impact['text']))
				<div data-gsap-element="txt" class="text-white mt-4">
					{!! $g_impact['text'] !!}
				</div>
			@endif
		</div>
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
			<div class="overflow-hidden radius">
				<div class="bg-primary-100 px-8 py-6">
					<h3 class="text-h6 text-black">
						{{ $before_title }}
					</h3>
				</div>
				@if(!empty($r_before))
					@foreach($r_before as $item)
						<div class="bg-white border-b border-primary last:border-0 flex items-center gap-4 px-8 py-6">
							<img
								class="w-5 h-5 shrink-0"
								src="/wp-content/uploads/2026/08/check-red.svg"
								alt="">
							<div>
								{{ $item['text'] }}
							</div>
						</div>
					@endforeach
				@endif
			</div>
			<div class="overflow-hidden radius">
				<div class="bg-primary-800 px-8 py-6">
					<h3 class="text-h6 text-white">
						{{ $after_title }}
					</h3>
				</div>

				@if(!empty($r_after))
					@foreach($r_after as $item)
						<div class="bg-white border-b border-primary last:border-0 flex items-center gap-4 px-7 py-6">

							<img
								class="w-6 h-6 shrink-0"
								src="/wp-content/uploads/2026/08/check-green.svg"
								alt="">

							<div>
								{{ $item['text'] }}
							</div>

						</div>
					@endforeach
				@endif

			</div>

		</div>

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
