@php
	/*
	 * Pojedyncza realizacja: banner, treść wpisu + box „Podsumowanie” (zajawka i pola
	 * z app/Fields/WorkFields.php), podobne realizacje (widok bloku effect) i CTA (Opcje).
	 */
	$base = ['section_id' => null, 'section_class' => null, 'sectionClass' => '!mt-0'];
	$thumbId = get_post_thumbnail_id();

	$client = get_field('work_client');
	$duration = get_field('work_duration');
	$scope = array_filter(array_map('trim', preg_split('/\R/', (string) get_field('work_scope'))));
	$summary = has_excerpt() ? get_the_excerpt() : '';

	$related = get_posts([
		'post_type' => 'work',
		'posts_per_page' => 2,
		'post__not_in' => [get_the_ID()],
		'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
	]);
@endphp

<article @php(post_class('work-single'))>
	@include('blocks.banner', array_merge($base, [
		'sectionClass' => '',
		'g_banner' => [
			'title' => html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8'),
			'image' => $thumbId ? [
				'url' => wp_get_attachment_image_url($thumbId, 'full'),
				'alt' => get_post_meta($thumbId, '_wp_attachment_image_alt', true),
			] : null,
		],
		'bgshape' => true,
		'background' => 'none',
	]))

	<section class="b-work-single relative overflow-hidden section-lighter">
		<div class="absolute -left-14 bottom-1/3 hidden lg:block w-28 h-28 rounded-full bg-primary-200 z-0 pointer-events-none"></div>
		<div class="c-main relative z-10">
			<div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-8 items-start">
				<div id="tresc" class="__entry __work-entry lg:col-span-2">
					{!! apply_filters('the_content', get_the_content()) !!}
				</div>

				@if($summary || $client || $duration || $scope)
				<aside class="relative lg:sticky lg:top-28">
					<div class="absolute -bottom-10 -left-10 w-28 h-28 rounded-full bg-primary-300 z-0 pointer-events-none"></div>
					<div class="relative z-10 bg-primary-800 border border-primary radius p-8 flex flex-col gap-6">
						@if($summary)
						<div class="flex flex-col gap-4">
							<h2 class="text-h5 !text-secondary m-0">Podsumowanie</h2>
							<p class="!text-white m-0">{{ $summary }}</p>
						</div>
						@endif
						@if($client || $duration || $scope)
						<dl @class(['flex flex-col gap-4 m-0', 'border-t border-secondary-900 pt-6' => $summary])>
							@if($client)
							<div class="flex flex-col gap-2">
								<dt class="font-header text-secondary">Klient</dt>
								<dd class="text-xl text-white m-0">{{ $client }}</dd>
							</div>
							@endif
							@if($duration)
							<div class="flex flex-col gap-2">
								<dt class="font-header text-secondary">Czas</dt>
								<dd class="text-xl text-white m-0">{{ $duration }}</dd>
							</div>
							@endif
							@if($scope)
							<div class="flex flex-col gap-2">
								<dt class="font-header text-secondary">Zakres</dt>
								<dd class="m-0">
									<ul class="flex flex-col gap-2 m-0 p-0 list-none">
										@foreach($scope as $item)
										<li class="flex items-center gap-2 text-xl text-white">
											<span class="w-1.5 h-1.5 rounded-full bg-primary-400 shrink-0"></span>{{ $item }}
										</li>
										@endforeach
									</ul>
								</dd>
							</div>
							@endif
						</dl>
						@endif
					</div>
				</aside>
				@endif
			</div>
		</div>
	</section>

	@if(!empty($related))
	@include('blocks.effect', array_merge($base, [
		'g_effect' => [
			'header' => 'Podobne realizacje',
			'button1' => ['url' => get_post_type_archive_link('work') ?: '/realizacje/', 'title' => 'Sprawdź wszystkie realizacje', 'target' => ''],
		],
		'selected_work_items' => $related,
		'show_excerpt' => false,
		'background' => 'section-brand',
	]))
	@endif

	@include('blocks.cta', array_merge($base, [
		'g_octa' => get_field('g_octa', 'option') ?: [],
		'form' => true,
		'variant' => 'default',
		'person_avatar' => null,
		'background' => 'none',
	]))
</article>
