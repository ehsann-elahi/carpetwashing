<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\Booking;
use App\Models\Price;
use App\Models\Blog;
use Illuminate\Http\Request;
use App\Mail\OrderMail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Models\Testimonial;
use DOMDocument;

class FrontController extends Controller
{
    public function index()
    {

        $pricing = Price::all();

        foreach ($pricing as $price) {
            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML($price->points, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();

            $lis = $dom->getElementsByTagName('li');

            foreach ($lis as $li) {
                // Add class="active" to li
                $li->setAttribute('class', 'active');

                // Create   span
                $span = $dom->createElement('span');
                $span->setAttribute('class', 'icon-check2');

                // Add span and a space before existing content
                $textNode = $dom->createTextNode(' ');
                $li->insertBefore($span, $li->firstChild);
                $li->insertBefore($textNode, $li->firstChild->nextSibling);
            }

            // Save modified HTML
            $price->points = $dom->saveHTML();
        }
        $testimonials = Testimonial::where('status', 1)->latest()->get();
        $blogs = Blog::latest()->take(3)->get();

        return view('front.index', compact('blogs', 'testimonials', 'pricing'));
    }
    public function contact_index()
    {



        return view('front.view_contact');
    }

    public function show()
    {
        $services = Price::all();

        return view('front.booking', compact('services'));
    }

    public function booking_store(Request $request)
    {
        $request->validate([
            'payment_type'  => 'required|string',
            'date'          => 'required|date',
            'time_slot'     => 'required|string',
            'name'          => 'required|string|max:255',
            'email'         => 'required|email',
            'phone'         => 'required|string',
            'address'       => 'required|string',
            'message'       => 'nullable|string',
            'service_names' => 'required',
        ]);



        // Prepare data
        $data = [
            'payment_type'  => $request->payment_type,
            'date'          => $request->date,
            'time_slot'     => $request->time_slot,
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'message'       => $request->message,
            'service_names' => json_encode($request->service_names), // Store as JSON
        ];


        // Save to DB
        $booking = Booking::create($data);


        // Send emails (uncomment later)
        Mail::to($booking->email)->queue(new OrderMail($booking));
        Mail::to(env('ADMIN_EMAIL'))->queue(new OrderMail($booking, true));


        return redirect()->route('thankYou.show')->with('booking', $booking);
    }
    public function contact_store(Request $request)
    {




        $data = [
            'name'  => $request->name,
            'email'          => $request->email,
            'message'     => $request->message,

        ];


        // Save to DB
        $contact = Contact::create($data);



        return redirect()->back()->with([
            'variant' => 'success',
            'message' => 'Booked Successfully.'
        ]);
    }




    public function view_price()
    {
        $pricing = Price::all();

        foreach ($pricing as $price) {
            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML($price->points, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();

            $lis = $dom->getElementsByTagName('li');

            foreach ($lis as $li) {
                // Add class="active" to li
                $li->setAttribute('class', 'active');

                // Create   span
                $span = $dom->createElement('span');
                $span->setAttribute('class', 'icon-check2');

                // Add span and a space before existing content
                $textNode = $dom->createTextNode(' ');
                $li->insertBefore($span, $li->firstChild);
                $li->insertBefore($textNode, $li->firstChild->nextSibling);
            }

            // Save modified HTML
            $price->points = $dom->saveHTML();
        }

        return view('front.view_price', compact('pricing'));
    }

    public function showFAQs()
    {

        return view('front.view_faq');
    }
    public function view_blog()
    {
        return view('front.view_blog');
    }
    public function showAboutUs()
    {
        return view('front.view_about');
    }
    public function viewBlog()
    {
        $blogs = Blog::all();
        // or paginate() if needed
        return view('front.view_blog', compact('blogs'));
    }

    public function showthnakYou()
    {
        return view('front.thankYou');
    }

    public function showdetailBlog($slug)
    {
        $blog = Blog::where('slug', $slug)->first();

        // If blog is not found, redirect with an error message
        if (!$blog) {
            return redirect()->route('blog-show')->with('error', 'Blog not found.');
        }

        // Fetch the latest 2 blogs (excluding the current one)
        $blogs = Blog::where('id', '!=', $blog->id)->latest()->take(2)->get();

        return view('front.blog_details', compact('blog', 'blogs'));
    }


    public function news_letter(Request $request)
    {

        dd($request);
        $request->validate([
            'email' => 'required|email',
        ]);

        Contact::create([
            'email' => $request->email,
        ]);

        return redirect()->back()->with([
            'variant' => 'success',
            'message' => 'Subscribed Successfully.'
        ]);
    }

    public function service()
    {
        
        return view('front.services');
    }


    public function servicedetail(Request $request, $slug)
    {
        
         $testimonials = Testimonial::where('status', 1)->latest()->get();
        $services = [
            'carpet-deep-cleaning-dubai' => 'front.deepcleaning',
            'persian-carpet-cleaning-dubai' => 'front.persiancleaning',
            'office-carpet-cleaning-dubai' => 'front.officecarpet',
            'rug-cleaning-services-dubai' => 'front.rugclean',
            'carpet-repair-and-restoration' => 'front.repaircarpet',
        ];

        if (!array_key_exists($slug, $services)) {
            abort(404);
        }

        return view($services[$slug], compact('testimonials'));
    }
}
