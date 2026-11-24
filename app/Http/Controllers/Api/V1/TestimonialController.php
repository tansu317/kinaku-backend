<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TestimonialController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $items = Testimonial::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        return TestimonialResource::collection($items);
    }
}
