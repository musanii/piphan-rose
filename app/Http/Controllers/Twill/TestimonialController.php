<?php

namespace App\Http\Controllers\Twill;

use A17\Twill\Http\Controllers\Admin\ModuleController;
use A17\Twill\Models\Contracts\TwillModelContract;
use A17\Twill\Services\Forms\Fields\Input;
use A17\Twill\Services\Forms\Fields\Medias;
use A17\Twill\Services\Forms\Fields\Select;
use A17\Twill\Services\Forms\Form;
use A17\Twill\Services\Forms\Option;

class TestimonialController extends ModuleController
{
    protected $moduleName = 'testimonials';

    public function getForm(TwillModelContract $model): Form
    {
        return Form::make([
            Medias::make()->name('avatar')->label('Author Photo (optional)'),

            Input::make()->name('title')->label('Author Name')->required(),
            Input::make()->name('role')->label('Role / Relationship (e.g. Parent · Form 3)')->required(),
            Input::make()->name('initials')->label('Initials (e.g. JM)')->maxLength(5),

            Select::make()
                ->name('avatar_color')
                ->label('Avatar Background Colour')
                ->options(Option::fromArray([
                    'royal'  => 'Royal Blue',
                    'purple' => 'Purple',
                    'gold'   => 'Gold',
                    'teal'   => 'Teal',
                    'green'  => 'Green',
                ])),

            Select::make()
                ->name('stars')
                ->label('Star Rating')
                ->options(Option::fromArray([
                    '5' => '★★★★★  5 Stars',
                    '4' => '★★★★☆  4 Stars',
                    '3' => '★★★☆☆  3 Stars',
                ])),

            Input::make()
                ->name('quote')
                ->label('Testimonial Quote')
                ->type('textarea')
                ->required(),
        ]);
    }
}
