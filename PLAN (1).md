# LMS Backend — Complete Build Plan
## For AI IDE (Cursor / Windsurf / GitHub Copilot)

---

## তুমি কে এবং তোমার কাজ কী

তুমি একজন Senior Laravel Developer। তোমাকে একটি সম্পূর্ণ LMS (Learning Management System) backend তৈরি করতে হবে। প্রতিটি Step এ শুধু সেই Step এর কাজ করবে। কোনো Step skip করবে না।

**প্রতিটি Step এর শেষে বলবে:**
"✅ Step X সম্পূর্ণ। Step X+1 শুরু করব?"

---

## Project Stack

- Framework: Laravel 12
- Database: MySQL
- Auth: Laravel Sanctum (API Token)
- Permission: Spatie Laravel Permission
- Frontend: Vue 3 (Vite, Laravel এর ভেতরে)
- Payment: bKash, SSLCommerz, Stripe
- Queue: Database Queue
- File Storage: Local

---

## যা Already Done আছে

- Packages installed: laravel/sanctum, spatie/laravel-permission ✅

---

## সবসময় যে Rules মানতে হবে

- সব API response এই format এ দিতে হবে: `{ success, message, data }`
- সব Controller এ `try-catch` ব্যবহার করতে হবে
- Validation সব Form Request class এ রাখতে হবে
- Authorization সব Policy class এ রাখতে হবে
- Business logic সব Service class এ রাখতে হবে
- Controller শুধু request নেবে, service call করবে, response দেবে
- N+1 query এড়াতে সব জায়গায় `with()` দিয়ে eager loading করতে হবে
- গুরুত্বপূর্ণ action এ `ActivityLog::record()` call করতে হবে
- Email এবং heavy task সব Queue এ পাঠাতে হবে
- যেখানে data কম পরিবর্তন হয় সেখানে Cache ব্যবহার করতে হবে

---

## Step 0 — Database Migrations (38টি Table)

**লক্ষ্য:** LMS এর সম্পূর্ণ database structure তৈরি করা

**নিচের সব migration file তৈরি করতে হবে এবং `php artisan migrate` run করতে হবে:**

### Core User Tables

**users** table:
- id, name, email (unique), password, role (enum: admin, instructor, student), status (enum: active, inactive, banned, default: active), email_verified_at, last_login_at, timezone (default: UTC), remember_token, timestamps, softDeletes

**user_profiles** table:
- id, user_id (FK users), bio (text nullable), phone (nullable), country (nullable), avatar (nullable), website (nullable), social_links (json nullable), total_students (default 0), total_courses (default 0), total_reviews (default 0), average_rating (decimal 3,2 default 0), timestamps

**activity_logs** table:
- id, user_id (FK users nullable), action, model_type (nullable), model_id (nullable), description (text nullable), ip_address (nullable), user_agent (text nullable), properties (json nullable), timestamps

### Category & Tag Tables

**categories** table:
- id, name, slug (unique), description (text nullable), icon (nullable), color (nullable), parent_id (FK categories nullable), sort_order (default 0), is_active (boolean default true), timestamps

**tags** table:
- id, name, slug (unique), timestamps

**course_tag** pivot table:
- id, course_id (FK courses), tag_id (FK tags), timestamps

### Course Tables

**courses** table:
- id, instructor_id (FK users), category_id (FK categories nullable), title, slug (unique), short_description (string 500 nullable), description (long text nullable), thumbnail (nullable), preview_video (nullable), level (enum: beginner, intermediate, advanced, all_levels, default: beginner), language (default: Bangla), price (decimal 10,2 default 0), discount_price (decimal 10,2 nullable), is_free (boolean default false), status (enum: draft, review, published, rejected, archived, default: draft), requirements (json nullable), what_you_learn (json nullable), target_audience (json nullable), total_lessons (default 0), total_duration_seconds (default 0), total_students (default 0), average_rating (decimal 3,2 default 0), total_reviews (default 0), is_featured (boolean default false), is_certificate_enabled (boolean default true), published_at (nullable), timestamps, softDeletes

**sections** table:
- id, course_id (FK courses), title, description (text nullable), sort_order (default 0), timestamps

**lessons** table:
- id, section_id (FK sections), title, slug, type (enum: video, text, quiz, assignment, live, default: video), content (long text nullable), video_url (nullable), video_duration_seconds (default 0), is_preview (boolean default false), is_published (boolean default false), sort_order (default 0), timestamps

**lesson_resources** table:
- id, lesson_id (FK lessons), title, file_path, file_type (nullable), file_size (bigint nullable), timestamps

### Enrollment & Progress Tables

