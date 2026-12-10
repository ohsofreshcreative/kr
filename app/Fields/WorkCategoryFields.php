<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class WorkCategoryFields extends Field
{
	/**
	 * Pola terminu work_category — banner i CTA archiwum kategorii realizacji
	 * (resources/views/taxonomy-work_category.blade.php, frame Figmy „Case studies” 71750:6081).
	 * Tekst bannera = opis terminu, lista = realizacje z terminu.
	 */
	public function fields(): array
	{
		$term = new FieldsBuilder('work_category_fields', [
			'title'    => 'Strona kategorii realizacji',
			'position' => 'normal',
		]);

		$term
			->setLocation('taxonomy', '==', 'work_category')
			->addText('banner_header', [
				'label'        => 'Nagłówek bannera',
				'instructions' => 'Puste = nazwa kategorii. Tekst pod nagłówkiem = opis kategorii.',
			])
			->addImage('banner_icon', [
				'label'         => 'Ikona obok nagłówka',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
			])
			->addText('cta_header', [
				'label'        => 'Nagłówek CTA',
				'instructions' => 'Puste = nagłówek z Opcji CTA.',
			])
			->addWysiwyg('cta_txt', [
				'label'        => 'Tekst CTA',
				'instructions' => 'Puste = tekst z Opcji CTA.',
				'toolbar'      => 'basic',
				'media_upload' => 0,
			]);

		return [$term];
	}
}
