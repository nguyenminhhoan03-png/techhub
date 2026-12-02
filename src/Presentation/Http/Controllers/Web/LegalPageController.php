<?php

declare(strict_types=1);

namespace Presentation\Http\Controllers\Web;

use Illuminate\View\View;

final class LegalPageController
{
    public function about(): View
    {
        return view('pages.legal.about');
    }

    public function terms(): View
    {
        return view('pages.legal.terms');
    }

    public function privacy(): View
    {
        return view('pages.legal.privacy');
    }

    public function warranty(): View
    {
        return view('pages.legal.warranty');
    }
}
