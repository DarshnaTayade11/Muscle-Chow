<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\contact;


class ContactController extends Controller
{
    public function contact()
    {
        return view('contact');
    }

    public function view()
    {
        $contactdetails = contact::all();
        return view('admin.contact.contact', compact('contactdetails'));
    }

    public function delete($id)
    {
        $count = contact::where('id', $id)->delete();
        if ($count > 0) {
            return redirect('admin/contact')->with('status', 'Deleted Successfully.');
        } else {
            return redirect('admin/contact')->with('status', "Function Failed");
        }
    }



    public function addContactDataFront(Request $request)
    {
        // Optional spam check
        if (!empty($request->input('contactform'))) {
            return back()->with('success', 'Thank you! Your Form has been sent successfully.');
        }

        // Collect form data
        $data = [
            'name' => $request->input('name') ?? '',
            'phone' => $request->input('phone') ?? '',
            'email' => $request->input('email') ?? '',
            'message' => $request->input('message') ?? '',
        ];

        // // Save contact to DB
        // $contact = new Contact;
        // $contact->name = $data['name'];
        // $contact->email = $data['email'];
        // $contact->phone = $data['phone'];
        // $contact->message = $data['message'];
        // $contact->save();

        try {
            // Send email via Workdesk SMTP
            Mail::mailer('smtp')->send([], [], function ($message) use ($data) {
                $message->to('shital.chauhan@sirsonite.com') // recipient
                    ->subject('New Contact Form Submission')
                    ->from(config('mail.from.address'), config('mail.from.name')) // Workdesk SMTP
                    ->html("
                        <div style='font-family: Arial, sans-serif; margin: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                            <h2>New Contact Form Submission</h2>
                            <p><strong>Name:</strong> {$data['name']}</p>
                            <p><strong>Email:</strong> {$data['email']}</p>
                            <p><strong>Phone:</strong> {$data['phone']}</p>
                            <p><strong>Message:</strong> {$data['message']}</p>
                            <hr>
                            <p>Submitted on: " . now()->format('d M Y, h:i A') . "</p>
                        </div>
                    ");
            });

            return back()->with('successcontact', 'Thank you! We will connect with you.');
        } catch (\Exception $e) {
            // Log::error('Mail send failed: ' . $e->getMessage());
            return back()->with('error', 'Error! Your message could not be sent. Please try again later.');
        }
    }
    public function enquirygift(Request $request)
    {
       

        // Collect form data
        $data = [
            'name' => $request->input('name') ?? '',
            'phone' => $request->input('phone') ?? '',
            'email' => $request->input('email') ?? '',
            'message' => $request->input('message') ?? '',
            'quantity'=>$request->input('quantity') ?? ''
        ];
         try {
            // Send email via Workdesk SMTP
            Mail::mailer('smtp')->send([], [], function ($message) use ($data) {
                $message->to('shital.chauhan@sirsonite.com') // recipient
                    ->subject('New Contact Form Submission')
                    ->from(config('mail.from.address'), config('mail.from.name')) // Workdesk SMTP
                    ->html("
                        <div style='font-family: Arial, sans-serif; margin: 20px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                            <h2>New Contact Form Submission</h2>
                            <p><strong>Name:</strong> {$data['name']}</p>
                            <p><strong>Email:</strong> {$data['email']}</p>
                            <p><strong>Phone:</strong> {$data['phone']}</p>
                            <p><strong>Quanity:</strong> {$data['quantity']}</p>
                            <p><strong>Message:</strong> {$data['message']}</p>
                            <hr>
                            <p>Submitted on: " . now()->format('d M Y, h:i A') . "</p>
                        </div>
                    ");
            });

            return back()->with('successcontact', 'Thank you! We will connect with you.');
        } catch (\Exception $e) {
            // Log::error('Mail send failed: ' . $e->getMessage());
            return back()->with('error', 'Error! Your message could not be sent. Please try again later.');
        }
    }
    public function hotelenquiry(Request $request){
         // Collect form data
        $data = [
            'businessname'=> $request->input('businessname') ?? '',
            'name' => $request->input('name') ?? '',
            'phone' => $request->input('phone') ?? '',
            'email' => $request->input('email') ?? '',
            'message' => $request->input('message') ?? '',
            'quantity'=>$request->input('quantity') ?? '',
            'product'=>$request->input('product') ?? ''
        ];
       try {
    Mail::mailer('smtp')->send([], [], function ($message) use ($data) {
        $message->to('shital.chauhan@sirsonite.com')
            ->subject('Hotel Linen Bulk Enquiry')
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->replyTo($data['email'], $data['name'])
            ->html("
                <div style='font-family: Arial; border:1px solid #ddd; padding:20px'>
                    <h2>New Bulk Enquiry</h2>
                    <p><b>Name:</b> {$data['name']}</p>
                    <p><b>Email:</b> {$data['email']}</p>
                    <p><b>Phone:</b> {$data['phone']}</p>
                    <p><b>Business Name:</b> {$data['businessname']}</p>
                    <p><b>Quantity:</b> {$data['quantity']}</p>
                    <p><b>Product:</b> {$data['product']}</p>
                    <p><b>Message:</b> " . e($data['message']) . "</p>
                    <hr>
                    <p>Submitted on: " . now()->format('d M Y, h:i A') . "</p>
                </div>
            ");
    });

    return back()->with('successcontact', 'Thank you! We will connect with you.');
} catch (\Exception $e) {
    \Log::error('Mail error: '.$e->getMessage());
    return back()->with('error', 'Email could not be sent.');
}

    }
}
