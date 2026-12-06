<?php

namespace App\Http\Resources;

class AdoptanteCollection extends PaginatedCollection
{
    public $collects = AdoptanteResource::class;
}
