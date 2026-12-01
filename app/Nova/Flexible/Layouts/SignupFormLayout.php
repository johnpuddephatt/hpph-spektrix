<?php

namespace App\Nova\Flexible\Layouts;

use App\Models\SignupForm;
use App\Nova\Actions\SaveAndResizeBannerImage;
use App\Nova\Flexible\Layouts\Concerns\CachesOptions;
use App\Nova\Flexible\Layouts\Concerns\HasPageMenuEntry;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\Select;
use Whitecube\NovaFlexibleContent\Layouts\Layout;

/**
 * Places a signup form, defined once under Content > Signup forms, on a page.
 *
 * The form holds what is asked and which lists people join; the block only
 * holds how it sits on this particular page, so one form can appear in several
 * places with a different image on each.
 */
class SignupFormLayout extends Layout implements HasPageMenuEntry
{
    use CachesOptions;

    /**
     * The layout's unique identifier
     *
     * @var string
     */
    protected $name = 'signup-form';

    /**
     * The displayed title
     *
     * @var string
     */
    protected $title = 'Signup form';

    /**
     * Get the fields displayed by the layout.
     *
     * @return array
     */
    public function fields()
    {
        return [
            Select::make('Form', 'signup_form_id')
                ->options(
                    static::cachedOptions(
                        'signup_forms',
                        fn () => SignupForm::pluck('name', 'id')
                    )
                )
                ->searchable()
                ->help(
                    'Which form to show. Create and edit forms under Content &rsaquo; Signup forms.'
                ),

            Image::make('Image')
                ->nullable()
                ->preview(function ($value, $disk) {
                    return $value ? Storage::disk($disk)->url($value) : null;
                })
                ->store(new SaveAndResizeBannerImage)
                ->help(
                    'Optional. With an image the block splits in two; without one the form sits centred.'
                ),

            Select::make('Image position', 'image_position')
                ->options([
                    'left' => 'Image on the left',
                    'right' => 'Image on the right',
                ])
                ->default('left')
                ->displayUsingLabels(),
        ];
    }

    public function getFormAttribute()
    {
        return SignupForm::find($this->signup_form_id);
    }

    /**
     * Listed in the page menu under the form's heading, where it has one.
     */
    public function menuLabel(): ?string
    {
        $heading = $this->form?->heading;

        return filled($heading) ? $heading : null;
    }

    public function menuAnchor(): string
    {
        return Str::slug($this->menuLabel() ?? '') ?: 'signup-'.$this->key();
    }
}
