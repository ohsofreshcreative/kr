<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class OfferFields extends Field
{
	public function fields(): array
	{
		$offer = new FieldsBuilder('offer_fields', [
			'title'    => 'Ustawienia oferty',
			'style'    => 'seamless',
			'position' => 'side',
		]);

		$offer
			->setLocation('post_type', '==', 'offer')
				->or('post_type', '==', 'private_offer')
			->addImage('offer_icon', [
				'label'         => 'Ikona',
				'instructions'  => 'Dodaj ikonę (SVG, PNG) wyświetlaną nad tytułem oferty.',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
				'allow_null'    => 1,
			]);

		return [$offer, $this->sections()];
	}

	/**
	 * Sekcje szablonu pojedynczej oferty (partials/content-single-offer).
	 * Puste sekcje nie są wyświetlane; bez wypełnionych sekcji szablon pokazuje treść wpisu.
	 */
	private function sections(): FieldsBuilder
	{
		$wysiwyg = ['tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => false];

		$s = new FieldsBuilder('offer_sections', [
			'title'      => 'Sekcje oferty',
			'position'   => 'normal',
			'menu_order' => 10,
		]);

		$s->setLocation('post_type', '==', 'offer')
			->or('post_type', '==', 'private_offer');

		// Banner
		$s->addTab('tab_banner', ['label' => 'Banner'])
			->addText('banner_title', [
				'label'        => 'Tytuł w bannerze',
				'instructions' => 'Puste = tytuł wpisu.',
			])
			->addTextarea('banner_text', [
				'label'     => 'Opis w bannerze',
				'rows'      => 3,
				'new_lines' => 'wpautop',
			])
			->addLink('banner_button', [
				'label'         => 'Przycisk w bannerze',
				'instructions'  => 'Tytuł bannera = tytuł wpisu, zdjęcie = obrazek wyróżniający.',
				'return_format' => 'array',
			]);

		// Wyzwania (widok bloku cards)
		$s->addTab('tab_cards', ['label' => 'Wyzwania'])
			->addGroup('g_cards', ['label' => ''])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addTextarea('text', ['label' => 'Opis', 'rows' => 3])
			->endGroup()
			->addRepeater('r_cards', ['label' => 'Kafelki', 'layout' => 'table', 'button_label' => 'Dodaj kafelek'])
				->addImage('image', ['label' => 'Ikona', 'return_format' => 'array', 'preview_size' => 'thumbnail'])
				->addText('title', ['label' => 'Nagłówek'])
				->addTextarea('text', ['label' => 'Opis', 'rows' => 3])
			->endRepeater();

		// Na czym polega projekt (widok bloku mission)
		$s->addTab('tab_mission', ['label' => 'Opis projektu'])
			->addGroup('g_mission', ['label' => ''])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addWysiwyg('list', array_merge($wysiwyg, ['label' => 'Lista pod nagłówkiem']))
				->addWysiwyg('txt', array_merge($wysiwyg, ['label' => 'Treść']))
				->addImage('image', ['label' => 'Obraz', 'return_format' => 'array', 'preview_size' => 'medium'])
			->endGroup();

		// Przed / po projekcie (widok bloku impact)
		$s->addTab('tab_impact', ['label' => 'Przed / po'])
			->addGroup('g_impact', ['label' => ''])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addTextarea('text', ['label' => 'Opis', 'rows' => 3, 'new_lines' => 'wpautop'])
			->endGroup()
			->addText('before_title', ['label' => 'Nagłówek tabeli „przed”', 'wrapper' => ['width' => 50]])
			->addText('after_title', ['label' => 'Nagłówek tabeli „po”', 'wrapper' => ['width' => 50]])
			->addRepeater('r_before', ['label' => 'Przed', 'layout' => 'table', 'button_label' => 'Dodaj punkt', 'wrapper' => ['width' => 50]])
				->addText('text', ['label' => 'Tekst'])
			->endRepeater()
			->addRepeater('r_after', ['label' => 'Po', 'layout' => 'table', 'button_label' => 'Dodaj punkt', 'wrapper' => ['width' => 50]])
				->addText('text', ['label' => 'Tekst'])
			->endRepeater();

		// Proces (widok bloku proces)
		$s->addTab('tab_proces', ['label' => 'Proces'])
			->addGroup('g_proces', ['label' => ''])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addWysiwyg('txt', array_merge($wysiwyg, ['label' => 'Treść']))
			->endGroup()
			->addRepeater('r_proces', ['label' => 'Kroki', 'layout' => 'table', 'button_label' => 'Dodaj krok'])
				->addImage('card_image', ['label' => 'Ikona', 'return_format' => 'array', 'preview_size' => 'thumbnail'])
				->addText('card_title', ['label' => 'Nagłówek'])
				->addTextarea('card_text', ['label' => 'Opis', 'rows' => 3])
				->addSelect('card_background', [
					'label'         => 'Kolor tła',
					'choices'       => [
						'bg-secondary'   => 'Secondary (EEFFDB)',
						'bg-primary-50'  => 'Primary 50 (E3F0D5)',
						'bg-primary-100' => 'Primary 100 (C6DFAD)',
						'bg-primary-200' => 'Primary 200 (B8D696)',
						'bg-primary-300' => 'Primary 300 (96B773)',
					],
					'default_value' => 'bg-secondary',
				])
			->endRepeater();

		// Realizacje (widok bloku effect)
		$s->addTab('tab_effect', ['label' => 'Realizacje'])
			->addGroup('g_effect', ['label' => ''])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addWysiwyg('text', array_merge($wysiwyg, ['label' => 'Treść']))
				->addLink('button1', ['label' => 'Przycisk', 'return_format' => 'array'])
			->endGroup()
			->addRelationship('selected_work_items', [
				'label'         => 'Wybrane realizacje',
				'instructions'  => 'Puste = 2 najnowsze realizacje.',
				'post_type'     => ['work'],
				'filters'       => ['search'],
				'return_format' => 'object',
				'max'           => 2,
			]);

		// FAQ (widok bloku faq)
		$s->addTab('tab_faq', ['label' => 'FAQ'])
			->addGroup('g_faq', ['label' => ''])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
			->endGroup()
			->addRepeater('r_faq', ['label' => 'Pytania', 'layout' => 'block', 'button_label' => 'Dodaj pytanie'])
				->addText('title', ['label' => 'Pytanie'])
				->addWysiwyg('txt', array_merge($wysiwyg, ['label' => 'Odpowiedź']))
			->endRepeater();

		// CTA (widok bloku cta, treść domyślna z Opcji)
		$s->addTab('tab_cta', ['label' => 'CTA'])
			->addText('cta_header', ['label' => 'Nagłówek', 'instructions' => 'Puste = treść z Opcji CTA.'])
			->addWysiwyg('cta_txt', array_merge($wysiwyg, ['label' => 'Treść']));

		return $s;
	}
}
