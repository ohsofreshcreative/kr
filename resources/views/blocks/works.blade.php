@if (!empty($block->preview))
	@include('blocks.previews.preview-works')
@else
<!--- works --->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-works relative  overflow-hidden' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])
	>

	<div class="c-main">
		@if(!empty($g_works['title']))
		<span class="m-title">{{ $g_works['title'] }}</span>
		@endif
		@if(!empty($g_works['header']))
		<h2 class="text-h2 text-center mb-12">
			{{ $g_works['header'] }}
		</h2>
		@endif
		<div
			x-data="{ active: 'all' }">
			@if(count($tabs))
			<div class="flex justify-center mb-12">
				<div class="flex flex-col sm:inline-flex sm:flex-row radius bg-secondary p-2 gap-2 w-full sm:w-auto">
					<button
						type="button"
						@click="active='all'"
						:class="active=='all'
                            ? 'bg-primary text-white'
                            : ' hover:bg-primary'"
						class="px-8 py-3 radius transition w-full sm:w-auto text-center">
						Wszystkie
					</button>
					@foreach($tabs as $tab)
					<button
						type="button"
						@click="active='{{ $tab['slug'] }}'"
						:class="active=='{{ $tab['slug'] }}'
                                ? 'bg-primary text-white'
                                : ' hover:bg-primary/10'"
						class="px-8 py-3 radius transition w-full sm:w-auto text-center">
						{{ $tab['name'] }}
					</button>
					@endforeach
				</div>
			</div>
			@endif
			<div class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
				@foreach($work_items as $item)
				<div
					x-show="active=='all' || {{ json_encode($item['categories']) }}.includes(active)"
					x-transition>
					<a
						href="{{ $item['url'] }}"
						class="group bg-secondary radius p-8 block h-full">
						@if($item['image'])
						<img
							src="{{ $item['image'] }}"
							alt="{{ $item['alt'] }}"
							class="w-full aspect-[16/9] object-cover radius mb-8">
						@endif
						<h3 class="text-h6 m-header group-hover:text-primary-300 transition">
							{{ $item['title'] }}
						</h3>

						<span class="inline-flex items-center gap-2 text-base">
							Przeczytaj historię
							<x-icon.arrow-right class="__arrow  w-3" />

						</span>
					</a>
				</div>
				@endforeach
			</div>
		</div>
	</div>
</section>
@endif
