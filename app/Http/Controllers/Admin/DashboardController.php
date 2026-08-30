<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Inquiry;

class DashboardController extends Controller
{
    /**
     * Show Admin Dashboard with summary metrics.
     */
    public function index()
    {
        $totalInquiries = Inquiry::count();
        $newInquiries = Inquiry::where('status', 'new')->count();
        $contactedInquiries = Inquiry::where('status', 'contacted')->count();
        $resolvedInquiries = Inquiry::where('status', 'resolved')->count();

        $totalBlogs = Blog::count();
        $publishedBlogs = Blog::where('status', 'published')->count();
        $draftBlogs = Blog::where('status', 'draft')->count();

        $recentInquiries = Inquiry::latest()->take(5)->get();
        $recentBlogs = Blog::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalInquiries',
            'newInquiries',
            'contactedInquiries',
            'resolvedInquiries',
            'totalBlogs',
            'publishedBlogs',
            'draftBlogs',
            'recentInquiries',
            'recentBlogs'
        ));
    }
}
