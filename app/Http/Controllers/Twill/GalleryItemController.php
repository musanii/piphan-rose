<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\Checkbox;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Medias;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Forms\Option;
use A17\Twill\Services\Listings\Columns\Boolean;
use A17\Twill\Services\Listings\Columns\Image;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class GalleryItemController extends ModuleController
{
    protected $moduleName = 'gallery-items';

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Image::make()->field('photo')->crop('default'))
            ->add(Text::make()->field('category')->title('Category'))
            ->add(Boolean::make()->field('featured')->title('Featured'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Medias::make()->name('photo')->label('Photo')->required(),

            Select::make()
                ->name('category')
                ->label('Gallery Category')
                ->options(Option::fromArray([
                    'campus'    => 'Campus',
                    'sports'    => 'Sports & Athletics',
                    'arts'      => 'Arts & Drama',
                    'academics' => 'Academics',
                    'events'    => 'Events',
                    'community' => 'Community',
                ])),

            Input::make()->name('caption')->label('Photo Caption')->type('textarea'),
            Checkbox::make()->name('featured')->label('Feature on Homepage Gallery'),
        ]);
    }
}
