@if (!empty($block->preview))
	@include('blocks.previews.preview-posts')
@else
<!-- posts -->

@php
$legacyBg = $lightbg || $graybg || $whitebg || $brandbg;

$sectionClass = '';
$sectionClass .= $flip ? ' order-flip' : '';
$sectionClass .= $wide ? ' wide' : '';
$sectionClass .= $nomt ? ' !mt-0' : '';
$sectionClass .= $gap ? ' wider-gap' : '';
$sectionClass .= $lightbg ? ' section-light' : '';
$sectionClass .= $graybg ? ' section-gray' : '';
$sectionClass .= $whitebg ? ' section-white' : '';
$sectionClass .= $brandbg ? ' section-brand' : '';
$sectionClass .= (!$legacyBg && $background !== 'none') ? ' ' . $background : '';
@endphp

<section data-gsap-anim="section" @if(!empty($section_id)) id="{{ $section_id }}" @endif class="b-posts relative -spt -spb {{ $sectionClass }} {{ $section_class }}">
	<div class="c-main relative">
		<div class="__top flex flex-col md:flex-row md:items-center md:justify-between md:gap-6 mb-16">
			<div>
				@if(!empty($posts_settings['title']))
				<h2 data-gsap-element="title" @class(['text-h3 text-black/80', 'm-header' => !empty($posts_settings['text'])])>{{ $posts_settings['title'] }}</h2>
				@endif
				@if(!empty($posts_settings['text']))
				<div data-gsap-element="txt" class="__txt">
					{!! $posts_settings['text'] !!}
				</div>
				@endif
			</div>
			@if (!empty($posts_settings['button']['url']))
			<div class="max-md:m-btn shrink-0">
				<x-button :href="$posts_settings['button']['url']" :target="($posts_settings['button']['target'] ?? '') ?: '_self'" variant="primary" data-gsap-element="btn">
					{{ $posts_settings['button']['title'] }}
				</x-button>
			</div>
			@endif
		</div>

		<div data-gsap-element="grid-layout" class="__posts-grid relative w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
			@if(!empty($posts))
			<div class="__posts flex flex-col">
				@foreach($posts as $post)
				<article class="group relative flex flex-col sm:flex-row items-start sm:items-center gap-6 sm:gap-8 py-6 border-b border-primary-200 first:border-t">
					@if($show_image && has_post_thumbnail($post->ID))
					<div class="w-full sm:w-74 h-35 shrink-0 radius overflow-hidden">
						<img src="{{ get_the_post_thumbnail_url($post->ID, 'large') }}"
							alt="{!! the_title_attribute(['post' => $post->ID, 'echo' => false]) !!}"
							class="w-full h-full object-cover" />
					</div>
					@endif

					<div class="flex-1">
						<h3 class="text-h6 font-header text-body line-clamp-3 m-header">
							{!! get_the_title($post->ID) !!}
						</h3>

						@if($show_excerpt && get_the_excerpt($post->ID))
						<p class="m-header">{{ get_the_excerpt($post->ID) }}</p>
						@endif

						<a href="{{ get_permalink($post->ID) }}" class="inline-flex items-center gap-2 py-1 border-b border-primary text-body transition-colors group-hover:text-primary after:absolute after:inset-0 after:z-10">
							<span>Przeczytaj artykuł</span>
							<svg class="fill-current" xmlns="http://www.w3.org/2000/svg" width="15" height="14" viewBox="0 0 15 14" aria-hidden="true">
								<path d="M0.65039 7.59954C0.291454 7.59954 7.82521e-05 7.30904 -3.038e-07 6.95013C-3.19491e-07 6.59114 0.291405 6.29974 0.65039 6.29974L12.4519 6.29974L7.26144 1.10931C7.00798 0.855496 7.00788 0.444107 7.26144 0.190361C7.51529 -0.0634769 7.92753 -0.0634845 8.18137 0.190361L14.4812 6.49016C14.7348 6.74387 14.7346 7.15526 14.4812 7.40911L8.18137 13.7099C7.92753 13.9637 7.51529 13.9637 7.26145 13.7099C7.00761 13.4561 7.00761 13.0438 7.26144 12.79L12.4519 7.59954L0.65039 7.59954Z" />
							</svg>
						</a>
					</div>
				</article>
				@endforeach
			</div>
			@endif

			<div class="relative">
				@if (!empty($posts_settings['image']))
				<figure data-gsap-element="img" class="__img relative z-10 overflow-hidden radius">
					<img class="h-130 lg:h-154 w-full object-cover" src="{{ $posts_settings['image']['url'] }}" alt="{{ $posts_settings['image']['alt'] ?? '' }}">
					<div class="absolute inset-0 pointer-events-none bg-linear-150 from-secondary/0 from-6% to-primary-400/60 to-66%"></div>
				</figure>
				@endif

				<div class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/2 w-28 h-28 bg-primary-800 rounded-full z-20 pointer-events-none"></div>
			</div>
		</div>
	</div>
</section>
@endif
