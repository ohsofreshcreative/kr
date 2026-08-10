<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class User extends Field
{
    /**
     * Pola dodatkowe dla użytkownika WordPressa.
     *
     * @return array
     */
    public function fields(): array
    {
        $user = new FieldsBuilder('user_fields', [
            'title' => 'Dane autora',
            'style' => 'default',
            'position' => 'normal',
        ]);

        $user
            ->setLocation('user_form', '==', 'all')

            ->addImage('author_image', [
                'label' => 'Zdjęcie autora',
                'instructions' => 'Zdjęcie wyświetlane przy wpisach autora.',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
            ])

            ->addUrl('author_linkedin', [
                'label' => 'LinkedIn',
                'instructions' => 'Link do profilu LinkedIn autora.',
            ])

            ->addUrl('author_instagram', [
                'label' => 'Instagram',
                'instructions' => 'Link do profilu Instagram autora.',
            ]);

        return [$user];
    }
}