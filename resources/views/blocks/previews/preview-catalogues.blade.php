<!--- catalogues preview --->

@php
$preview_documents = [];
foreach ((array) ($r_catalogues ?? []) as $group) {
	foreach ((array) ($group['group_items'] ?? []) as $item) {
		$preview_documents[] = ['title' => $item['title'] ?? null, 'text' => $group['group_title'] ?? null];
	}
}
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Katalogi</div>
			<span class="acf-preview__slug">acf/catalogues</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-items', [
			'previewItems' => $preview_documents,
			'previewLabel' => 'Dokumenty',
			'previewLimit' => 8,
		])
	</div>
</div>
