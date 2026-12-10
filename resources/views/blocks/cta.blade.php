@if (!empty($block->preview))
	@include('blocks.previews.preview-cta')
@else
<!-- cta  -->
<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-cta relative' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>
	<div class="__wrapper relative overflow-hidden -spt -spb">
		@if (!empty($g_octa['image']['url']))
		<figure class="absolute inset-0 m-0 z-0">
			<picture>
				<img src="{{ $g_octa['image']['url'] }}" alt="" class="w-full h-full object-cover object-right">
			</picture>
		</figure>
		@endif
		<div class="absolute inset-0 bg-primary-900/80"></div>
		<div class="__inside c-main flex flex-col md:grid md:grid-cols-2 gap-6 md:gap-12 relative z-20 items-stretch">
			<div class="__content h-full radius bg-card-100 p-6 sm:p-8 lg:p-10 relative flex flex-col  overflow-hidden">

				<div class="relative z-10">
					@if (!empty($g_octa['header']))
					<p data-gsap-element="header"
						@class([ 'block ' , 'text-h3'=> $variant === 'contact', // Wariant 2
						'text-h4' => $variant !== 'contact', // Wariant 1
						])>
						{{ $g_octa['header'] }}
					</p>
					@endif

					@if (!empty($g_octa['txt']))
					<div data-gsap-element="txt" class="my-6">
						{!! $g_octa['txt'] !!}
					</div>
					@endif
				</div>
				<!-- wariant 2 z img radius full-->
				@if($variant === 'contact')
				<div class="__contact-pills flex flex-col-reverse xl:flex-row items-start gap-4 relative z-10 w-full ">
					@if(!empty($person_avatar['url']))
					<div class="w-28 h-28 rounded-full overflow-hidden flex-shrink-0">
						<img src="{{ $person_avatar['url'] }}" alt="{{ $person_avatar['alt'] ?? '' }}" class="w-full h-full object-cover">
					</div>
					@endif
					<div class="flex flex-col gap-4 w-full">
						@if (!empty($g_octa['mail']))
						<div class="bg-white border border-primary radius p-4 flex items-center w-full">
							<a href="mailto:{{ $g_octa['mail'] }}" class="__mail text-sm lg:text-lg">
								{{ $g_octa['mail'] }}
							</a>
						</div>
						@endif
						@if (!empty($g_octa['phone']))
						<div class="bg-white border border-primary radius p-4 flex items-center w-full">
							<a href="tel:{{ preg_replace('/[^0-9+]/', '', $g_octa['phone']) }}" class="__phone text-sm lg:text-lg">
								{{ $g_octa['phone'] }}
							</a>
						</div>
						@endif
					</div>
				</div>
				<!-- wariant 1 domyslny -->
				@else
				<div class="__contact-default relative z-10 flex flex-col gap-3">
					@if (!empty($g_octa['phone']))
					<a href="tel:{{ preg_replace('/[^0-9+]/', '', $g_octa['phone']) }}" data-gsap-element="phone" class="__phone">
						{{ $g_octa['phone'] }}
					</a>
					@endif
					@if (!empty($g_octa['mail']))
					<a href="mailto:{{ $g_octa['mail'] }}" data-gsap-element="mail" class="__mail">
						{{ $g_octa['mail'] }}
					</a>
					@endif
				</div>
				<img class="w-64 -bottom-6 -right-6 z-0 absolute pointer-events-none " src="{{ get_template_directory_uri() }}/resources/images/large_phone.svg" alt="" />
				@endif
			</div>
			@if ($form)
			<div data-gsap-element="form" class="h-full bg-secondary radius p-6 sm:p-8 lg:p-10 flex flex-col justify-center">
				@if(!empty($g_octa['title']))
				<h3 class="!text-primary mb-6 text-h5 lg:text-h4">{!! $g_octa['title'] !!}</h3>
				@endif

				@if(!empty($g_octa['shortcode']))
				{!! do_shortcode($g_octa['shortcode']) !!}
				@endif
			</div>
			@endif
		</div>
	</div>
</section>
@endif
