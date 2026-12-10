<!--- newsletter preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Newsletter</div>
			<span class="acf-preview__slug">acf/newsletter</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_newsletter['header'] ?? null,
			'html' => $g_newsletter['text'] ?? null,
			'image' => $g_newsletter['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>
