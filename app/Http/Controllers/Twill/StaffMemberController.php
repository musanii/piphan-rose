<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\Checkbox;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Medias;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Fields\Wysiwyg;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Forms\Option;
use A17\Twill\Services\Listings\Columns\Boolean;
use A17\Twill\Services\Listings\Columns\Image;
use A17\Twill\Services\Listings\Columns\Text;
use A17\Twill\Services\Listings\TableColumns;

class StaffMemberController extends ModuleController
{
    protected $moduleName = 'staff-members';

    public function getIndexTableColumns(): TableColumns
    {
        return parent::getIndexTableColumns()
            ->add(Image::make()->field('portrait')->crop('default'))
            ->add(Text::make()->field('role')->title('Role'))
            ->add(Text::make()->field('department')->title('Department'))
            ->add(Boolean::make()->field('is_leadership')->title('Leadership'));
    }

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Medias::make()->name('portrait')->label('Profile Photo'),

            Input::make()->name('role')->label('Job Title / Role')->required(),

            Select::make()
                ->name('department')
                ->label('Department')
                ->options(Option::fromArray([
                    'Leadership'    => 'School Leadership',
                    'Mathematics'   => 'Mathematics',
                    'Sciences'      => 'Sciences',
                    'English'       => 'English & Literature',
                    'Humanities'    => 'Humanities & Social Studies',
                    'Languages'     => 'Languages (Kiswahili/French)',
                    'Arts'          => 'Arts & Music',
                    'PE'            => 'Physical Education',
                    'ICT'           => 'ICT & Innovation',
                    'Counselling'   => 'Counselling & Welfare',
                    'Admin'         => 'Administration',
                ])),

            Input::make()->name('qualification')->label('Qualifications (e.g. BSc Education, UoN)'),
            Input::make()->name('email')->label('Work Email')->type('email'),

            Checkbox::make()->name('is_leadership')->label('Show in Leadership Team section'),

            Wysiwyg::make()
                ->name('bio')
                ->label('Staff Biography')
                ->toolbarOptions(['bold', 'italic', 'link', 'bulletList']),
        ]);
    }
}
