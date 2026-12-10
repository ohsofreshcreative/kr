@if (!empty($block->preview))
	@include('blocks.previews.preview-approach')
@else
<!--- approach -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-approach relative overflow-hidden py-16 lg:py-24' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>
	<img
		class="absolute   w-160  -left-100 top-1/2 -translate-y-1/2  h-auto pointer-events-none z-0"
		src="{{ get_template_directory_uri() }}/resources/images/circle.svg"
		alt="" />
	<div class="__wrapper c-main relative z-20">
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
			<div class="flex flex-col h-full">
				@if(!empty($g_approach['title']))
				<span class="__title">
					{{ $g_approach['title'] }}
				</span>
				@endif

				@if(!empty($g_approach['header']))
				<h2 data-gsap-element="header" class="text-h4 m-header">
					{{ $g_approach['header'] }}
				</h2>
				@endif
				@if(!empty($g_approach['text']))
				<div data-gsap-element="txt" class="__text mt-auto">
					{!! $g_approach['text'] !!}
				</div>
				@endif
			</div>
			<div class=" flex flex-col gap-8">
				@if(!empty($g_approach['image']['url']))
				<div class="relative w-full">

					@if(!empty($g_approach['txt']))
					<div data-gsap-element="txt" class="__txt ">
						{!! $g_approach['txt'] !!}
					</div>
					@endif
					<div class="relative z-10 h-70 mt-10 md:mt-14">
						<img
							src="{{ $g_approach['image']['url'] }}"
							alt="{{ $g_approach['image']['alt'] ?? '' }}"
							class="w-full h-full object-cover radius" />
						<div class="absolute top-1/2 -translate-y-1/2 -right-14 w-28 h-28 rounded-full bg-primary-200 z-0 pointer-events-none"></div>
					</div>

				</div>
				@endif

			</div>
		</div>
	</div>
</section>
@endif
