# Media Library স্থায়ী Storage পরিকল্পনা (২৭ ডিসেম্বর ২০২৬)

শুধু পরিকল্পনা। কোনো code change বা deploy এই নথির অংশ নয়।

## ১. বর্তমান অবস্থা ও ঝুঁকি

- Site Vercel-এ (vercel-php), database Supabase PostgreSQL (Singapore)। Supabase Storage এখনো ব্যবহার হয় না।
- ছবি local filesystem-এ থাকে:
  - `AdminMediaLibraryService::list()` scan করে `storage/app/public/images`, repo-র `assets/images` (site_asset_storage_roots), আর `public/assets/images`।
  - Upload যায় `AdminImageUploadService::storePublic()` দিয়ে ওই folder গুলোতেই। Media Library ছাড়াও `admin_upload_image()` helper দিয়ে অন্য জায়গায় upload হয় (AdministerController, ClientController, LiveChatMessage), আর PayMethodService ও InqordHomeContent সরাসরি `move()` করে। অর্থাৎ শুধু Media Library ঠিক করলেই হবে না, সব upload পথ এক জায়গায় আনতে হবে।
  - Serve হয় `MediaController` দিয়ে `/media/{path}` route-এ; `asset_image()` helper `assets/images/...` path-কে `/media/...` URL বানায়। DB-তে relative path সংরক্ষিত থাকে (যেমন `assets/images/products/xxx.jpg`)।
- Repo-তে বর্তমান ছবি: প্রায় ৯৮টি image file, মোট প্রায় ১৪ MB (`assets/images`) + ৬.৩ MB (`project/public/assets/images`), অনেকটাই একই ছবির প্রতিলিপি।
- ঝুঁকি: Vercel-এর filesystem ephemeral। Repo-তে commit করা ছবি টিকে থাকে, কিন্তু admin panel থেকে upload করা নতুন ছবি পরের deploy/restart-এ হারিয়ে যেতে পারে। একই ঝুঁকি payment QR, chat attachment ইত্যাদি upload-এর ক্ষেত্রেও।

## ২. প্রস্তাবিত সমাধান: Supabase Storage

- একই Supabase project-এ (ref qleqsbcdovihvpbqcanh) একটি bucket: `media`।
- **Public bucket** প্রস্তাবিত, কারণ ছবিগুলো site-এ প্রকাশ্যে দেখানো হয় (product, service, logo ইত্যাদি), signed URL-এর জটিলতা দরকার নেই। তবে chat attachment বা ব্যক্তিগত file থাকলে সেগুলোর জন্য আলাদা private bucket ভাবতে হবে; কোন upload প্রকাশ্য আর কোনটা নয়, কাজ শুরুর আগে তালিকা করে নিশ্চিত করতে হবে।
- Laravel থেকে Supabase Storage-এর **S3-compatible endpoint** ব্যবহার: `filesystems.php`-তে নতুন disk `supabase` (driver s3, endpoint `https://qleqsbcdovihvpbqcanh.storage.supabase.co/storage/v1/s3`, region ap-southeast-1, path-style)। S3 access key Supabase dashboard → Storage → S3 access keys থেকে তৈরি করতে হবে।
- Env variable (মান নয়, শুধু নাম): `SUPABASE_STORAGE_BUCKET`, `SUPABASE_STORAGE_ENDPOINT`, `SUPABASE_STORAGE_REGION`, `SUPABASE_STORAGE_ACCESS_KEY`, `SUPABASE_STORAGE_SECRET_KEY`, `SUPABASE_STORAGE_PUBLIC_URL` (public URL-এর ভিত্তি, যেমন `https://qleqsbcdovihvpbqcanh.supabase.co/storage/v1/object/public/media`)। Vercel Production ও Preview দুটোতেই বসবে, secret মান chat-এ নয়।
- প্রয়োজনীয় package: `league/flysystem-aws-s3-v3` composer-এ আছে কিনা যাচাই, না থাকলে যোগ করতে হবে।

## ৩. Code change-এর ধাপ

মূল নীতি: DB-তে থাকা পুরোনো relative path (`assets/images/...`) বদলানো হবে না। শুধু পড়া/লেখার জায়গা বদলাবে।

