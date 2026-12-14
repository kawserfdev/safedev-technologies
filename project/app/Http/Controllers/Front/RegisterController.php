<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GeneralSettings;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Classes\GeniusMailer; 
use Toastr;

class RegisterController extends Controller
{
    public function LogReg(){
        // ক্যাপচা ইমেজ কোড দরকার নেই যদি গুগল রিক্যাপচা ব্যবহার করেন
        return view('frontend.log-reg');
    }

    public function register(Request $request){
        
        $gs = GeneralSettings::first();

        $baseRules = [
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:20|unique:users,phone',
            'email'    => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                'not_regex:/@noemail\.com$/i',
                'not_regex:/@user\.local$/i',
            ],
            'password' => 'required|min:4|confirmed',
        ];

        $messages = [
            'email.required'    => 'ইমেইল ছাড়া অ্যাকাউন্ট তৈরি করা যাবে না।',
            'email.email'       => 'সঠিক ইমেইল ঠিকানা দিন (যেমন: name@gmail.com)।',
            'email.unique'      => 'এই ইমেইল দিয়ে ইতোমধ্যে একটি অ্যাকাউন্ট আছে।',
            'email.not_regex'   => 'বৈধ ইমেইল ঠিকানা দিন — ফোন নম্বর বা placeholder ইমেইল গ্রহণযোগ্য নয়।',
            'phone.required'    => 'মোবাইল নম্বর দিন।',
            'phone.unique'      => 'এই মোবাইল নম্বর দিয়ে ইতোমধ্যে একটি অ্যাকাউন্ট আছে।',
        ];

        if ($gs->is_capcha == 1) {
            $baseRules['g-recaptcha-response'] = 'required|captcha';
        }

        $validator = Validator::make($request->all(), $baseRules, $messages);

        if ($validator->fails()) {
            return back()->with('error', 'তথ্যগুলো সঠিকভাবে পূরণ করুন।')->withErrors($validator)->withInput();
        }

        $email = strtolower(trim((string) $request->email));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'ইমেইল ছাড়া অ্যাকাউন্ট তৈরি করা যাবে না।')->withInput();
        }

        // ৩. ইউজার তৈরি
        $user = new User();
        $input = $request->only(['name', 'phone', 'password']);
        $input['email'] = $email;
        $input['password'] = bcrypt($request['password']);
        $input['token'] = md5(time().$request->name.$email);
        
        // ডিফল্ট ভ্যালু
        $input['status'] = 1; 
        $input['verify'] = 1; 

        // ৪. ইমেইল ভেরিফিকেশন লজিক
        if($gs->is_verification_email == 1)
        {
            $input['status'] = 0; // ভেরিফাই না হওয়া পর্যন্ত ইনএকটিভ
            $input['verify'] = 0;
            
            $user->fill($input)->save();

            $to = $request->email;
            $subject = 'Verify your email address.';
            $msg = "Dear Customer,<br> We noticed that you need to verify your email address. <a href=".url('register/verify/'.$input['token']).">Simply click here to verify. </a>";

            // মেইল পাঠানো
            if($gs->is_smtp == 1)
            {
                $data = [
                    'to' => $to,
                    'subject' => $subject,
                    'body' => $msg,
                ];

                $mailer = new GeniusMailer();
                $mailer->sendCustomMail($data);
            }
            else
            {
                $headers = "From: ".$gs->from_name."<".$gs->from_email.">";
                mail($to,$subject,$msg,$headers);
            }

            return back()->with('success', 'আপনার ইমেইলে একটি ভেরিফিকেশন লিংক পাঠানো হয়েছে। দয়া করে চেক করুন।');
        }
        else 
        {
            // ৫. ইমেইল ভেরিফিকেশন অফ থাকলে সরাসরি লগইন এবং ড্যাশবোর্ড
            $user->fill($input)->save();

            Auth::login($user);

            return redirect()->intended(route('user.dashboard'))->with('success', 'রেজিস্ট্রেশন সফল হয়েছে!');
        }
    }

    public function token($token)
    {
        $user = User::where('token',$token)->first();
        if($user){
            $user->status = 1;
            $user->verify = 1;
            $user->token  = NULL;
            $user->update();

            Auth::login($user);
            return redirect()->route('user.dashboard')->with('success', 'ইমেইল ভেরিফিকেশন সফল হয়েছে!');
        }
        else{
            return redirect('/login')->with('error', 'টোকেন মেয়াদউত্তীর্ণ বা ভুল!');
        }
    }
}