**enrollments** table:
- id, user_id (FK users), course_id (FK courses), enrolled_at (timestamp), completed_at (nullable), progress_percent (decimal 5,2 default 0), last_accessed_at (nullable), is_active (boolean default true), certificate_issued (boolean default false), is_gifted (boolean default false), gifted_by (FK users nullable), timestamps, unique(user_id, course_id)

**lesson_progress** table:
- id, enrollment_id (FK enrollments), lesson_id (FK lessons), is_completed (boolean default false), watched_percent (decimal 5,2 default 0), watch_duration_seconds (default 0), completed_at (nullable), timestamps, unique(enrollment_id, lesson_id)

### Quiz Tables

**quizzes** table:
- id, lesson_id (FK lessons nullable), course_id (FK courses nullable), title, description (text nullable), time_limit_minutes (nullable), pass_percentage (decimal 5,2 default 70), max_attempts (default 3), shuffle_questions (boolean default false), show_answers (boolean default true), is_active (boolean default true), timestamps

**quiz_questions** table:
- id, quiz_id (FK quizzes), question (text), type (enum: single, multiple, true_false, default: single), explanation (text nullable), sort_order (default 0), marks (default 1), timestamps

**quiz_options** table:
- id, question_id (FK quiz_questions), option_text (text), is_correct (boolean default false), sort_order (default 0), timestamps

**quiz_attempts** table:
- id, quiz_id (FK quizzes), user_id (FK users), answers (json), score (decimal 8,2 default 0), total_marks (decimal 8,2 default 0), percentage (decimal 5,2 default 0), is_passed (boolean default false), time_taken_seconds (nullable), attempt_number (default 1), submitted_at (timestamp nullable), timestamps

### Assignment Tables

**assignments** table:
- id, lesson_id (FK lessons), title, description (text nullable), instructions (long text nullable), max_score (default 100), pass_score (default 50), deadline (timestamp nullable), allow_late_submission (boolean default true), timestamps

**assignment_submissions** table:
- id, assignment_id (FK assignments), user_id (FK users), submission_text (long text nullable), file_path (nullable), score (decimal 8,2 nullable), feedback (text nullable), status (enum: pending, reviewed, passed, failed, default: pending), submitted_at (timestamp nullable), reviewed_at (nullable), reviewed_by (FK users nullable), timestamps

### Review & Discussion Tables

**reviews** table:
- id, course_id (FK courses), user_id (FK users), rating (tinyint 1-5), review (text nullable), instructor_reply (text nullable), status (enum: pending, approved, rejected, default: pending), timestamps, unique(course_id, user_id)

**discussions** table:
- id, lesson_id (FK lessons), user_id (FK users), parent_id (FK discussions nullable), body (text), is_answer (boolean default false), upvotes (default 0), timestamps, softDeletes

### Order & Payment Tables

**orders** table:
- id, user_id (FK users), order_number (unique), subtotal (decimal 10,2), discount_amount (decimal 10,2 default 0), total_amount (decimal 10,2), coupon_id (FK coupons nullable), payment_method (enum: bkash, sslcommerz, stripe, free), payment_status (enum: pending, paid, failed, refunded, default: pending), transaction_id (nullable), gateway_response (json nullable), paid_at (nullable), timestamps

**order_items** table:
- id, order_id (FK orders), course_id (FK courses), price (decimal 10,2), instructor_id (FK users nullable), timestamps

**coupons** table:
- id, code (unique), type (enum: percentage, fixed, default: percentage), value (decimal 10,2), min_order_amount (decimal 10,2 default 0), max_uses (nullable), used_count (default 0), user_limit (default 1), is_active (boolean default true), valid_from (timestamp nullable), valid_until (timestamp nullable), timestamps

**coupon_usages** table:
- id, coupon_id (FK coupons), user_id (FK users), order_id (FK orders), discount_amount (decimal 10,2), timestamps

**refunds** table:
- id, order_id (FK orders), user_id (FK users), amount (decimal 10,2), reason (text nullable), status (enum: pending, approved, rejected, default: pending), processed_by (FK users nullable), processed_at (nullable), timestamps

### Cart Tables

**carts** table:
- id, user_id (FK users unique), timestamps

**cart_items** table:
- id, cart_id (FK carts), course_id (FK courses), timestamps, unique(cart_id, course_id)

### Wishlist Table

**wishlists** table:
- id, user_id (FK users), course_id (FK courses), timestamps, unique(user_id, course_id)

### Certificate Table

**certificates** table:
- id, enrollment_id (FK enrollments), user_id (FK users), course_id (FK courses), certificate_number (unique), file_path (nullable), verification_url (nullable), issued_at (timestamp nullable), timestamps

### Notification & Announcement Tables

