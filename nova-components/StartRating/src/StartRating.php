<?php

namespace Readit\StartRating;

use Laravel\Nova\Fields\Field;

class StartRating extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'start-rating';

    public function maxStars(int $max)
    {
        return $this->withMeta(['maxStars' => $max]);
    }
}
