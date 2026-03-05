<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\BlockEditor;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Medias;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Forms\Option;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class ProgrammeController extends ModuleController
{
    protected $moduleName = 'programmes';

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Text::make()->field('level')->title('Level'))
            ->add(Text::make()->field('age_range')->title('Age Range'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Medias::make()->name('cover')->label('Programme Cover Image'),

            Select::make()
                ->name('level')
                ->label('Education Level')
                ->required()
                ->options(Option::fromArray([
                    'ecd'             => 'Early Childhood (ECD)',
                    'primary'         => 'Primary School',
                    'secondary'       => 'Secondary School',
                    'extracurricular' => 'Co-Curricular / Extra',
                ])),

            Input::make()->name('icon_emoji')->label('Icon Emoji (e.g. 🌱)')->maxLength(5),
            Input::make()->name('age_range')->label('Age Range (e.g. Ages 3–6)'),
            Input::make()->name('color_class')->label('Colour Class (blue/green/purple/gold)'),

            Input::make()
                ->name('excerpt')
                ->label('Short Description')
                ->translated()
                ->type('textarea')
                ->maxLength(250),

            BlockEditor::make()
                ->label('Full Programme Content')
                ->blocks(['text', 'image', 'quote', 'accordion', 'cta']),
        ]);
    }
}