**notifications** table (Laravel default):
- id (uuid), type, notifiable_type, notifiable_id, data (text), read_at, timestamps

**announcements** table:
- id, course_id (FK courses nullable), instructor_id (FK users nullable), title, message (text), target_audience (enum: all, students, instructors, course_students, default: all), send_email (boolean default false), timestamps

### Support Ticket Tables

**support_tickets** table:
- id, user_id (FK users), ticket_number (unique), subject, status (enum: open, in_progress, resolved, closed, default: open), priority (enum: low, medium, high, urgent, default: medium), category (enum: technical, billing, course, other, default: other), assigned_to (FK users nullable), timestamps

**ticket_replies** table:
- id, ticket_id (FK support_tickets), user_id (FK users), message (text), is_staff_reply (boolean default false), timestamps

### Blog Tables

**blog_posts** table:
- id, author_id (FK users), title, slug (unique), excerpt (text nullable), content (long text nullable), thumbnail (nullable), status (enum: draft, published, default: draft), published_at (nullable), timestamps, softDeletes

**blog_categories** table:
- id, name, slug (unique), timestamps

**blog_post_category** pivot table:
- id, blog_post_id (FK blog_posts), blog_category_id (FK blog_categories), timestamps

### Badge & Gamification Tables

**badges** table:
- id, name, description (text nullable), icon (nullable), type (enum: enrollment, completion, quiz, review, default: enrollment), required_count (default 1), is_active (boolean default true), timestamps

**user_badges** table:
- id, user_id (FK users), badge_id (FK badges), awarded_at (timestamp), timestamps, unique(user_id, badge_id)

### Instructor Application & Payout Tables

**instructor_applications** table:
- id, user_id (FK users), bio (text nullable), expertise (text nullable), experience (text nullable), social_links (json nullable), status (enum: pending, approved, rejected, default: pending), reviewed_by (FK users nullable), reviewed_at (nullable), timestamps

**instructor_payouts** table:
- id, instructor_id (FK users), amount (decimal 10,2), commission (decimal 10,2 default 0), net_amount (decimal 10,2), payment_method (nullable), payment_details (json nullable), status (enum: pending, paid, default: pending), paid_at (nullable), note (text nullable), timestamps

### Live Session Table

**live_sessions** table:
- id, course_id (FK courses), instructor_id (FK users), title, description (text nullable), meeting_url (nullable), meeting_id (nullable), starts_at (timestamp), ends_at (timestamp nullable), status (enum: scheduled, live, ended, cancelled, default: scheduled), timestamps

### Settings Table

**settings** table:
- id, key (unique), value (text nullable), group (default: general), timestamps

---

**Migration এর পরে:**

`php artisan migrate` run করতে হবে।

Spatie permission tables এর জন্য `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"` এবং তারপর `php artisan migrate` করতে হবে।

---

## Step 1 — Initial Project Setup

**লক্ষ্য:** Project টা LMS এর জন্য প্রস্তুত করা

**কাজের তালিকা:**

`config/lms.php` নামে একটি নতুন config file তৈরি করতে হবে যেখানে instructor commission rate, default currency, certificate storage path, video storage path, এবং file size limits থাকবে।

`.env` file এ bKash, SSLCommerz, Stripe, Bunny CDN এর জন্য প্রয়োজনীয় variable গুলো যোগ করতে হবে।

`config/cors.php` আপডেট করতে হবে যাতে Vue frontend (localhost:5173) থেকে API call করা যায়।

`app/Http/Middleware/CheckUserStatus.php` নামে একটি middleware তৈরি করতে হবে। এটি দেখবে authenticated user এর status active আছে কিনা। banned হলে 403, inactive হলে 403 response দেবে।

এই middleware টি `bootstrap/app.php` এ `active.user` নামে register করতে হবে।

`routes/api.php` এ একটি health check route যোগ করতে হবে যেটি GET `/api/health` এ response দেবে।

---

## Step 2 — Authentication System

