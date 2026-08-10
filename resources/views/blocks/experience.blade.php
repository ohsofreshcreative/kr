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
			@if(!empty($g_experience['image']))
			<div data-gsap-element="img" class="relative">
				<div class="absolute -top-14 -left-14 w-28 h-28 rounded-full bg-primary-200 z-20 pointer-events-none"></div>
				<figure class="overflow-hidden radius md:h-[750px]  h-[450px]">
					<img
						src="{{ $g_experience['image']['url'] }}"
						alt="{{ $g_experience['image']['alt'] ?? '' }}"
						class="w-full h-full object-cover object-center">
				</figure>
				<div class="_tab-text absolute z-20 bottom-35 left-1/2 -translate-x-1/2 bg-secondary-500 px-5 py-2 lg:px-6 lg:py-3 rounded-full whitespace-nowrap  text-black rotate-10">{{ $g_experience['tab'] ?? '' }}</div>
			</div>
			@endif
			<div data-gsap-element="content">
				@if(!empty($g_experience['title']))
				<div class="__title">
					{{ $g_experience['title'] }}
				</div>
				@endif
				@if(!empty($g_experience['header']))
				<h2 data-gsap-element="header" class="text-h3">
					{{ $g_experience['header'] }}
				</h2>
				@endif
				@if(!empty($r_experience))
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10">

					@foreach($r_experience as $item)
					<div class="border border-primary-400 radius p-8  flex flex-col justify-start">
						@if(!empty($item['Number']))
						<div class="text-h2 m-header">
							{{ $item['Number'] }}
						</div>
						@endif
						@if(!empty($item['text']))
						<div class="">
							{!! nl2br($item['text']) !!}
						</div>
						@endif
					</div>
					@endforeach
				</div>
				@endif
			</div>
		</div>
	</div>
	<div class="absolute bottom-20 hidden lg-block right-20 w-28 h-28 rounded-full bg-primary-300 z-20 pointer-events-none"></div>
</section>