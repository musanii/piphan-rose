<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\DatePicker;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Fields\Wysiwyg;
use A17\Twill\Services\Forms\Fields\Checkbox;
use A17\Twill\Services\Forms\Fields\Medias;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Forms\Option;
use A17\Twill\Services\Listings\Columns\Boolean;
use A17\Twill\Services\Listings\Columns\Image;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class NewsController extends ModuleController
{
    protected $moduleName = 'news';
    protected $titleColumnKey = 'title';

    protected function setUpController(): void
    {
        $this->setModuleName('news');
        $this->enableBulkPublish();
        $this->enableBulkDelete();
        $this->enableReorder();
    }

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Image::make()->field('thumbnail')->crop('default'))
            ->add(Text::make()->field('category')->title('Category'))
            ->add(Text::make()->field('published_at')->title('Published Date'))
            ->add(Boolean::make()->field('featured')->title('Featured'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            // Hero image
            Medias::make()->name('thumbnail')->label('Thumbnail Image'),

            // Category & date
            Select::make()
                ->name('category')
                ->label('Category')
                ->options(Option::fromArray([
                    'news'         => 'General News',
                    'achievement'  => 'Achievement',
                    'announcement' => 'Announcement',
                    'academics'    => 'Academics',
                    'sports'       => 'Sports',
                    'admissions'   => 'Admissions',
                    'facilities'   => 'Facilities',
                ])),

            DatePicker::make()->name('published_at')->label('Publication Date'),

            Checkbox::make()->name('featured')->label('Feature on Homepage'),

            // Content
            Input::make()
                ->name('excerpt')
                ->label('Excerpt / Summary')
                ->translated()
                ->type('textarea')
                ->maxLength(400),

            Wysiwyg::make()
                ->name('content')
                ->label('Full Article Content')
                ->translated()
                ->toolbarOptions(['bold', 'italic', 'link', 'heading', 'bulletList', 'orderedList', 'image']),
        ]);
    }
}