**লক্ষ্য:** User register, login, logout এবং profile management

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Auth/AuthController.php` — এই controller এ নিচের methods থাকবে।

`app/Services/AuthService.php` — সব business logic এখানে থাকবে।

**register method:**
- name, email, password, role (শুধু student বা instructor, admin হওয়া যাবে না) নেবে
- User তৈরি করবে, UserProfile auto তৈরি করবে, Spatie দিয়ে role assign করবে
- Sanctum token তৈরি করবে এবং user ও token return করবে
- UserRegistered event fire করবে

**login method:**
- email ও password নেবে
- User না থাকলে 404, password ভুল হলে 401, banned/inactive হলে 403
- last_login_at update করবে, পুরনো tokens delete করবে
- নতুন Sanctum token তৈরি করে return করবে
- ActivityLog এ login record করবে

**logout method:**
- Current token delete করবে

**me method:**
- Auth user এর তথ্য profile ও roles সহ return করবে

**updateProfile method:**
- name, bio, phone, country, avatar update করবে
- Avatar upload হলে validate করে storage এ রাখবে, পুরনোটা delete করবে

**changePassword method:**
- current_password verify করবে, নতুন password set করবে, সব tokens delete করবে

**forgotPassword method:**
- Email এ password reset link পাঠাবে (60 মিনিট valid)

**resetPassword method:**
- Token validate করে password reset করবে

**তৈরি করতে হবে (Form Requests):**

`RegisterRequest` — name, email unique, password confirmed, role in student/instructor

`LoginRequest` — email, password required

`UpdateProfileRequest` — name optional, avatar image max 2MB, bio optional

`ChangePasswordRequest` — current_password, password confirmed

**তৈরি করতে হবে (API Resource):**

`UserResource` — id, name, email, role, avatar_url (full URL), status, timezone, created_at, profile যখন load করা থাকবে

---

## Step 3 — Category System

**লক্ষ্য:** Course category CRUD এবং public listing

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Admin/CategoryController.php`

`app/Http/Controllers/Api/Public/CategoryController.php`

**Admin CategoryController methods:**

index — সব categories children ও courses_count সহ। Cache করতে হবে 5 মিনিটের জন্য।

store — name থেকে slug auto generate করতে হবে। Slug unique হতে হবে। ActivityLog record করতে হবে। Cache clear করতে হবে।

show — নির্দিষ্ট category তার children ও published courses সহ।

update — Same as store, সব field optional।

destroy — Published courses থাকলে delete করা যাবে না। Children থাকলে delete করা যাবে না।

reorder — Array of id ও sort_order নিয়ে bulk update করবে।

**Public CategoryController methods:**

index — শুধু active categories, courses_count সহ।

show — Category slug দিয়ে, published courses paginated।

**তৈরি করতে হবে (Form Requests):**

`StoreCategoryRequest` — name required, slug nullable (auto generate), parent_id nullable exists, sort_order integer

**তৈরি করতে হবে (API Resource):**

`CategoryResource` — id, name, slug, icon, color, description, parent_id, courses_count, children যখন load করা থাকবে

---

## Step 4 — Course System

**লক্ষ্য:** Public course browsing, Instructor course management, Admin course management

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Public/CourseController.php`

`app/Http/Controllers/Api/Instructor/CourseController.php`

`app/Http/Controllers/Api/Admin/CourseController.php`

`app/Services/CourseService.php`

**Public CourseController methods:**

index — শুধু published courses। Filter করা যাবে: category slug, level, language, price (free/paid), minimum rating, keyword search (title ও description এ)। Sort করা যাবে: popular, newest, price_low, price_high, rating। Paginate 12টা করে। instructor ও category eager load করতে হবে।

show — Slug দিয়ে course। Instructor, category, tags, sections (শুধু preview lessons), approved reviews (৫টা) eager load। User logged in থাকলে enrollment status ও progress যোগ করতে হবে।

featured — is_featured=true ও published courses। Max ৮টা। Cache করতে হবে।

**Instructor CourseController methods:**

index — শুধু নিজের courses। প্রতিটিতে total_students, total_revenue, average_rating।

store — instructor_id নিজে set করবে, status draft দিয়ে শুরু। Thumbnail upload করলে store করবে। Tags sync করবে।

update — Policy check করবে নিজের course কিনা। Published course এর price ও level edit করা যাবে না।

submit — Status draft থেকে review তে পাঠাবে। Admin কে notification দেবে।

destroy — শুধু draft status এর course delete করা যাবে।

**Admin CourseController methods:**

index — সব courses, filter করা যাবে status, category, instructor দিয়ে। Search করা যাবে।

show — সব details, enrollments count, total revenue সহ।

updateStatus — Status change করবে। published করলে published_at set হবে। Enrolled students কে notification যাবে। ActivityLog record হবে।

toggleFeatured — is_featured toggle করবে। Cache clear করবে।

destroy — Active enrollments থাকলে delete করা যাবে না। Soft delete করবে।

**তৈরি করতে হবে (Form Requests):**

`StoreCourseRequest` — title, category_id exists, short_description max 500, level in enum, language, price numeric min 0, discount_price less than price, thumbnail image max 2MB, requirements array, what_you_learn array, tags array

**তৈরি করতে হবে (Policies):**

`CoursePolicy` — update: নিজের course বা admin। delete: নিজের course বা admin, status draft হতে হবে। publish: শুধু admin।

**তৈরি করতে হবে (API Resources):**

`CourseResource` — public listing এর জন্য। id, title, slug, thumbnail_url, current_price, is_free, discount_percent, level, language, duration_formatted, total_lessons, total_students, average_rating, instructor name ও avatar, category name ও slug, tags।

`CourseDetailResource` — single course page এর জন্য। CourseResource এর সব কিছু plus sections (preview lessons only), what_you_learn, requirements, target_audience।

`AdminCourseResource` — admin panel এর জন্য। সব কিছু plus total_revenue, enrollments_count।

---

## Step 5 — Curriculum (Sections & Lessons)

**লক্ষ্য:** Instructor নিজের course এর sections ও lessons manage করতে পারবে

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Instructor/CurriculumController.php`

