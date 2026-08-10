<article @php(post_class('__card'))>

	<a class="rounded-2xl group" href="{{ get_permalink() }}">
		<div class="__content relative bg-secondary-500 radius p-6 h-full">
			@if (has_post_thumbnail())
			<div class="block radius overflow-hidden">
				<img src="{{ get_the_post_thumbnail_url(null, 'large') }}" alt="{{ get_the_title() }}" class="w-full img-s object-cover">
			</div>
			@endif
			<h6 class="mt-6 text-h7 text-black">
				{!! get_the_title() !!}
			</h6>
			<!--  <div class="mt-2">
            @php(the_excerpt())
        </div> -->
			<p href="{{ get_permalink() }}" class="inline-flex items-center gap-2   mt-4">
				Przeczytaj historię
				<x-icon.arrow-right class="__arrow  w-3" />
			</p>

		</div>
	</a>
</article>