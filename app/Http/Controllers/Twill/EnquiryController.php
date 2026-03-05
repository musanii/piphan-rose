<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\Checkbox;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Listings\Columns\Boolean;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class EnquiryController extends ModuleController
{
    protected $moduleName = 'enquiries';

    // Read-only — enquiries come from contact form, not created in admin
    protected $disableCreate = true;

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Text::make()->field('email')->title('Email'))
            ->add(Text::make()->field('enquiry_type')->title('Type'))
            ->add(Boolean::make()->field('read')->title('Read'))
            ->add(Boolean::make()->field('replied')->title('Replied'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Input::make()->name('first_name')->label('First Name')->disabled(),
            Input::make()->name('last_name')->label('Last Name')->disabled(),
            Input::make()->name('email')->label('Email')->type('email')->disabled(),
            Input::make()->name('phone')->label('Phone')->disabled(),
            Input::make()->name('enquiry_type')->label('Type')->disabled(),
            Input::make()->name('message')->label('Message')->type('textarea')->disabled(),

            Checkbox::make()->name('read')->label('Marked as Read'),
            Checkbox::make()->name('replied')->label('Marked as Replied'),

            Input::make()
                ->name('admin_notes')
                ->label('Admin Notes (internal)')
                ->type('textarea'),
        ]);
    }
}
