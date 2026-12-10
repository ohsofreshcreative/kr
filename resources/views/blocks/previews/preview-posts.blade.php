<!--- posts preview --->

@php
$preview_posts = array_map(fn ($post) => [
	'title' => get_the_title($post),
	'image' => ['ID' => get_post_thumbnail_id($post)],
], array_filter((array) ($posts ?? []), fn ($post) => $post instanceof \WP_Post));
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Baza wiedzy - Ostatnie wpisy</div>
			<span class="acf-preview__slug">acf/posts</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $posts_settings['title'] ?? null,
			'text' => $posts_settings['text'] ?? null,
			'buttons' => [$posts_settings['button'] ?? null],
			'image' => $posts_settings['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_posts,
			'previewLabel' => 'Ostatnie wpisy',
		])
	</div>
</div>
