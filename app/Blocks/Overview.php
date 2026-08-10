<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionClasses;

class Overview extends Block
{
	public $name = 'Tekst oraz boczny box';
	public $description = 'overview';
	public $slug = 'overview';
	public $category = 'formatting';
	public $icon = 'align-pull-left';
	public $keywords = ['tresc', 'case', 'realizacja'];
	public $mode = 'edit';

	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => true,
		'customClassName' => true,
	];

	public function fields()
	{
		$overview = new FieldsBuilder('overview');

		$overview
			->setLocation('block', '==', 'acf/overview')

			->addText('block-title', [
				'label' => 'Tytuł',
				'required' => 0,
			])

			->addAccordion('accordion1', [
				'label' => 'Case study',
				'open' => false,
				'multi_expand' => true,
			])

			/*--- TAB #1 ---*/
			->addTab('Wyzwanie', ['placement' => 'top'])
			->addGroup('g_overview', [
				'label' => '',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- TAB #2 ---*/
			->addTab('Co chcieliśmy osiągnąć?', ['placement' => 'top'])
			->addGroup('g_overview2', [
				'label' => '',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- TAB #3 ---*/
			->addTab('Rozwiązania', ['placement' => 'top'])
			->addGroup('g_overview3', [
				'label' => '',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- TAB #4 ---*/
			->addTab('Rezultaty współpracy', ['placement' => 'top'])
			->addGroup('g_overview4', [
				'label' => '',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addRepeater('items', [
				'label' => 'Rezultaty',
				'layout' => 'table',
				'button_label' => 'Dodaj rezultat',
			])
			->addText('title', [
				'label' => 'Tytuł rezultatu',
			])
			->addTextarea('text', [
				'label' => 'Opis',
				'rows' => 3,
				'new_lines' => 'br',
			])
			->endRepeater()
			->endGroup()

			/*--- TAB #5 ---*/
			->addTab('Cytat', ['placement' => 'top'])
			->addGroup('g_overview5', [
				'label' => '',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- TAB #6 ---*/
			->addTab('Dlaczego ten projekt zakończył się sukcesem?', [
				'placement' => 'top',
			])
			->addGroup('g_overview6', [
				'label' => '',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- kafelki ---*/
			->addTab('Zielony box', ['placement' => 'top'])

			->addText('box_title', [
				'label' => 'Tytuł kolumny',
			])
			->addWysiwyg('box_text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])

			->addRepeater('r_box', [
				'label' => 'Elementy',
				'layout' => 'table',
				'button_label' => 'Dodaj element',
			])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endRepeater()

			/*--- USTAWIENIA ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])

			->addText('section_id', [
				'label' => 'ID',
			])

			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])

			->addTrueFalse('bgshape', [
				'label' => 'Kształt w tle',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('nolist', [
				'label' => 'Brak punktatorów',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => [
					'none' => 'Brak (domyślne)',
					'section-white' => 'Białe',
					'section-light' => 'Jasne',
					'section-brand' => 'Marki',
					'section-gradient' => 'Gradient',
					'section-dark' => 'Ciemne',
					'section-dark-green' => 'Ciemne Zielone',
					'section-lighter' => 'Jaśniejsze F0FAE6',
				],
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $overview;
	}

	public function with(): array
	{
		$fields = [

			'g_overview' => get_field('g_overview'),
			'g_overview2' => get_field('g_overview2'),
			'g_overview3' => get_field('g_overview3'),
			'g_overview4' => get_field('g_overview4'),
			'g_overview5' => get_field('g_overview5'),
			'g_overview6' => get_field('g_overview6'),


			'box_title' => get_field('box_title'),
			'box_text' => get_field('box_text'),
			'r_box' => get_field('r_box'),


			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'bgshape' => (bool) get_field('bgshape'),
			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),
			'nolist' => (bool) get_field('nolist'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
			'nolist' => 'no-list',
		]);

		return $fields;
	}
}
