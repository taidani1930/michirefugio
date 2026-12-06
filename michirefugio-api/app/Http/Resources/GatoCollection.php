<?php

namespace App\Http\Resources;

class GatoCollection extends PaginatedCollection
{
    public $collects = GatoResource::class;
}
