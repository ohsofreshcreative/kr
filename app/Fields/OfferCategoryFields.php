<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class OfferCategoryFields extends Field
{
	/**
	 * Pola terminu offer_category — sekcje archiwum kategorii usług
	 * (resources/views/taxonomy-offer_category.blade.php, frame Figmy „Offer” 71750:5593).
	 * Tytuł bannera = nazwa terminu, tekst bannera = opis terminu, lista usług = wpisy offer z terminu.
	 */
	public function fields(): array
	{
		$term = new FieldsBuilder('offer_category_fields', [
			'title'    => 'Sekcje strony kategorii usług',
			'position' => 'normal',
		]);

		$term
			->setLocation('taxonomy', '==', 'offer_category')

			->addTab('Banner', ['placement' => 'top'])
			->addImage('banner_image', [
				'label'         => 'Zdjęcie bannera',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			])
			->addImage('banner_icon', [
				'label'         => 'Ikona nad nagłówkiem',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
			])
			->addLink('banner_button1', [
				'label'         => 'Przycisk 1',
				'return_format' => 'array',
			])
			->addLink('banner_button2', [
				'label'         => 'Przycisk 2',
				'return_format' => 'array',
			])

			->addTab('Ścieżki współpracy', ['placement' => 'top'])
			->addGroup('g_partnership', ['label' => ''])
				->addText('header', ['label' => 'Nagłówek'])
				->addTextarea('text', ['label' => 'Tekst', 'rows' => 3])
			->endGroup()
			->addRepeater('r_partnership', [
				'label'        => 'Kafelki',
				'layout'       => 'block',
				'max'          => 4,
				'button_label' => 'Dodaj kafelek',
			])
				->addImage('image', [
					'label'         => 'Ikona',
					'return_format' => 'array',
					'preview_size'  => 'thumbnail',
				])
				->addText('title', ['label' => 'Tytuł'])
				->addTextarea('text', ['label' => 'Tekst', 'rows' => 3])
				->addLink('button', ['label' => 'Przycisk', 'return_format' => 'array'])
			->endRepeater()

			->addTab('Lista usług', ['placement' => 'top'])
			->addGroup('g_services', [
				'label'        => '',
				'instructions' => 'Usługi są pobierane automatycznie z wpisów przypisanych do tej kategorii.',
			])
				->addText('title', ['label' => 'Nadtytuł'])
				->addText('header', ['label' => 'Nagłówek'])
			->endGroup()

			->addTab('FAQ', ['placement' => 'top'])
			->addGroup('g_faq', ['label' => ''])
				->addText('title', ['label' => 'Nadtytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addImage('image', [
					'label'         => 'Zdjęcie',
					'return_format' => 'array',
					'preview_size'  => 'thumbnail',
				])
			->endGroup()
			->addRepeater('r_faq', [
				'label'        => 'Pytania',
				'layout'       => 'block',
				'button_label' => 'Dodaj pytanie',
			])
				->addText('title', ['label' => 'Pytanie'])
				->addWysiwyg('txt', [
					'label'        => 'Odpowiedź',
					'toolbar'      => 'basic',
					'media_upload' => 0,
				])
			->endRepeater()

			->addTab('CTA', ['placement' => 'top'])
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
