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

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:200',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        // Log the message (mail driver = log in dev)
        \Illuminate\Support\Facades\Mail::raw(
            "From: {$request->name} <{$request->email}>\nSubject: {$request->subject}\n\n{$request->message}",
            fn ($m) => $m->to(config('mail.from.address'))->subject('[OTT Contact] ' . $request->subject)
        );

        return back()->with('success', 'Message sent! We\'ll get back to you shortly.');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function pricing()
    {
        return view('pages.pricing');
    }
}
