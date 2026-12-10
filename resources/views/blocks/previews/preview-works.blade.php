<!--- works preview --->

@php
$preview_works = array_map(fn ($item) => [
	'title' => $item['title'] ?? null,
	'image_url' => $item['image'] ?? null,
], (array) ($work_items ?? []));
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Realizacje</div>
			<span class="acf-preview__slug">acf/works</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_works['title'] ?? null,
			'header' => $g_works['header'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_works,
			'previewLabel' => 'Realizacje',
		])
	</div>
</div>
