<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RendersSitePages;
use Inertia\Response;

class LandingController extends Controller
{
    use RendersSitePages;

    /**
     * The public home page.
     */
    public function __invoke(): Response
    {
        return $this->sitePage('Landing', [
            'work' => WorkController::tiles(),
        ], ['work']);
    }
}
