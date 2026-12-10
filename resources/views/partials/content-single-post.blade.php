@php
	/*
	 * Pojedynczy wpis bloga (frame Figmy „Blog - single” 71750:6470).
	 * Dane: tytuł, obrazek wyróżniający, treść, autor (pola app/Fields/User.php), data,
	 * box CTA (app/Fields/PostFields.php), powiązane wpisy z tej samej kategorii.
	 */
	$authorId = get_the_author_meta('ID');
	$authorImage = get_field('author_image', 'user_' . $authorId);
	$authorLinkedin = get_field('author_linkedin', 'user_' . $authorId);
	$authorInstagram = get_field('author_instagram', 'user_' . $authorId);

	$ctaHeader = get_field('post_cta_header');
	$ctaText = get_field('post_cta_text');
	$ctaButton = get_field('post_cta_button');
	$ctaImage = get_field('post_cta_image');

	$related = new WP_Query([
		'category__in' => wp_get_post_categories(get_the_ID()),
		'post__not_in' => [get_the_ID()],
		'posts_per_page' => 3,
		'ignore_sticky_posts' => true,
	]);
@endphp

{{-- Hero (71750:6472): tło primary-900, okruszki, h1 --}}
<section data-gsap-anim="section" class="hero-blog bg-primary-900 relative overflow-hidden">
	<img
		class="__bg-shape absolute top-1/2 -translate-y-1/2 -right-2/5 w-275 max-w-none h-auto pointer-events-none z-0 hidden md:block"
		src="{{ get_template_directory_uri() }}/resources/images/circle-white.svg"
		alt="" />
	<div class="__wrapper c-main relative z-10 -spt -spb">
		<div data-gsap-element="bread" class="__breadcrumb mb-18">
			@if(function_exists('yoast_breadcrumb'))
			{!! yoast_breadcrumb('<p id="breadcrumbs">', '</p>') !!}
			@endif
		</div>
		<div class="relative lg:max-w-250">
			<img
				class="h-20 md:h-24 lg:h-32 w-auto pointer-events-none absolute z-0 -top-10 right-0 md:-top-16 md:right-auto md:-left-36 lg:-top-20 lg:-left-44"
				src="/wp-content/uploads/2026/08/book.svg"
				alt="" />
			<h1 data-gsap-element="header" class="text-h3 !text-secondary m-0 relative z-10">
				{!! get_the_title() !!}
			</h1>
		</div>
	</div>
</section>

<section class="b-post-single relative overflow-hidden bg-white -spt">
	<img
		class="absolute top-1/2 -translate-y-1/2 -left-90 w-200 h-auto max-w-none pointer-events-none z-0 hidden lg:block"
		src="{{ get_template_directory_uri() }}/resources/images/kr.svg"
		alt="" />
	<div class="c-main relative z-10">
		@if(has_post_thumbnail())
		{{-- Zdjęcie 1280×488 (71750:6502) --}}
		<figure data-gsap-element="image" class="m-0 mb-6 overflow-hidden radius">
			{!! get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'w-full h-80 lg:h-122 object-cover']) !!}
		</figure>
		@endif

		<div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
			{{-- Autor (kolumna 296 px) --}}
			<aside class="author-sidebar flex flex-col gap-6 max-w-75 lg:max-w-none">
				@if(!empty($authorImage['url']))
				<div class="overflow-hidden radius w-full aspect-4/3">
					<img src="{{ $authorImage['url'] }}" alt="{{ $authorImage['alt'] ?: get_the_author() }}" class="w-full h-full object-cover">
				</div>
				@endif
				<div class="flex flex-col gap-3">
					<div>
						<span class="block text-sm font-header text-third-300">Autorka</span>
						<span class="text-lg">{{ get_the_author() }}</span>
					</div>
					<div>
						<span class="block text-sm font-header text-third-300">Data publikacji</span>
						<time datetime="{{ get_the_date('c') }}" class="text-lg">{{ get_the_date('d.m.Y') }}</time>
					</div>
					@if($authorLinkedin || $authorInstagram)
					<div class="flex gap-2 mt-1">
						@if($authorLinkedin)
						<a href="{{ esc_url($authorLinkedin) }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="hover:opacity-75 transition-opacity">
							<img src="/wp-content/uploads/2026/08/linkedin-icon.svg" alt="" class="w-6 h-6">
						</a>
						@endif
						@if($authorInstagram)
						<a href="{{ esc_url($authorInstagram) }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="hover:opacity-75 transition-opacity">
							<img src="/wp-content/uploads/2026/08/ig-icon.svg" alt="" class="w-6 h-6">
						</a>
						@endif
					</div>
					@endif
				</div>
			</aside>

			{{-- Treść (kolumna 953 px) --}}
			<div class="lg:col-span-3 flex flex-col gap-20 pb-26">
				<div id="tresc" class="__entry __post-entry">
					<div class="__content-body w-full">
						{!! apply_filters('the_content', get_the_content()) !!}
					</div>
				</div>

				@if($ctaHeader)
				{{-- Box CTA (71750:6601) --}}
				<div class="__post-cta relative overflow-hidden radius bg-primary-900 grid grid-cols-1 md:grid-cols-3">
					<div class="relative z-10 md:col-span-2 p-8 lg:p-12 flex flex-col items-start gap-4">
						<h2 class="text-h5 !text-white m-0">{{ $ctaHeader }}</h2>
						@if($ctaText)
						<p class="!text-white text-sm m-0">{{ $ctaText }}</p>
						@endif
						@if(!empty($ctaButton['url']))
						<x-button :href="$ctaButton['url']" variant="white" class="mt-4" :target="$ctaButton['target'] ?: null">
							{{ $ctaButton['title'] }}
						</x-button>
						@endif
					</div>
					@if(!empty($ctaImage['url']))
					<div class="relative h-60 md:h-auto">
						<img src="{{ $ctaImage['url'] }}" alt="{{ $ctaImage['alt'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover object-top">
						<div class="absolute inset-0 bg-linear-to-b md:bg-linear-to-r from-primary-900 to-transparent to-50%"></div>
					</div>
					@endif
				</div>
				@endif
			</div>
		</div>
	</div>
</section>

@if($related->have_posts())
{{-- Przeczytaj również (71750:6609): tło secondary-150 --}}
<section class="related-posts bg-secondary-150 -spt -spb">
	<div class="c-main">
		<h2 class="text-h4 text-center m-0 mb-16">Przeczytaj również</h2>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
			@while($related->have_posts())
			@php($related->the_post())
			<article @php(post_class(''))>
				<a class="group block h-full radius" href="{{ get_permalink() }}">
					<div class="relative bg-secondary radius p-4 h-full flex flex-col justify-between gap-4">
						<div>
							@if(has_post_thumbnail())
							<div class="overflow-hidden radius">
								<img src="{{ get_the_post_thumbnail_url(null, 'large') }}" alt="" class="w-full h-44 object-cover transition-transform duration-300 group-hover:scale-105">
							</div>
							@endif
							<h3 class="mt-6 text-h7 text-body m-0">{!! get_the_title() !!}</h3>
						</div>
						<span class="inline-flex items-center gap-2 text-sm font-medium text-body">
							Przeczytaj historię
							<x-icon.arrow-right class="__arrow inline w-3" />
						</span>
					</div>
				</a>
			</article>
			@endwhile
			@php(wp_reset_postdata())
		</div>
	</div>
</section>
@endif
