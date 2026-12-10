@if (!empty($block->preview))
	@include('blocks.previews.preview-mission')
@else
<!--- mission -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-mission relative overflow-hidden py-16 lg:py-24' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main relative z-20">
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
			<div class="">
				@if(!empty($g_mission['title']))
				<span class="__title">
					{{ $g_mission['title'] }}
				</span>
				@endif

				@if(!empty($g_mission['header']))
				<h2 data-gsap-element="header" class="text-h3">
					{{ $g_mission['header'] }}
				</h2>
				@endif
				@if(!empty($g_mission['list']))
				<div data-gsap-element="txt" class="__txt mt-10 lg:mt-14">
					{!! $g_mission['list'] !!}
				</div>
				@endif
				<img
					class="absolute  max-w-none w-160 md:-bottom-100 -bottom-120 h-auto pointer-events-none z-0"
					src="{{ get_template_directory_uri() }}/resources/images/circle.svg"
					alt="" />
			</div>

			<div @class(['flex gap-8', 'flex-col' => empty($g_mission['image_after']), 'flex-col-reverse' => !empty($g_mission['image_after'])])>

				@if(!empty($g_mission['image']['url']))
				<div class="relative w-full">
					<div class="absolute -top-14 -right-14 w-28 h-28 rounded-full bg-primary-200 z-20 pointer-events-none"></div>

					<div class="relative z-10 overflow-hidden radius h-70">
						<img
							src="{{ $g_mission['image']['url'] }}"
							alt="{{ $g_mission['image']['alt'] ?? '' }}"
							class="w-full h-full object-cover" />
					</div>
				</div>
				@endif

				@if(!empty($g_mission['txt']))
				<div data-gsap-element="txt" class="__txt ">
					{!! $g_mission['txt'] !!}
				</div>
				@endif
			</div>
		</div>
	</div>
</section>
@endif
