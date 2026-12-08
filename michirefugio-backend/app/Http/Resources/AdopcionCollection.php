<?php

namespace App\Http\Resources;

class AdopcionCollection extends PaginatedCollection
{
    public $collects = AdopcionResource::class;
}
