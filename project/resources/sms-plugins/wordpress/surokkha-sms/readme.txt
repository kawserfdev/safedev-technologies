=== Surokkha SMS ===
Contributors: surokkhait
Tags: sms, bangladesh, woocommerce, order notification, otp
Requires at least: 5.8
Requires PHP: 7.4
Stable tag: 1.0.0

WooCommerce অর্ডারের SMS নোটিফিকেশন — Surokkha SMS Gateway দিয়ে।

== ইনস্টল ==

1. WordPress Admin → Plugins → Add New → Upload Plugin → surokkha-sms.zip → Install → Activate
2. বাম মেনু → Surokkha SMS
3. API Key বসান ({{SMS_DOCS_URL}} থেকে কপি করুন), এডমিন নম্বর দিন → সেভ করুন
4. "টেস্ট SMS" ট্যাব থেকে একটা SMS পাঠিয়ে দেখুন

== ফিচার ==

* নতুন অর্ডারে কাস্টমার ও এডমিনকে SMS
* অর্ডার স্ট্যাটাস (Processing, Completed, On hold, Cancelled, Refunded, Failed) বদলালে কাস্টমারকে SMS
* প্রতিটা SMS এর টেমপ্লেট নিজের মতো লেখা যায়, আলাদা করে চালু/বন্ধ করা যায়
* SMS লগ ও ব্যালেন্স দেখা যায়
* ডেভেলপারদের জন্য: surokkha_sms_send('017XXXXXXXX', 'আপনার মেসেজ');

== খেয়াল রাখুন ==

* মেসেজে কোনো লিংক/ডোমেইন বা অফার/বোনাস/বেটিং জাতীয় শব্দ থাকলে গেটওয়ে SMS পাঠাবে না।
* প্রতি মিনিটে সর্বোচ্চ ১০টা SMS পাঠানো যায়।
* প্রতিটা SMS এর খরচ আপনার Surokkha IT ওয়ালেট থেকে কাটা হবে — ব্যালেন্স রিচার্জ রাখুন।
