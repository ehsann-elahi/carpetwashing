<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stars' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Testimonial::create([
            'name' => $request->name,
            'stars' => $request->stars,
            'comment' => $request->comment,
            'status' => 0
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }


    public function adminList()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonial.testimonial', compact('testimonials'));
    }


    public function approve($id)
    {
        Testimonial::where('id', $id)->update(['status' => 1]);
        return redirect()->back()->with('success', 'Review approved!');
    }

    public function reject($id)
    {
        Testimonial::where('id', $id)->update(['status' => 0]);
        return redirect()->back()->with('success', 'Review rejected!');
    }
}
