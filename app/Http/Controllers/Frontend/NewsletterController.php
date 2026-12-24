<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', [
            'newsletter_email' => ['required', 'string', 'email', 'max:191'],
        ], [], ['newsletter_email' => 'email']);

        NewsletterSubscriber::firstOrCreate(['email' => Str::lower($data['newsletter_email'])]);

        return redirect()->to(url()->previous().'#newsletter')->with('newsletter', 'Thank you for subscribing!');
    }
}
