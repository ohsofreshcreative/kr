<!--- effect preview --->

@php
$preview_works = array_map(fn ($post) => [
	'title' => get_the_title($post),
	'image' => ['ID' => get_post_thumbnail_id($post)],
], array_filter((array) ($selected_work_items ?? []), fn ($post) => $post instanceof \WP_Post));
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Sekcja - Efekty</div>
			<span class="acf-preview__slug">acf/effect</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_effect['title'] ?? null,
			'header' => $g_effect['header'] ?? null,
			'html' => $g_effect['text'] ?? null,
			'buttons' => [$g_effect['button1'] ?? null],
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_works,
			'previewLabel' => 'Realizacje',
		])
	</div>
</div>
