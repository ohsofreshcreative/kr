@if ($block->preview)
	@include('blocks.previews.preview-catalogues')
@else
@php

$groups = [];
if (!empty($r_catalogues)) {
foreach ($r_catalogues as $i => $group) {
$slug = sanitize_title($group['group_title'] ?? 'group') . '-' . $i;
$items = [];
if (!empty($group['group_items'])) {
foreach ($group['group_items'] as $item) {
$thumbnail_url = !empty($item['file']['ID']) ? \App\get_pdf_thumbnail_url($item['file']['ID']) : '';
$items[] = [
'title' => $item['title'] ?? '',
'file_url' => $item['file']['url'] ?? '',
'thumbnail' => $thumbnail_url,
];
}
}
$groups[] = [
'title' => $group['group_title'] ?? '',
'slug' => $slug,
'items' => $items,
];
}
}
@endphp

<!--- CATALOGUES --->

<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 'b-catalogues relative' ,
    '-smt' => $layout !== 'list',
    '-spt -spb' => $layout === 'list',
    $sectionClass=> filled($sectionClass),
    $section_class => filled($section_class),
    $background => filled($background) && $background !== 'none',
    ])>
	<div class="__wrapper c-main relative">

		@if (!empty($groups))

		@if (count($groups) > 1)
		<div class="__group-nav flex flex-wrap gap-4 pb-4">
			@foreach ($groups as $group)
			<x-button
				href="#{{ $group['slug'] }}"
				variant="secondary"
				class=""
				data-gsap-element="btn">
				{{ $group['title'] }}
			</x-button>
			@endforeach
		</div>
		@endif

		@if ($layout === 'list')
		{{-- Układ listy (Figma „Certyfikaty” 71750:6703): nagłówek + wiersze „nazwa · Podgląd · oko” --}}
		<div class="flex flex-col gap-20">
			@foreach ($groups as $group)
			<div class="__group" id="{{ $group['slug'] }}">
				<h2 data-gsap-element="header" class="text-h4 m-0 mb-12">{{ $group['title'] }}</h2>

				@if (!empty($group['items']))
				<ul class="__list flex flex-col gap-6 m-0 p-0 list-none">
					@foreach ($group['items'] as $item)
					<li data-gsap-element="item">
						@if ($item['file_url'])
						<a href="{{ $item['file_url'] }}" target="_blank" rel="noopener" class="__row group flex items-center justify-between gap-6 min-h-20 bg-white border border-primary-300 radius px-8 py-4 transition-colors hover:border-primary">
						@else
						<div class="__row flex items-center justify-between gap-6 min-h-20 bg-white border border-primary-300 radius px-8 py-4">
						@endif
							<span class="text-h7 text-body">{{ $item['title'] }}</span>
							<span class="flex items-center gap-4 shrink-0">
								<span class="__preview text-h7 text-body">Podgląd</span>
								<img class="w-12 h-12 transition-transform group-hover:scale-110" src="{{ get_template_directory_uri() }}/resources/images/eye.svg" alt="" />
							</span>
						@if ($item['file_url'])
						</a>
						@else
						</div>
						@endif
					</li>
					@endforeach
				</ul>
				@endif
			</div>
			@endforeach
		</div>
		@else

		@foreach ($groups as $group)
		<div class="__group pt-10" id="{{ $group['slug'] }}">
			<h3 class="mb-10">{{ $group['title'] }}</h3>

			@if (!empty($group['items']))
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
				@foreach ($group['items'] as $item)
				<a href="{{ $item['file_url'] }}" target="_blank" class="catalogue-item">
					<div class="__card relative bg-white p-10 h-full flex flex-col">
						@if ($item['thumbnail'])
						<img class="__thumb object-cover border border-primary/10 h-80 w-auto m-auto mb-4" src="{{ $item['thumbnail'] }}" alt="{{ $item['title'] }}" loading="lazy">
						@endif
						<p class="text-xl text-center">{{ $item['title'] }}</p>
						<img class="__btn m-auto mt-4" src="{{ get_template_directory_uri() }}/resources/images/download.svg" alt="Download" />
					</div>
				</a>
				@endforeach
			</div>
			@endif
		</div>
		@endforeach
		@endif

		@endif

	</div>
</section>
@endif
