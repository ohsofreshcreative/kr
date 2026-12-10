<!--- overview preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tekst oraz boczny box</div>
			<span class="acf-preview__slug">acf/overview</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_overview['header'] ?? null,
			'html' => $g_overview['text'] ?? null,
			'subheader' => $box_title ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_box ?? [],
			'previewLabel' => 'Boxy',
		])
	</div>
</div>
