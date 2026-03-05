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
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class EventController extends ModuleController
{
    protected $moduleName = 'events';

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Text::make()->field('start_date')->title('Date'))
            ->add(Text::make()->field('event_type')->title('Type'))
            ->add(Text::make()->field('venue')->title('Venue'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Select::make()
                ->name('event_type')
                ->label('Event Type')
                ->options(Option::fromArray([
                    'school'    => 'School Event',
                    'academic'  => 'Academic',
                    'sport'     => 'Sports',
                    'community' => 'Community',
                    'parents'   => 'Parents',
                ])),

            DatePicker::make()->name('start_date')->label('Start Date')->required(),
            DatePicker::make()->name('end_date')->label('End Date (if multi-day)'),
            Input::make()->name('start_time')->label('Start Time (e.g. 09:00)'),
            Input::make()->name('venue')->label('Venue / Location'),

            Checkbox::make()->name('all_day')->label('All-Day Event'),

            Wysiwyg::make()
                ->name('description')
                ->label('Event Description')
                ->translated()
                ->toolbarOptions(['bold', 'italic', 'link', 'bulletList']),

            Medias::make()->name('cover')->label('Event Cover Image'),
        ]);
    }
}
