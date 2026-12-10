@if (!empty($block->preview))
	@include('blocks.previews.preview-slider')
@else
<!--- slider --->
<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-slider relative  overflow-hidden' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>
	<img class="w-140  -left-100 top-1/2 -translate-y-1/2  z-0 absolute pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/circle.svg" alt="" />
	<div @class(['c-main relative z-10', 'section-py' => blank($background) || $background === 'none'])>
		<div class="__wrapper relative z-20 grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-12 mb-12 items-end">
			<div class="lg:col-span-3">
				@if (!empty($title))
				<span class="__title">{{ $title }}</span>
				@endif
				@if (!empty($slider_title))
				<h2 class="text-h3">{{ $slider_title }}</h2>
				@endif
			</div>
			@if (!empty($text))
			<div class="lg:col-span-2">
				{!! $text !!}
			</div>
			@endif
		</div>
		<div class="swiper slider-standard relative !overflow-visible z-20">
			<div class="swiper-wrapper">
				@foreach ($slides as $slide)
				<div class="swiper-slide !h-auto">
					<div class="bg-secondary py-8 px-6 lg:py-12 lg:px-8 radius h-full lg:min-h-84 flex flex-col justify-between gap-10 transition-transform duration-300">
						<div>
							<h3 class="text-h6 text-body mb-4">{{ $slide['title'] }}</h3>
							@if (!empty($slide['excerpt']))
							<p class="text-black">{{ $slide['excerpt'] }}</p>
							@endif
						</div>
						<div class="mt-auto">
							<a href="{{ $slide['url'] ?? '#' }}" class="group inline-flex items-center justify-between gap-4 bg-white text-body font-medium pl-6 pr-2 py-2 rounded-full">
								<span>Sprawdź szczegóły</span>
								<span class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center">
									<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform duration-300 group-hover:rotate-45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<line x1="7" y1="17" x2="17" y2="7"></line>
										<polyline points="7 7 17 7 17 17"></polyline>
									</svg>
								</span>
							</a>
						</div>
					</div>
				</div>
				@endforeach
			</div>
			<div data-gsap-element="arrows" class="flex items-center gap-4 mt-12">
				<button aria-label="Poprzedni slajd" class="__prev rounded-full bg-secondary-600 hover:bg-secondary-700 text-white h-14 w-14 flex items-center justify-center cursor-pointer transition-colors duration-300 shrink-0">
					<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
					</svg>
				</button>
				<button aria-label="Następny slajd" class="__next rounded-full bg-primary hover:bg-primary-600 text-white h-14 w-14 flex items-center justify-center cursor-pointer transition-colors duration-300 shrink-0">
					<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
					</svg>
				</button>
			</div>
		</div>
	</div>
</section>
@endif
