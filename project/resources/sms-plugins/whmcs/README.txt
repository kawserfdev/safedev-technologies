Surokkha SMS — WHMCS Addon Module  v1.0.0
==========================================

ইনস্টল
------
1. এই ZIP এর "modules" ফোল্ডারটা আপনার WHMCS এর মূল ফোল্ডারে আপলোড করুন (merge হবে)। ফাইলগুলো যাবে:
     modules/addons/surokkhasms/surokkhasms.php
     modules/addons/surokkhasms/hooks.php
     modules/addons/surokkhasms/lib.php
2. WHMCS Admin → System Settings → Addon Modules → "Surokkha SMS" → Activate
3. Configure চাপুন → API Key দিন ({{SMS_DOCS_URL}} থেকে কপি করুন), এডমিন নম্বর দিন,
   কোন কোন SMS যাবে টিক দিন → Save Changes। "Access Control" এ আপনার এডমিন রোল টিক দিন।
4. Addons → Surokkha SMS থেকে একটা টেস্ট SMS পাঠিয়ে দেখুন।

কোন কোন SMS যায়
---------------
ক্লায়েন্টকে: নতুন অ্যাকাউন্ট, নতুন ইনভয়েস, ইনভয়েস পেইড, পেমেন্ট রিমাইন্ডার, সার্ভিস চালু, সার্ভিস সাসপেন্ড, টিকেটে রিপ্লাই
এডমিনকে:   নতুন অর্ডার, নতুন টিকেট

ক্লায়েন্টের প্রোফাইলের ফোন নম্বরে (বাংলাদেশি মোবাইল) SMS যায়।

খেয়াল রাখুন
-----------
* মেসেজে কোনো লিংক/ডোমেইন বা অফার/বোনাস/বেটিং জাতীয় শব্দ থাকলে গেটওয়ে SMS পাঠাবে না।
* প্রতি মিনিটে সর্বোচ্চ ১০টা SMS পাঠানো যায়।
* প্রতিটা SMS এর খরচ আপনার Surokkha IT ওয়ালেট থেকে কাটা হবে।
* কোনো সমস্যা হলে Addons → Surokkha SMS এর লগ, অথবা Utilities → Logs → Activity Log দেখুন।
