@php
$categories = get_the_category();
$category = !empty($categories) ? $categories[0] : null;
@endphp
<section data-gsap-anim="section" class="hero-blog bg-primary-900 relative overflow-hidden">

	<img class="__bg-shape absolute -bottom-20 left-1/2 -translate-x-1/2 translate-y-1/2 w-160 sm:w-96 md:bottom-auto md:top-1/2 lg:-translate-y-1/2 md:left-auto md:-right-[40%] md:w-[1100px] md:max-w-none md:h-auto md:translate-x-0 pointer-events-none z-0"
		src="{{ get_template_directory_uri() }}/resources/images/circle-white.svg"
		alt="" />
	<div class="__wrapper c-main relative z-10 -spt -smt -spb">
		<div class="__content w-full pb-16 lg:pb-20">
			<div data-gsap-element="bread" class="__breadcrumb mb-16">
				@if(function_exists('yoast_breadcrumb'))
				{!! yoast_breadcrumb('<p id="breadcrumbs">','</p>') !!}
				@endif
			</div>
			<div class="__content w-full relative">
				<img
					class="h-20 md:h-24 lg:h-32 w-auto pointer-events-none absolute z-10
                           -top-10 right-0 
                           md:-top-16 md:right-auto md:-left-36
                           lg:-top-20 lg:-left-44"
					src="/wp-content/uploads/2026/08/book.svg"
					alt="" />
				<h1 data-gsap-element="header" class="text-h3 text-secondary mt-6 relative z-10">
					{{ get_the_title() }}
				</h1>
			</div>
		</div>
	</div>
</section>
@if(has_post_thumbnail())
<div data-gsap-element="image" class="w-full img-2xl radius overflow-hidden mb-6 md:mb-8 c-main pt-10 md:pt-22">
	{!! get_the_post_thumbnail(get_the_ID(), 'large', ['class' => 'w-full object-cover radius']) !!}
</div>
@endif
<div id="tresc" class="c-main __entry -smt grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-8 lg:gap-12 items-start mb-20 relative">
	<img
		class="absolute top-1/2 -translate-y-1/2 -left-20 md:-left-40 lg:-left-90 w-150 lg:w-200 h-auto pointer-events-none z-0 opacity-20 lg:opacity-100 max-w-none"
		src="{{ get_template_directory_uri() }}/resources/images/kr.svg"
		alt="" />
	@php
	$author_id = get_the_author_meta('ID');

	$author_image = get_field('author_image', 'user_' . $author_id);
	$author_linkedin = get_field('author_linkedin', 'user_' . $author_id);
	$author_instagram = get_field('author_instagram', 'user_' . $author_id);
	@endphp

	<aside class="author-sidebar relative  flex flex-col gap-6 max-w-[300px] mx-auto sm:max-w-none">

		<div class="flex flex-col gap-4 md:gap-0 items-start">
			@if($author_image)
			<div class="author-avatar overflow-hidden radius w-full aspect-4/3 shrink-0 mb-4 md:mb-6">
				<img
					src="{{ $author_image['url'] }}"
					alt="{{ $author_image['alt'] ?: get_the_author() }}"
					class="w-full h-full object-cover radius">
			</div>
			@endif
			<div class="flex flex-col gap-3">
				<div>
					<span class="block text-sm sm:text-base font-mirage text-gray-600">
						Autorka
					</span>
					<span class="text-lg sm:text-xl font-medium">
						{{ get_the_author() }}
					</span>
				</div>
				<div>
					<span class="block text-sm sm:text-base font-mirage text-gray-600">
						Data publikacji
					</span>
					<time datetime="{{ get_the_date('c') }}" class="text-sm sm:text-base">
						{{ get_the_date('d.m.Y') }}
					</time>
				</div>
				@if($author_linkedin || $author_instagram)
				<div class="flex gap-2 mt-1">
					@if($author_linkedin)
					<a
						href="{{ esc_url($author_linkedin) }}"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="LinkedIn"
						class="hover:opacity-75 transition-opacity">
						<img
							src="/wp-content/uploads/2026/08/linkedin-icon.svg"
							alt="LinkedIn"
							class="w-6 h-6">
					</a>
					@endif
					@if($author_instagram)
					<a
						href="{{ esc_url($author_instagram) }}"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="Instagram"
						class="hover:opacity-75 transition-opacity">
						<img
							src="/wp-content/uploads/2026/08/ig-icon.svg"
							alt="Instagram"
							class="w-6 h-6">
					</a>
					@endif
				</div>
				@endif
			</div>
		</div>
	</aside>
	<div class="__content-body w-full ">
		{!! the_content() !!}
	</div>
</div>
@php
$current_id = get_the_ID();
$categories = wp_get_post_categories($current_id);
$related_args = [
'category__in' => $categories,
'post__not_in' => [$current_id],
'posts_per_page' => 3,
'ignore_sticky_posts' => 1,
];
$related_query = new WP_Query($related_args);
@endphp

@if($related_query->have_posts())
<section class="related-posts bg-secondary-600 -spt -spb -smt">
	<div class="c-main">
		<h3 class="text-h3 mb-8 text-center">Przeczytaj również</h3>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			@while($related_query->have_posts())
			@php($related_query->the_post())
			<article @php(post_class(''))>
				<a class="radius group block h-full" href="{{ get_permalink() }}">
					<div class="__content relative bg-secondary-500 radius p-6 h-full flex flex-col justify-between">
						<div>
							@if (has_post_thumbnail())
							<div class="block overflow-hidden radius">
								<img src="{{ get_the_post_thumbnail_url(null, 'large') }}" alt="{{ get_the_title() }}" class="w-full img-s object-cover radius">
							</div>
							@endif
							<h6 class="mt-6 text-h7 text-black">
								{!! get_the_title() !!}
							</h6>
						</div>

						<p class="inline-flex items-center gap-2 mt-4 text-sm font-medium">
							Przeczytaj historię
							<x-icon.arrow-right class="__arrow inline w-3" />
						</p>
					</div>
				</a>
			</article>
			@endwhile
			@php(wp_reset_postdata())
		</div>
	</div>
</section>
@endif