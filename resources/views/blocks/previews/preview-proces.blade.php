<!--- proces preview --->

@php
$preview_steps = array_map(fn ($row) => [
	'title' => $row['card_title'] ?? null,
	'text' => $row['card_text'] ?? null,
	'image' => $row['card_image'] ?? null,
], (array) ($r_proces ?? []));
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Treść, zdjęcie i kafelki (proces)</div>
			<span class="acf-preview__slug">acf/proces</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_proces['title'] ?? null,
			'header' => $g_proces['header'] ?? null,
			'html' => $g_proces['txt'] ?? null,
			'image' => $g_proces['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_steps,
			'previewLabel' => 'Kroki',
		])
	</div>
</div>
