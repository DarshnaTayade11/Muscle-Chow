<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;


class CustomerAuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.customer.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|email|unique:customers,email',
            'password'  => 'required|min:6|confirmed',
        ]);

        $customer = Customer::create([
            'firstname' => $request->firstname,
            'lastname'  => $request->lastname,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
        ]);

        Auth::guard('customer')->login($customer);

        return redirect()->route('customer.dashboard')->with('success', 'Registration successful!');
        // return redirect('/customer/welcome')->with('success', 'Registration successful!');

    }

    public function showLoginForm()
    {
        return view('auth.customer.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('customer.dashboard');
            // return redirect('/customer/welcome');

        }

        // return back()->withErrors([
        //     'email' => 'Invalid credentials.',
        // ])->withInput();
        return back()->with('login_error', 'Invalid email or password.')
             ->withInput();

    }
   public function dashboard(Request $request)
    {
         $customer = auth('customer')->user();
       
            $billingAddress = Customer::where('id', $customer->id)->first();
            $shippingAddress = Customer::where('id', $customer->id)->first();
        // ->where('type', 'billing') 
        // ->first();
        $orders = \App\Models\Order::withCount('items') // so we know how many items
        ->where('customer_id', $customer->id)
        ->latest()
        ->get();
        
        return view('auth.customer.dashboard',compact('billingAddress','shippingAddress','customer','orders'));
    }
    public function orderDetail(Order $order)
{
    $this->authorize('view', $order); // ensure user owns it
    $order->load('items.product');
    return view('my-account.order-detail', compact('order'));
}

    // public function logout(Request $request)
    // {
    //     Auth::guard('customer')->logout();
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect()->route('customer.login.form');
    // }
    public function logout(Request $request)
{
    Auth::guard('customer')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Optional: clear guest cart cookie if you want to reset it after logout
    Cookie::queue(Cookie::forget('cart_token'));

    return redirect('/')->with('message', 'Logged out successfully.');
}

    public function updateProfile(Request $request)
    {
        $user = auth('customer')->user();

        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'current_password' => 'nullable|string|min:6',
            'new_password' => 'nullable|string|confirmed|min:6',
        ]);

        // Validate current password only if user is changing password
        if ($request->filled('current_password') || $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'message' => 'Current password is incorrect.'
                ], 422);
            }

            // Update password
            $user->password = Hash::make($request->new_password);
        }

        // Update basic info
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully.'
        ]);
    }
    public function updateBilling(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'billing_address_line1' => 'required|string',
            'billing_city' => 'required|string',
            'billing_region' => 'nullable|string',
            'billing_country' => 'required|string',
            'billing_postal_code' => 'nullable|string',
            'billing_phone' => 'nullable|string|max:30'
        ]);

        $customer = Auth::guard('customer')->user();

        $customer->update($request->only([
            'firstname',
            'lastname',
            'billing_address_line1',
            'billing_address_line2',
            'billing_city',
            'billing_region',
            'billing_postal_code',
            'billing_country',
            'billing_phone'
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Billing address updated'
        ]);
    }
    public function updateShipping(Request $request)
    {
        $request->validate([
            'shipping_firstname' => 'required|string|max:255',
            'shipping_lastname' => 'required|string|max:255',
            'shipping_address_line1' => 'required|string',
            'shipping_city' => 'required|string',
            'shipping_region' => 'nullable|string',
            'shipping_country' => 'required|string',
            'shipping_postal_code' => 'nullable|string',
            'shipping_phone' => 'nullable|string|max:30'
        ]);

        $customer = Auth::guard('customer')->user();

        $customer->update($request->only([
            'shipping_firstname',
            'shipping_lastname',
            'shipping_address_line1',
            'shipping_address_line2',
            'shipping_city',
            'shipping_region',
            'shipping_postal_code',
            'shipping_country',
            'shipping_phone'
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Shipping address updated'
        ]);
    }
 

// public function sendPassword(Request $request)
// {
//     $request->validate(['email' => 'required|email']);

//     $customer = Customer::where('email', $request->email)->first();

//     if (!$customer) {
//         return back()->withErrors(['email' => 'No customer found with this email']);
//     }

//     // Generate new random password (since Laravel hashes, you can’t fetch old one)
//     $plainPassword = 'Temp' . rand(1000,9999);

//     // Save hashed password
//     $customer->password = bcrypt($plainPassword);
//     $customer->save();

//     try {
//         Mail::send([], [], function ($mail) use ($customer, $plainPassword) {
//             $mail->to($customer->email)
//                 ->from('no-reply@workdesk-sirsonite.com', 'Astara')
//                 ->subject('Your Astara New Account Credentials')
//                 ->html("
//                     <p>Hello {$customer->firstname},</p>
//                     <p>We’ve created an account for you at <strong>Astara</strong>.</p>
//                     <p><strong>Email:</strong> {$customer->email}<br>
//                     <strong>Password:</strong> {$plainPassword}</p>
//                     <p>You can log in and track your orders anytime.</p>
//                     <p><a href='" . url('/customer/login') . "'>Click here to login</a></p>
//                 ");
//         });

//         \Log::info("Guest credentials email sent to {$customer->email}");
//         return back()->with('status', 'Password sent to your email!');
//     } catch (\Exception $e) {
//         \Log::error("Failed to send guest credentials email: " . $e->getMessage());
//         return back()->withErrors(['email' => 'Failed to send email. Try again later.']);
//     }
// }
public function sendPassword(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $customer = Customer::where('email', $request->email)->first();

    if (!$customer) {
        return back()->withErrors(['email' => 'No customer found with this email']);
    }

    // Generate new random password
    $plainPassword = 'Temp' . rand(1000,9999);

    // Save hashed password
    $customer->password = bcrypt($plainPassword);
    $customer->save();

    try {
        $subject = "Your New Astara Account Credentials";

        $message = "<div style='margin:20px;padding:10px;border:2px #888 solid;border-radius:5px;font-size:16px;width:75%;font-family:Arial,sans-serif;'>";
        $message .= "<div style='background:#E0DCC8;padding:20px;'>
                        <center><img src='" . asset('public/assets/images/logo/logo.png') . "' width='200px'></center>
                     </div>";
        $message .= "<div style='padding:20px;'>";
        $message .= "<p>Dear {$customer->firstname},</p>";
        $message .= "<p>Your password has been reset. Here are your new login details:</p>";
        $message .= "<p><strong>Email:</strong> {$customer->email}<br>
                     <strong>Password:</strong> {$plainPassword}</p>";
        $message .= "<p>You can log in and track your orders anytime using the link below:</p>";
        $message .= "<p><a href='" . url('/customer/login') . "' style='display:inline-block;background:#333;color:#fff;padding:10px 20px;border-radius:5px;text-decoration:none;'>Click here to login</a></p>";
        $message .= "<p style='margin-top:20px;'>Thanks,<br><strong>Team Astara</strong></p>";
        $message .= "</div></div>";

        Mail::send([], [], function ($mail) use ($customer, $subject, $message) {
            $mail->to($customer->email)
                 ->from('no-reply@workdesk-sirsonite.com', 'Astara')
                 ->subject($subject)
                 ->html($message);
        });

        \Log::info("Password reset email sent to {$customer->email}");
        return back()->with('status', 'Password sent to your email!');
    } catch (\Exception $e) {
        \Log::error("Failed to send password reset email: " . $e->getMessage());
        return back()->withErrors(['email' => 'Failed to send email. Try again later.']);
    }
}

 
    
}