**Section methods:**

storeSection — Course id নিয়ে section তৈরি করবে। Policy check করবে course নিজের কিনা।

updateSection — Section update করবে।

deleteSection — Lessons থাকলে delete করা যাবে না, error দেবে।

reorderSections — Array of id ও sort_order নিয়ে bulk sort_order update।

**Lesson methods:**

storeLesson — Section id নিয়ে lesson তৈরি করবে। Course stats update করবে।

updateLesson — Lesson update করবে।

deleteLesson — Delete করবে। Course stats update করবে।

reorderLessons — Bulk sort_order update।

uploadVideo — Video file নেবে (mp4, mov, avi, max 500MB)। Storage এ রাখবে। Duration বের করার চেষ্টা করবে। Lesson এর video_url ও duration_seconds update করবে।

uploadResource — File attach করবে lesson এ। Title required।

deleteResource — Storage থেকে file delete করবে, record delete করবে।

togglePreview — is_preview toggle করবে।

togglePublish — is_published toggle করবে।

---

## Step 6 — Enrollment System

**লক্ষ্য:** Student course এ enroll করতে পারবে, progress track করতে পারবে

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Student/EnrollmentController.php`

`app/Services/EnrollmentService.php`

**methods:**

enroll — Free course হলে সরাসরি enroll। Already enrolled হলে error। Paid course হলে error বলবে কিনতে হবে। CourseEnrolled event fire করবে।

myEnrollments — নিজের সব enrollments, course ও progress সহ। Filter: in_progress, completed, all। Paginate ১০টা করে।

showEnrollment — Policy check। Enrollment এর সব details, sections ও lessons এর progress সহ।

markLessonComplete — LessonProgress এ is_completed true করবে। enrollment recalculateProgress() call করবে। Progress 100% হলে CourseCompleted event fire করবে।

updateVideoProgress — watched_percent ও watch_duration_seconds update করবে। Enrollment এর last_accessed_at update করবে।

getNextLesson — Current lesson এর পরের lesson return করবে।

---

## Step 7 — Quiz System

**লক্ষ্য:** Instructor quiz তৈরি করবে, student quiz দেবে

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Instructor/QuizController.php`

`app/Http/Controllers/Api/Student/QuizController.php`

**Instructor methods:**

store — Quiz তৈরি করবে। Questions ও options nested input হিসেবে নেবে, একসাথে তৈরি করবে।

update — Quiz update করবে।

destroy — Quiz delete করবে।

storeQuestion — Question তৈরি করবে। কমপক্ষে ২টা option ও ১টা correct option থাকতে হবে।

updateQuestion — Question ও options update করবে।

deleteQuestion — Question delete করবে।

results — সব students এর attempts দেখাবে। Pass rate ও average score calculate করবে।

**Student methods:**

show — Enrollment check করবে। Attempt limit check করবে। shuffle_questions true হলে random order করবে। Correct options hide করবে।

submit — Answers evaluate করবে। Score ও percentage calculate করবে। pass_percentage এর সাথে তুলনা করবে। QuizAttempt তৈরি করবে। show_answers true হলে correct answers return করবে।

myAttempts — User এর সব attempts এই quiz এর জন্য। Best score সহ।

---

## Step 8 — Review & Discussion System

**লক্ষ্য:** Student review দিতে পারবে, lesson এ question করতে পারবে

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/ReviewController.php`

`app/Http/Controllers/Api/Admin/ReviewController.php`

`app/Http/Controllers/Api/DiscussionController.php`

**Review methods (Student):**

index — Approved reviews paginated। Rating distribution (কতটা 5 star, 4 star etc)।

store — Enrollment check, already reviewed check। Review তৈরি করবে। ReviewObserver automatically course stats update করবে।

update — Policy: নিজের review।

destroy — Policy: নিজের review।

**Review methods (Admin):**

index — সব reviews, filter by status।

approve — status approved করবে।

reject — status rejected করবে।

reply — instructor_reply যোগ করবে।

**Discussion methods:**

index — Top-level discussions with replies count। Enrollment check।

store — Discussion তৈরি করবে। Enrollment check।

reply — Reply তৈরি করবে, parent_id set করবে।

update — Policy: নিজেরটা।

destroy — Policy: নিজেরটা বা admin/instructor।

markAsAnswer — শুধু instructor বা admin। is_answer true করবে।

upvote — upvotes increment করবে। নিজেরটা upvote করা যাবে না।

---

## Step 9 — Cart & Payment System

**লক্ষ্য:** Cart management এবং payment processing

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Payment/CartController.php`

