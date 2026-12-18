<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function features()
    {
        return view('pages.features');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'subject' => 'nullable|string|max:255',
        'message' => 'required|string|min:10'
    ]);


    \Log::info('Contact form submitted', $validated);

    return redirect()->back()->with('success', 'Message sent successfully! We\'ll get back to you soon.');
    }
}
