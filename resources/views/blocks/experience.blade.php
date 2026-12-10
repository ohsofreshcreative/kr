@if (!empty($block->preview))
	@include('blocks.previews.preview-experience')
@else
<!--- experience -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-experience relative  overflow-hidden' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main relative z-10">
		<div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-14">
			@if(!empty($g_experience['image']) || !empty($g_experience['tab']))
			<div data-gsap-element="img" class="relative">
				<div class="absolute -top-14 -left-14 w-28 h-28 rounded-full bg-primary-200 z-20 pointer-events-none"></div>
				<figure class="overflow-hidden radius h-112 md:h-188 m-0 bg-card-200">
					@if(!empty($g_experience['image']['url']))
					<img
						src="{{ $g_experience['image']['url'] }}"
						alt="{{ $g_experience['image']['alt'] ?? '' }}"
						class="w-full h-full object-cover object-center">
					@endif
				</figure>
				@if(!empty($g_experience['tab']))
				<div class="_tab-text absolute z-20 bottom-28 left-1/2 -translate-x-1/2 bg-secondary px-5 py-2 lg:px-6 lg:py-4 rounded-full whitespace-nowrap text-black rotate-8">{{ $g_experience['tab'] }}</div>
				@endif
			</div>
			@endif
			<div data-gsap-element="content">
				@if(!empty($g_experience['title']))
				<div class="__title">
					{{ $g_experience['title'] }}
				</div>
				@endif
				@if(!empty($g_experience['header']))
				<h2 data-gsap-element="header" class="text-h3 lg:max-w-132">
					{{ $g_experience['header'] }}
				</h2>
				@endif
				@if(!empty($r_experience))
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8 mt-10 lg:mt-14">

					@foreach($r_experience as $item)
					<div class="bg-secondary border border-primary-400 radius p-8 flex flex-col justify-center gap-6">
						@if(!empty($item['Number']))
						<div class="text-h2 font-header text-body leading-none">
							{{ $item['Number'] }}
						</div>
						@endif
						@if(!empty($item['text']))
						<div class="text-lg text-body">
							{!! nl2br(e($item['text'])) !!}
						</div>
						@endif
					</div>
					@endforeach
				</div>
				@endif
			</div>
		</div>
	</div>
	<div class="absolute bottom-20 hidden lg:block right-20 w-28 h-28 rounded-full bg-primary-300 z-20 pointer-events-none"></div>
</section>
@endif