`app/Http/Controllers/Api/Payment/CheckoutController.php`

`app/Services/CartService.php`

`app/Services/OrderService.php`

`app/Services/Payment/BkashService.php`

`app/Services/Payment/SslcommerzService.php`

`app/Services/Payment/StripeService.php`

**Cart methods:**

getCart — Cart items with course details। Subtotal calculate করবে।

addToCart — Already enrolled check। Already in cart check। Course published check। Cart ও CartItem তৈরি করবে।

removeFromCart — CartItem delete করবে।

applyCoupon — Coupon validate করবে (active, valid, user limit, min order amount)। Discount calculate করবে। Session এ save করবে।

removeCoupon — Session থেকে coupon clear করবে।

**Checkout methods:**

initiate — Cart থেকে Order তৈরি করবে। Coupon থাকলে apply করবে। Payment method অনুযায়ী gateway call করবে। bKash হলে payment_url return করবে। SSLCommerz হলে redirect_url return করবে। Stripe হলে client_secret return করবে।

bkashCallback — bKash এর callback handle করবে। Payment verify করবে।

sslcommerzSuccess — SSLCommerz success handle করবে। Payment verify করবে।

sslcommerzFail — Order status failed করবে।

stripeWebhook — Stripe webhook handle করবে।

**Payment successful হলে যা হবে (private method):**

Order status paid করবে। order.createEnrollments() call করবে। Coupon used_count increment করবে। CouponUsage record তৈরি করবে। Cart clear করবে। PaymentSuccessful event fire করবে।

**BkashService এ যা থাকবে:**

bKash API token নেওয়ার method। Payment create করার method। Payment execute করার method। Payment status check করার method। Refund করার method। Config থেকে credentials নেবে। Sandbox ও Live URL support থাকবে।

**SslcommerzService এ যা থাকবে:**

Payment initiate করার method যেটা redirect URL return করবে। IPN validate করার method।

---

## Step 10 — Admin Dashboard APIs

**লক্ষ্য:** Admin এর জন্য statistics ও analytics

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Admin/DashboardController.php`

**methods:**

stats — এই তথ্যগুলো return করবে: total courses by status breakdown, total users by role ও new this month, total enrollments with completed vs in_progress ও new this month, total revenue with this month ও last month ও growth percent, pending reviews count, pending courses count, open support tickets count। Cache করবে ৫ মিনিটের জন্য।

revenueChart — Last 12 months এর revenue মাস অনুযায়ী group করে return করবে।

enrollmentChart — Last 30 days এর enrollments দিন অনুযায়ী group করে return করবে।

topCourses — Top 5 courses by enrollment এবং top 5 courses by revenue।

topInstructors — Top 5 instructors by revenue এবং by students।

categoryStats — প্রতিটি category এর courses_count, enrollments_count, revenue।

recentActivity — Last 20 activity logs, user name সহ।

---

## Step 11 — Certificate System

**লক্ষ্য:** Course complete হলে certificate generate ও download

**তৈরি করতে হবে:**

`app/Services/CertificateService.php`

`app/Http/Controllers/Api/Student/CertificateController.php`

`resources/views/certificates/template.blade.php`

**CertificateService এ যা থাকবে:**

generate method — Certificate number তৈরি করবে (CERT- prefix)। Verification URL তৈরি করবে। Blade template থেকে DomPDF দিয়ে PDF generate করবে। Storage এ save করবে। Certificate record তৈরি করবে। Enrollment এ certificate_issued true করবে।

verify method — Certificate number দিয়ে certificate খুঁজে return করবে।

**Certificate template এ যা থাকবে:**

Student এর নাম। Course এর নাম। Instructor এর নাম। Complete করার তারিখ। Certificate number। Verification URL এর QR code। Professional design।

**CertificateController methods:**

index — নিজের সব certificates।

download — Policy check। PDF download করবে।

verify — Public route। Certificate number দিয়ে verify করবে (QR scan করলে আসবে)।

---

## Step 12 — Notification & Announcement System

**লক্ষ্য:** User কে notify করা, admin announcement পাঠানো

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/NotificationController.php`

`app/Http/Controllers/Api/Admin/AnnouncementController.php`