1. `project/config/filesystems.php`: `supabase` disk যোগ।
2. `AdminImageUploadService::storePublic()`: local folder-এ লেখার বদলে `Storage::disk('supabase')->put()`; ফেরত দেওয়া relative path আগের মতোই থাকবে, তাই caller-দের বদল লাগবে না। Image resize/compress logic (400 KB সীমা) অক্ষত থাকবে।
3. `AdminMediaLibraryService`: list/upload/delete local scan-এর বদলে bucket listing (`Storage::disk('supabase')->allFiles('images')` জাতীয়) দিয়ে। Folder ধারণা path prefix দিয়েই থাকবে।
4. `asset_image()` helper: `assets/images/...` path-এর জন্য Supabase public URL ফেরত দেবে। বিকল্প: `/media/{path}` route রেখে MediaController bucket থেকে redirect/proxy করবে। সরাসরি public URL সহজ ও দ্রুত (CDN), তবে URL-এ supabase.co domain দেখা যাবে। নিজের domain এলে পরে custom domain/CDN ভাবা যাবে। সিদ্ধান্ত ব্যবহারকারীর।
5. সরাসরি `move()` করা জায়গাগুলো (PayMethodService, InqordHomeContent) একই service দিয়ে upload করানো, যাতে কোনো পথ local-এ না থাকে।
6. `MediaController`: পুরোনো `/media/...` URL যাতে না ভাঙে, bucket-এ file থাকলে সেখানে redirect, না থাকলে আগের local fallback।

## ৪. পুরোনো ছবি migration

1. Repo-র `assets/images` ও `project/public/assets/images` থেকে অনন্য ছবিগুলো bucket-এর `images/` prefix-এ তোলা (script দিয়ে, path হুবহু রেখে)। আকার মোট ~২০ MB-এর নিচে, একবারের কাজ।
2. DB-তে থাকা সব image path-এর তালিকা বের করে bucket-এ প্রতিটা আছে কিনা যাচাই; না থাকা path-এর তালিকা আলাদা করে রাখা (আগে থেকেই ভাঙা থাকতে পারে)।
3. Fallback: প্রথম ধাপে local fallback চালু রাখা (bucket-এ না পেলে repo-র ছবি), যাচাই শেষ হলে সরানো। Repo থেকে ছবি মুছে ফেলা এই ধাপে নয়, পরে আলাদা সিদ্ধান্তে।

## ৫. যাচাই পরিকল্পনা

1. Preview deployment-এ: Media Library থেকে upload → list-এ দেখা → site-এ ছবি load → delete → list থেকে গেছে কিনা।
2. Product/service/general settings-এর ছবি বদলে homepage-এ যাচাই।
3. Payment QR upload-এর পথ আলাদা করে যাচাই।
4. **Deploy-এর পর টিকে থাকা যাচাই**: upload করে নতুন deployment দিয়ে আবার ছবি load হয় কিনা, এটাই মূল পরীক্ষা।
5. পুরোনো `/media/...` URL ও DB path-এর ছবিগুলো আগের মতো load হচ্ছে কিনা নমুনা যাচাই।

## ৬. Rollback পথ

- Code change feature flag/env দিয়ে রাখা: `MEDIA_STORAGE=local|supabase`। সমস্যা হলে env বদলে redeploy করলেই আগের আচরণে ফেরা যাবে, DB path বদলায়নি বলে data ক্ষতি নেই।
- Bucket-এর ছবি rollback-এ মুছতে হবে না; local-এ ফিরলেও repo-র ছবি আগের মতোই serve হবে। শুধু মাঝখানে bucket-এ upload হওয়া নতুন ছবি local mode-এ দেখা যাবে না, সেগুলো প্রয়োজনে নামিয়ে repo-তে রাখতে হবে।

## ৭. খরচ/সীমা

- Supabase Free plan-এ storage সীমা সাধারণত ১ GB এবং egress-এরও মাসিক সীমা থাকে; বর্তমান ছবি ~২০ MB, তাই আকারে সমস্যা নয়। তবে সঠিক সীমা ও project-এর বর্তমান ব্যবহার কাজ শুরুর আগে Supabase dashboard-এ যাচাই করে নিতে হবে, এই নথি থেকে নিশ্চিত বলা যাচ্ছে না।
- Public bucket-এর ছবি সরাসরি Supabase CDN থেকে যাবে, Vercel bandwidth বাঁচবে।

## ৮. কাজের ক্রম, পরিশ্রম, অনুমোদন

1. সিদ্ধান্ত (ব্যবহারকারী): public bucket ঠিক আছে কিনা, সরাসরি Supabase URL নাকি `/media/` redirect, chat/private file আলাদা bucket লাগবে কিনা।
2. Supabase-এ bucket ও S3 access key তৈরি, Vercel env বসানো (ব্যবহারকারীর account-এ, অনুমোদনসহ) — ছোট ধাপ।
3. Code change: disk config, upload service, media library, asset_image, সরাসরি move() করা জায়গা — মাঝারি, এক বসায় করা যায় এমন।
4. পুরোনো ছবি bucket-এ তোলা ও DB path যাচাই — ছোট, script দিয়ে।
5. Preview test (উপরের যাচাই তালিকা) — ছোট।
6. Production go-live: merge + deploy — ব্যবহারকারীর আলাদা অনুমোদন।
7. কয়েকদিন পর্যবেক্ষণের পর local fallback ও repo-র প্রতিলিপি ছবি সরানোর সিদ্ধান্ত — আলাদা অনুমোদন।
