<!--- impact preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tekst oraz zdjęcie</div>
			<span class="acf-preview__slug">acf/impact</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_impact['title'] ?? null,
			'header' => $g_impact['header'] ?? null,
			'html' => $g_impact['text'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_before ?? [],
			'previewLabel' => $before_title ?: 'Przed',
		])
		@include('partials.block-preview-items', [
			'previewItems' => $r_after ?? [],
			'previewLabel' => $after_title ?: 'Po',
		])
	</div>
</div>