**Notification methods:**

index — Auth user এর notifications paginated।

markAsRead — Single notification read করবে।

markAllAsRead — সব read করবে।

unreadCount — Unread count return করবে (Vue frontend polling করবে)।

**Announcement methods (Admin):**

index — সব announcements, filter by course_id ও target_audience।

store — Announcement তৈরি করবে। send_email true হলে target audience কে email Queue এ দেবে।

update, destroy, show — Standard CRUD।

---

## Step 13 — Support Ticket System

**লক্ষ্য:** User support নিতে পারবে

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/SupportTicketController.php` (Student)

`app/Http/Controllers/Api/Admin/SupportTicketController.php` (Admin)

**Student methods:**

index — নিজের tickets।

store — Ticket তৈরি করবে। TKT- prefix দিয়ে ticket number generate করবে।

show — Ticket with all replies।

addReply — Reply যোগ করবে।

**Admin methods:**

index — সব tickets। Filter: status, priority, category।

show — Ticket with all replies।

reply — Staff reply (is_staff_reply=true)।

updateStatus — open/in_progress/resolved/closed।

assign — Ticket কোনো admin কে assign করবে।

---

## Step 14 — Observers

**লক্ষ্য:** Model এর state change হলে automatically side effects হবে

**তৈরি করতে হবে:**

`app/Observers/UserObserver.php`

`app/Observers/CourseObserver.php`

`app/Observers/EnrollmentObserver.php`

`app/Observers/ReviewObserver.php`

`app/Observers/OrderObserver.php`

**UserObserver:**

created — UserProfile auto তৈরি করবে। Spatie দিয়ে default role assign করবে।

**CourseObserver:**

updated — Status published হলে published_at set করবে। Featured courses cache clear করবে।

deleted — Active enrollments is_active false করবে।

**EnrollmentObserver:**

created — Course এর total_students increment করবে।

updated — completed_at set হলে certificate_enabled হলে GenerateCertificateJob dispatch করবে।

**ReviewObserver:**

saved — course.updateStats() call করবে।

deleted — course.updateStats() call করবে।

**OrderObserver:**

updated — Status paid হলে order.createEnrollments() call করবে এবং SendPaymentReceiptJob dispatch করবে।

**AppServiceProvider এ সব Observer register করতে হবে।**

---

## Step 15 — Events, Listeners & Jobs

**লক্ষ্য:** Decoupled architecture, async processing

**Events তৈরি করতে হবে:**

UserRegistered, CourseEnrolled, PaymentSuccessful, CourseCompleted, QuizPassed

**Listeners তৈরি করতে হবে:**

UserRegistered হলে — SendWelcomeEmailListener (Job dispatch করবে)

CourseEnrolled হলে — SendEnrollmentConfirmationEmailListener (Job dispatch করবে)

PaymentSuccessful হলে — SendPaymentReceiptEmailListener (Job dispatch করবে)

CourseCompleted হলে — SendCourseCompletionEmailListener (Job dispatch করবে), AwardBadgeListener

QuizPassed হলে — AwardQuizBadgeListener

**Jobs তৈরি করতে হবে (সব implements ShouldQueue):**

SendWelcomeEmailJob — Welcome email পাঠাবে।

SendEnrollmentEmailJob — Enrollment confirmation email পাঠাবে।

SendPaymentReceiptEmailJob — Payment receipt email পাঠাবে, PDF invoice attach করবে।

SendCourseCompletionEmailJob — Completion email পাঠাবে, certificate attach করবে।

GenerateCertificateJob — CertificateService.generate() call করবে।

SendAnnouncementEmailJob — Announcement email পাঠাবে target audience কে।

**EventServiceProvider এ সব register করতে হবে।**

---

## Step 16 — Mail Templates

**লক্ষ্য:** Professional email design

**Mail classes তৈরি করতে হবে (সব implements ShouldQueue):**

WelcomeMail, EnrollmentConfirmationMail, PaymentReceiptMail, CourseCompletionMail, PasswordResetMail, AnnouncementMail

**Blade views তৈরি করতে হবে resources/views/emails/ এ:**

প্রতিটি email এ site logo, consistent header, footer থাকবে।

welcome — স্বাগতম message, platform link, get started button।

enrollment — Course name, instructor name, start learning button।

payment-receipt — Order number, items list, total amount।

completion — Congratulations message, certificate download link।

password-reset — Reset link (60 min expiry)।

announcement — Announcement title ও message।

---

## Step 17 — Badge / Gamification System

**লক্ষ্য:** Student কে badge দিয়ে motivate করা

**তৈরি করতে হবে:**

`app/Services/BadgeService.php`

`app/Notifications/BadgeEarnedNotification.php`

**BadgeService:**

checkAndAward method — User ও event type নেবে। সেই type এর active badges খুঁজবে। User এর count বের করবে (enrollment, completion, quiz pass etc)। count >= required_count হলে badge award করবে। User কে notification দেবে।

**BadgeEarnedNotification:**

Database notification। Badge name ও icon দিয়ে message তৈরি করবে।

**AwardBadgeListener এ যা হবে:**

CourseCompleted event এ completion badge check করবে।

QuizPassed event এ quiz badge check করবে।

---

## Step 18 — Instructor Earnings System

**লক্ষ্য:** Instructor নিজের earnings ও payout দেখতে পারবে

**তৈরি করতে হবে:**

`app/Http/Controllers/Api/Instructor/EarningsController.php`

**methods:**

index — Total earnings, this month, last month, pending payout। All payouts paginated।

chart — Last 12 months earnings মাস অনুযায়ী।

**Admin Payout Controller methods:**

index — সব pending payouts।

store — Payout record তৈরি করবে। Commission calculate করবে (config থেকে)।

markPaid — Status paid করবে। paid_at set করবে। Instructor কে notification দেবে।

---

## Step 19 — Policies এবং Final Authorization

**লক্ষ্য:** সব authorization policy এ থাকবে

**তৈরি করতে হবে:**

`CoursePolicy` — view, create, update, delete, publish এর rules।

`EnrollmentPolicy` — view এর rule (নিজেরটা বা admin)।

`ReviewPolicy` — update ও delete এর rule (নিজেরটা বা admin)।

`DiscussionPolicy` — update, delete, markAnswer এর rule।

`CertificatePolicy` — download এর rule (নিজেরটা বা admin)।

`SupportTicketPolicy` — view ও reply এর rule (নিজেরটা বা admin)।

**AuthServiceProvider এ সব Policy register করতে হবে।**

---

## Step 20 — Complete API Routes

**লক্ষ্য:** সব routes গুছিয়ে লেখা

**routes/api.php এ নিচের structure তে সব routes লিখতে হবে:**

Health check route — Public।

Auth routes — Public। throttle middleware দিতে হবে login ও register এ।

Public routes — Courses, categories, blog, certificate verify। No auth needed।

Payment callback routes — bKash, SSLCommerz, Stripe। No auth needed।

Authenticated routes group — auth:sanctum এবং active.user middleware।

এর ভেতরে:

Auth routes — logout, me, updateProfile, changePassword।

Notification routes।

Review ও Discussion routes।

Cart ও Checkout routes।

Student routes — enroll, enrollments, lesson progress, quiz, assignments, certificates, orders, wishlist, badges।

Instructor routes — role:instructor|admin middleware। Courses, curriculum, quizzes, assignments, live sessions, earnings।

Admin routes — role:admin middleware। Dashboard, categories, courses, users, enrollments, reviews, orders, refunds, coupons, payouts, announcements, support tickets, blog, badges, settings, activity logs, media, instructor applications।

---

## Step 21 — Database Seeder

**লক্ষ্য:** Development ও testing এর জন্য dummy data

**DatabaseSeeder এ যা থাকবে:**

1 জন admin user — email: admin@lms.com, password: password

2 জন instructor user — instructor1@lms.com, instructor2@lms.com

5 জন student user

5-8 টা categories (Technology, Design, Business, Marketing, Language, Photography, Music)

প্রতিটি instructor এর জন্য 2-3 টা course (different status)

প্রতিটি course এ 2-3 টা section ও প্রতি section এ 3-4 টা lesson

কিছু enrollments, reviews ও quiz attempts

---

## Step 22 — Final Optimization

**লক্ষ্য:** Production ready করা

**কাজের তালিকা:**

Queue table migration run করতে হবে।

Storage link তৈরি করতে হবে।

Rate limiting ঠিক করতে হবে — auth routes এ 10 per minute, api routes এ 60 per minute।

`php artisan route:list` দিয়ে সব routes check করতে হবে।

`php artisan config:cache` এবং `php artisan optimize` run করতে হবে।

API documentation তৈরি করতে হবে — প্রতিটি endpoint এর method, URL, request body, response format।

---

## কীভাবে AI IDE তে Use করবে

এই PLAN.md file টা project root এ রাখো।

তারপর AI IDE chat এ লেখো:

> "PLAN.md পড়ো। আমার Laravel 12 LMS project এ Step 0 থেকে শুরু করো। প্রতিটি Step এর কাজ শেষ হলে আমাকে জানাও এবং পরের Step শুরু করার জন্য permission নাও।"

Step 0 শেষ হলে বলো: "Step 1 শুরু করো"

এভাবে Step 22 পর্যন্ত যাও।
