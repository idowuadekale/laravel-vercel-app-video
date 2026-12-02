<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Mail\NewsletterSubscription;
use App\Models\Activity;
use App\Models\AdministrationYear;
use App\Models\Announcement;
use App\Models\Birthday;
use App\Models\ContactMessage;
use App\Models\Executive;
use App\Models\Faq;
use App\Models\HeroImage;
use App\Models\Image;
use App\Models\LandingPage;
use App\Models\Program;
use App\Models\SocialMedia;
use App\Models\Subscribe;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OthersController extends Controller
{
    public function welcome()
    {
        // Fetch all images from DB
        $images = HeroImage::pluck('image')->toArray();

        // Fetch President (just one)
        $president = Executive::where('position', 'President')->first();

        // Fetch upcoming programs only, sorted by soonest first, limit 6 (shown in a carousel)
        $programs = Program::whereDate('date', '>=', now()->toDateString())
                            ->orderBy('date', 'asc')
                            ->orderBy('time', 'asc')
                            ->limit(6)
                            ->get();
        $nextProgram = Program::whereDate('date', '>=', now()->toDateString())
        ->orderBy('date', 'asc')
        ->orderBy('time', 'asc')
        ->first(); // Only the nearest one

        $social = SocialMedia::first();
        $landing = LandingPage::first();
        $AdmYear = AdministrationYear::first();

        // ✅ New: Fetch teams & images
        // Priority roles first
        $priorityOrder = [
            'CEC Chairman',
            'GF Chairman',
            'Zonal Supervisor',
            'Assistant Zonal Supervisor',
        ];
        $teams = Team::orderByRaw('
            CASE
                WHEN position = ? THEN 1
                WHEN position = ? THEN 2
                WHEN position = ? THEN 3
                WHEN position = ? THEN 4
                ELSE 5
            END
        ', $priorityOrder)
            ->orderBy('created_at', 'desc')->get();
        // Activities Scheduling first
        $days = [
            'Every Sunday',
            'Every Monday',
            'Every Tuesday',
            'Every Wednessday',
            'Every Thursday',
            'Every Friday',
            'Every Saturday',
        ];

        $caseSql = 'CASE';
        foreach ($days as $index => $day) {
            $caseSql .= ' WHEN day = ? THEN '.($index + 1);
        }
        $caseSql .= ' ELSE 999 END';

        $activities = Activity::orderByRaw($caseSql, $days)
                              ->orderBy('time1', 'asc')       // sort by start time
                              ->orderBy('created_at', 'desc') // newest if same time
                              ->get();
        $galleryImages = Image::latest()->take(8)->get();
        $announcements = Announcement::latest()->take(3)->get();
        $birthdays = Birthday::whereMonth('dob', now('Africa/Lagos')->month)->orderByRaw('DAY(dob)')->take(8)->get();
        $faqs = Faq::orderBy('title', 'asc')->get();

        return view('welcome', compact(
            'images',
            'president',
            'programs',
            'nextProgram',
            'social',
            'landing',
            'AdmYear',
            'teams',
            'galleryImages',
            'faqs',
            'activities',
            'announcements',
            'birthdays'
        ));
    }

    // Show the about page
    public function aboutus()
    {
        return view('aboutus');
    }

    // Show the contact form
    public function contactus()
    {
        $landing = LandingPage::first();

        return view('contact', compact('landing'));
    }

    public function sendContact(Request $request)
    {
        // hidden "website" field: real people leave it empty, form-filling bots do not
        if ($request->filled('website')) {
            return redirect()->back()->with('success', 'Message sent successfully!');
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:190',
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ], [
            'phone.regex' => 'Please enter a valid WhatsApp number, for example 0803 123 4567.',
        ]);

        // 1. keep the message on the platform (this is what matters)
        $saved = ContactMessage::create($data + ['ip' => $request->ip()]);

        // 2. tell the team by email; a mail problem must never lose the message or show the visitor an error
        try {
            $landing = LandingPage::first();
            $receiver = $landing && ! empty($landing->email) ? $landing->email : config('app.mail');
            if ($receiver) {
                Mail::to($receiver)->send(new ContactMail($data + ['id' => $saved->id]));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->back()->with('success', 'Thank you! Your message has been received. We will get back to you soon.');
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email:rfc|max:190|unique:subscribes,email',
        ], [
            'email.required' => 'Please provide your email address.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already subscribed to our newsletter.',
        ]);

        $subscriber = Subscribe::create(['email' => strtolower(trim($validated['email']))]);

        // The welcome email is a courtesy: if the mail server hiccups the person is still subscribed.
        try {
            Mail::to($subscriber->email)->send(new NewsletterSubscription($subscriber->email));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Thank you for subscribing! You will now receive updates and communications from LASU CNS CHAPTER. God bless you.');
    }

    /** Link in the emails: only shows a confirmation page (mail scanners "click" links, so nothing is deleted here). */
    public function unsubscribe($email)
    {
        return view('mail.unsubscribe-confirm', ['email' => $email]);
    }

    public function unsubscribeConfirm($email)
    {
        Subscribe::where('email', $email)->delete();

        return view('mail.unsubscribed', ['email' => $email]);
    }
}
