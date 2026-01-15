<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AnnouncementController extends Controller
{
    // In a real application, you would fetch customer emails from database
    private $customerEmails = [
        'dumayacatintin@gmail.com',
        'harperwrites04@gmail.com',
    ];

    public function index()
    {
        return view('announcements.index');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $announcementData = [
            'title' => $validated['title'],
            'message' => $validated['message'],
            'sent_at' => now()->format('F d, Y h:i A')
        ];

        try {
            // Send to all customers using closure
            foreach ($this->customerEmails as $email) {
                Mail::send('emails.announcement', ['announcementData' => $announcementData], function ($message) use ($email, $announcementData) {
                    $message->to($email)
                            ->subject($announcementData['title']);
                });
            }

            $customerCount = count($this->customerEmails);
            return back()->with('success', "Announcement sent successfully to {$customerCount} customers!");
        } catch (\Exception $e) {
            Log::error('Failed to send announcement: ' . $e->getMessage());
            return back()->with('error', 'Failed to send announcement. Please check your email configuration.');
        }
    }
}