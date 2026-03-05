<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\DatePicker;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Fields\Wysiwyg;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Forms\Option;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class NoticeController extends ModuleController
{
    protected $moduleName = 'notices';

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Text::make()->field('audience')->title('Audience'))
            ->add(Text::make()->field('priority')->title('Priority'))
            ->add(Text::make()->field('expires_at')->title('Expires'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Select::make()
                ->name('audience')
                ->label('Target Audience')
                ->options(Option::fromArray([
                    'all'      => 'Everyone',
                    'parents'  => 'Parents Only',
                    'staff'    => 'Staff Only',
                    'students' => 'Students Only',
                ])),

            Select::make()
                ->name('priority')
                ->label('Priority Level')
                ->options(Option::fromArray([
                    'normal'    => 'Normal',
                    'important' => 'Important',
                    'urgent'    => 'Urgent',
                ])),

            Wysiwyg::make()
                ->name('body')
                ->label('Notice Body')
                ->toolbarOptions(['bold', 'italic', 'link', 'bulletList']),

            DatePicker::make()->name('expires_at')->label('Expires On (optional)'),
        ]);
    }
}
