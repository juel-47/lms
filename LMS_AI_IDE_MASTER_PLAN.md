# ============================================================
#   LMS BACKEND — AI IDE MASTER PLAN
#   Laravel 12 + MySQL + Sanctum + Spatie Permission
#   এই file টা AI IDE তে দিলে সে পুরো backend বানাবে
# ============================================================

## PROJECT CONTEXT

আমার একটা LMS (Learning Management System) আছে।
- Framework: Laravel 12
- Database: MySQL
- Auth: Laravel Sanctum (API token)
- Permission: Spatie Laravel Permission
- Frontend: Vue 3 (laravel ar bitor thakbe)

Database migrations ও Models আগে থেকেই তৈরি আছে।
এখন আমাকে সম্পূর্ণ Backend বানাতে হবে।

---

## ডাটাবেস টেবিল লিস্ট (already exists)

users, user_profiles, oauth_providers, password_reset_tokens,
categories, courses, tags, course_tags,
course_sections, lessons, lesson_resources,
enrollments, lesson_progress,
quizzes, quiz_questions, quiz_options, quiz_attempts,
assignments, assignment_submissions,
orders, order_items, coupons, instructor_payouts,
reviews, discussions, wishlists, certificates,
live_sessions, announcements, notifications,
settings, activity_logs, media_files,
permissions, roles, model_has_permissions, model_has_roles, role_has_permissions

---

## Models লিস্ট (already exists — app/Models/)

User, UserProfile, OauthProvider,
Category, Course, Tag, CourseSection, Lesson, LessonResource,
Enrollment, LessonProgress,
Quiz, QuizQuestion, QuizOption, QuizAttempt,
Assignment, AssignmentSubmission,
Order, OrderItem, Coupon, InstructorPayout,
Review, Discussion, Wishlist, Certificate,
LiveSession, Announcement, Setting, ActivityLog

---

## এখন যা বানাতে হবে — STEP BY STEP

---

# ═══════════════════════════════════════════════
# STEP 1 — AUTH SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Auth/AuthController.php

বানাও নিচের methods সহ:

### register()
- Validation: name, email, password, password_confirmation, role(student/instructor)
- User create করো
- UserProfile auto create করো (observer দিয়ে)
- email_verified_at null রাখো
- Sanctum token return করো
- Response: { user, token, message }

### login()
- Validation: email, password
- Auth::attempt() দিয়ে check করো
- Status banned check করো → 403 return
- last_login_at update করো
- ActivityLog::record() করো
- Sanctum token return করো
- Response: { user, token, message }

### logout()
- currentAccessToken()->delete()
- Response: { message }

### me()
- auth()->user() with profile, roles
- Response: { user }

### updateProfile()
- Validation: name, avatar, timezone, locale
- UserProfile update করো
- Response: { user, message }

### changePassword()
- Validation: current_password, password, password_confirmation
- Hash::check() দিয়ে verify করো
- Update password
- Response: { message }

### forgotPassword()
- Email দিয়ে user খোঁজো
- PasswordResetToken create করো (expires 60 min)
- Mail::to()->queue(new PasswordResetMail($token))
- Response: { message }

### resetPassword()
- Token validate করো
- Password update করো
- Token delete করো
- Response: { message }

---

# ═══════════════════════════════════════════════
# STEP 2 — CATEGORY SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Admin/CategoryController.php

### index()
- সব categories with children and courses_count
- Response: paginated list

### store()
- Validation: name(required), slug(auto-generate from name), parent_id(nullable), icon, color, description, sort_order
- Slug unique check করো
- ActivityLog record করো
- Response: { category, message }

### show($id)
- Category with children, courses (published, paginated)
- Response: { category }

### update($id)
- Same validation as store
- ActivityLog record করো
- Response: { category, message }

### destroy($id)
- Check: courses আছে কিনা → থাকলে 422 error
- Soft delete না, hard delete
- ActivityLog record করো
- Response: { message }

### reorder()
- Array of { id, sort_order } নেবে
- Bulk update করবে
- Response: { message }

---

# ═══════════════════════════════════════════════
# STEP 3 — COURSE SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Admin/CourseController.php
## File: app/Http/Controllers/Api/Instructor/CourseController.php
## File: app/Http/Controllers/Api/Public/CourseController.php

### Admin CourseController:
- index() → সব courses, filter by status/category/instructor, search by title, paginate
- show($id) → full details with sections, lessons, enrollments count, revenue
- updateStatus($id) → draft/review/published/archived status change
- destroy($id) → soft delete
- featured($id) → toggle is_featured
- AdminCourseResource use করো (সব data দেখাবে)

### Instructor CourseController:
- index() → শুধু নিজের courses
- store() → নতুন course তৈরি, instructor_id = auth()->id()
- show($id) → Policy check: শুধু নিজের course দেখতে পারবে
- update($id) → Policy check, status published হলে edit সীমিত
- destroy($id) → শুধু draft course delete করতে পারবে
- submit($id) → status draft → review তে পাঠাবে

### Public CourseController:
- index() → শুধু published courses, filter: category, level, language, price(free/paid), rating, search
- show($slug) → full course details + enrollment status + progress (if enrolled)
- featured() → is_featured=true courses
- search() → title, description, tags দিয়ে search

## File: app/Http/Controllers/Api/Instructor/CurriculumController.php

### sections:
- storeSsection($courseId) → CourseSection create
- updateSection($courseId, $sectionId) → update
- deleteSection($sectionId) → lessons না থাকলে delete
- reorderSections($courseId) → sort_order bulk update

### lessons:
- storeLesson($sectionId) → Lesson create
- updateLesson($lessonId) → update
- deleteLesson($lessonId) → delete
- reorderLessons($sectionId) → sort_order bulk update
- uploadVideo($lessonId) → video file নেবে, storage তে রাখবে, duration extract করবে
- uploadResource($lessonId) → file attach করবে

---

# ═══════════════════════════════════════════════
# STEP 4 — ENROLLMENT SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Student/EnrollmentController.php

### enroll($courseId)
- Free course হলে সরাসরি Enrollment create করো
- Paid course হলে 422 → "Please purchase first"
- Already enrolled check করো
- EnrollmentCreated event fire করো
- Response: { enrollment, message }

### myEnrollments()
- auth user এর সব enrollments with course, progress
- filter: in_progress / completed
- Response: paginated

### progress($enrollmentId)
- Enrollment detail with all lesson progress
- Response: { enrollment, sections_with_progress }

### markLessonComplete($lessonId)
- LessonProgress update করো is_completed = true
- enrollment->recalculateProgress() call করো
- 100% হলে CertificateService::generate() call করো
- Response: { progress_percent, is_course_completed }

### updateVideoProgress($lessonId)
- watched_percent, watch_duration_seconds update করো
- Response: { message }

---

# ═══════════════════════════════════════════════
# STEP 5 — PAYMENT SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Payment/CartController.php

### addToCart($courseId)
- Session বা DB তে cart রাখো (session দিয়ে শুরু করো)
- Already enrolled check করো
- Response: { cart, message }

### removeFromCart($courseId)
- Response: { cart, message }

### getCart()
- Cart items with course details, prices
- Response: { items, subtotal }

### applyCoupon()
- Coupon validate করো (Coupon model এর is_valid, hasUserExceededLimit)
- Discount calculate করো
- Session এ save করো
- Response: { discount_amount, new_total }

## File: app/Http/Controllers/Api/Payment/CheckoutController.php

### initiate()
- Cart থেকে Order create করো (status: pending)
- OrderItem create করো প্রতিটি course এর জন্য
- Payment method অনুযায়ী gateway call করো:
  - bkash: BkashService::createPayment($order)
  - sslcommerz: SslcommerzService::initiate($order)
  - stripe: StripeService::createPaymentIntent($order)
- Response: { order_number, payment_url / client_secret }

### bkashCallback() → bKash থেকে redirect আসবে
### sslcommerzSuccess() → SSLCommerz success callback
### sslcommerzFail() → SSLCommerz fail callback
### stripeWebhook() → Stripe webhook

### paymentSuccess($orderNumber)
- Order status → paid, paid_at = now()
- order->createEnrollments() call করো
- Coupon used_count increment করো
- PaymentSuccessful event fire করো
- Response: { message, enrollments }

## File: app/Services/Payment/BkashService.php
## File: app/Services/Payment/SslcommerzService.php
## File: app/Services/Payment/StripeService.php

প্রতিটিতে:
- createPayment() / initiate() method
- verifyPayment() method
- config থেকে credentials নেবে

---

# ═══════════════════════════════════════════════
# STEP 6 — QUIZ SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Instructor/QuizController.php

### store($courseId) → Quiz create
### update($quizId) → update
### destroy($quizId) → delete
### storeQuestion($quizId) → QuizQuestion + QuizOption create
### updateQuestion($questionId) → update
### deleteQuestion($questionId) → delete

## File: app/Http/Controllers/Api/Student/QuizController.php

### show($quizId)
- Enrollment check করো
- Attempt limit check করো (quiz->canUserAttempt())
- shuffle_questions হলে random করো
- is_preview ছাড়া correct option hide করো
- Response: { quiz, questions_with_options }

### submit($quizId)
- Validation: answers array [question_id => option_id(s)]
- প্রতিটি answer evaluate করো
- Score, percentage calculate করো
- pass_percentage check করো
- QuizAttempt create করো
- Response: { attempt, score, percentage, passed, correct_answers (if show_answers) }

### myAttempts($quizId)
- User এর সব attempts for this quiz
- Response: { attempts }

---

# ═══════════════════════════════════════════════
# STEP 7 — REVIEW SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Student/ReviewController.php

### store($courseId)
- Enrollment check: enrolled না হলে 403
- Already reviewed check
- store review (status: pending)
- Course average_rating update করো (Observer দিয়ে)
- Response: { review, message }

### update($reviewId) → নিজের review update
### destroy($reviewId) → নিজের review delete

## File: app/Http/Controllers/Api/Admin/ReviewController.php

### index() → সব pending reviews
### approve($id) → status approved, course stats update
### reject($id) → status rejected
### instructorReply($id) → instructor reply add করো

---

# ═══════════════════════════════════════════════
# STEP 8 — DISCUSSION / Q&A SYSTEM
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/DiscussionController.php

### index($lessonId) → top-level discussions with replies count, enrollment check
### store($lessonId) → create discussion, enrollment check
### reply($discussionId) → create reply (parent_id set)
### update($id) → শুধু নিজেরটা
### destroy($id) → নিজেরটা বা admin/instructor
### markAsAnswer($id) → শুধু instructor/admin
### upvote($id) → upvotes increment

---

# ═══════════════════════════════════════════════
# STEP 9 — ADMIN DASHBOARD APIs
# ═══════════════════════════════════════════════

## File: app/Http/Controllers/Api/Admin/DashboardController.php

### stats()
- total_courses (by status breakdown)
- total_users (by role breakdown)
- total_enrollments (completed vs in_progress)
- total_revenue (paid orders sum)
- new_users_this_month
- new_enrollments_this_month
- revenue_this_month
- revenue_growth_percent (vs last month)
- Response: { stats }

### revenueChart()
- Last 12 months revenue grouped by month
- Response: { months[], amounts[] }

### topCourses()
- Top 5 courses by enrollment count
- Top 5 courses by revenue
- Response: { by_enrollment[], by_revenue[] }

### recentActivity()
- Last 20 activity_logs with user
- Response: { activities[] }

### categoryStats()
- প্রতিটি category তে কতটা course, enrollment, revenue
- Response: { categories[] }

---

# ═══════════════════════════════════════════════
# STEP 10 — API RESOURCES (JSON Response Format)
# ═══════════════════════════════════════════════

বানাও app/Http/Resources/ এ:

### UserResource
fields: id, name, email, role, avatar_url, status, created_at
+ profile (when loaded)

### CourseResource (Public)
fields: id, title, slug, short_description, thumbnail_url,
price, discount_price, current_price, is_free, is_on_sale,
discount_percent, level, language, duration_formatted,
total_lessons, total_students, average_rating, total_reviews,
instructor (name, avatar), category (name, slug),
tags[], status, published_at

### CourseDetailResource (Public — single course page)
CourseResource + sections (with lessons preview only),
what_you_learn[], requirements[], is_enrolled (if auth)

### AdminCourseResource
CourseDetailResource + all lessons (not just preview), revenue, enrollments_count

### EnrollmentResource
fields: id, course (CourseResource), progress_percent,
enrolled_at, completed_at, is_completed, certificate_issued

### OrderResource
fields: id, order_number, items (course title, price),
subtotal, discount_amount, total_amount, currency,
status, status_badge_color, payment_method, paid_at

### ReviewResource
fields: id, user (name, avatar), rating, stars, comment,
status, instructor_reply, created_at

### QuizAttemptResource
fields: id, quiz (title), score, total_points, percentage,
passed, time_taken_formatted, attempted_at

---

# ═══════════════════════════════════════════════
# STEP 11 — FORM REQUESTS (Validation)
# ═══════════════════════════════════════════════

বানাও app/Http/Requests/ এ:

### Auth:
- RegisterRequest → name, email, password, password_confirmation, role
- LoginRequest → email, password
- UpdateProfileRequest → name, avatar(image|max:2048), timezone, locale
- ChangePasswordRequest → current_password, password, password_confirmation

### Course:
- StoreCourseRequest → title, category_id, short_description, level, language, price(>=0)
- UpdateCourseRequest → same as store, all nullable
- StoreSectionRequest → title, sort_order
- StoreLessonRequest → title, content_type, is_preview, sort_order

### Payment:
- InitiatePaymentRequest → payment_method(in:bkash,sslcommerz,stripe)
- ApplyCouponRequest → code(required|exists:coupons)

### Review:
- StoreReviewRequest → rating(1-5), comment(nullable|max:1000)

---

# ═══════════════════════════════════════════════
# STEP 12 — POLICIES (Authorization)
# ═══════════════════════════════════════════════

বানাও app/Policies/ এ:

### CoursePolicy:
- view($user, $course) → published হলে সবাই, নাহলে instructor/admin
- create($user) → role instructor বা admin
- update($user, $course) → instructor_id === user->id বা admin
- delete($user, $course) → same as update + status must be draft
- publish($user, $course) → শুধু admin

### EnrollmentPolicy:
- view($user, $enrollment) → user_id === user->id বা admin
- create($user, $course) → not already enrolled, course published

### ReviewPolicy:
- create($user, $course) → enrolled in course, not already reviewed
- update($user, $review) → review->user_id === user->id
- delete($user, $review) → same as update বা admin

### DiscussionPolicy:
- update($user, $discussion) → discussion->user_id === user->id
- delete($user, $discussion) → user->id বা admin/instructor of course
- markAnswer($user, $discussion) → course instructor বা admin

---

# ═══════════════════════════════════════════════
# STEP 13 — OBSERVERS (Auto Side Effects)
# ═══════════════════════════════════════════════

বানাও app/Observers/ এ:

### UserObserver:
- created() → UserProfile::create(['user_id' => $user->id])
             → Admin কে notification দাও (new user registered)

### CourseObserver:
- updated() → status published হলে published_at = now() set করো
            → Enrolled students কে notification দাও (if content updated)
- deleted() → Enrollment গুলো is_active = false করো

### EnrollmentObserver:
- created() → Course total_students increment
            → Student কে welcome notification দাও
- updated() → completed_at set হলে Certificate generate করো (Job dispatch)

### ReviewObserver:
- saved() → Course average_rating ও total_reviews recalculate করো
- deleted() → same recalculate

### OrderObserver:
- updated() → status paid হলে order->createEnrollments() call করো
            → Invoice email dispatch করো

---

# ═══════════════════════════════════════════════
# STEP 14 — EVENTS & LISTENERS
# ═══════════════════════════════════════════════

### Events:
- UserRegistered($user)
- CourseEnrolled($enrollment)
- PaymentSuccessful($order)
- CourseCompleted($enrollment)
- QuizPassed($attempt)

### Listeners:
- UserRegistered → SendWelcomeEmail, AssignStudentRole
- CourseEnrolled → SendEnrollmentConfirmationEmail, UpdateCourseStudentCount
- PaymentSuccessful → CreateEnrollments, SendPaymentReceiptEmail, IncrementCouponUsage
- CourseCompleted → GenerateCertificate (Job dispatch), SendCompletionEmail
- QuizPassed → SendQuizPassedNotification

---

# ═══════════════════════════════════════════════
# STEP 15 — JOBS (Queue)
# ═══════════════════════════════════════════════

বানাও app/Jobs/ এ:

### SendWelcomeEmailJob($user)
- Mail::to($user)->send(new WelcomeMail($user))

### SendEnrollmentEmailJob($enrollment)
- Mail::to($enrollment->user)->send(new EnrollmentConfirmationMail($enrollment))

### GenerateCertificateJob($enrollment)
- CertificateService::generate($enrollment) call করো
- PDF তৈরি করো DomPDF দিয়ে
- Storage তে save করো
- Certificate record create করো
- Email পাঠাও certificate attached করে

### SendPaymentReceiptJob($order)
- PDF invoice generate করো
- Mail::to($order->user)->send(new PaymentReceiptMail($order))

সব Job এ: implements ShouldQueue, use Dispatchable, InteractsWithQueue, Queueable, SerializesModels

---

# ═══════════════════════════════════════════════
# STEP 16 — SERVICES (Business Logic)
# ═══════════════════════════════════════════════

### app/Services/CertificateService.php
- generate(Enrollment $enrollment): Certificate
  - certificate_number = 'CERT-' . strtoupper(uniqid())
  - DomPDF দিয়ে PDF বানাও resources/views/certificates/template.blade.php থেকে
  - storage/app/public/certificates/ তে save করো
  - Certificate model create করো
  - enrollment->update(['certificate_issued' => true]) করো
  - return $certificate

### app/Services/CourseStatsService.php
- updateStats(Course $course): void
  - total_lessons, total_students, average_rating, total_reviews, total_duration_seconds update

### app/Services/Payment/BkashService.php
- createPayment(Order $order): array → { payment_url, payment_id }
- executePayment(string $paymentId): bool
- config: BKASH_APP_KEY, BKASH_APP_SECRET, BKASH_USERNAME, BKASH_PASSWORD

### app/Services/Payment/SslcommerzService.php
- initiate(Order $order): string → redirect url
- validate(array $postData): bool
- config: SSLCOMMERZ_STORE_ID, SSLCOMMERZ_STORE_PASSWORD, SSLCOMMERZ_SANDBOX

---

# ═══════════════════════════════════════════════
# STEP 17 — ROUTES (api.php)
# ═══════════════════════════════════════════════

## routes/api.php এ লেখো:

```php
// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

// Public course routes
Route::get('/courses', [PublicCourseController::class, 'index']);
Route::get('/courses/featured', [PublicCourseController::class, 'featured']);
Route::get('/courses/{slug}', [PublicCourseController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);

// Payment callbacks (no auth needed)
Route::post('/payment/bkash/callback', [CheckoutController::class, 'bkashCallback']);
Route::post('/payment/sslcommerz/success', [CheckoutController::class, 'sslcommerzSuccess']);
Route::post('/payment/sslcommerz/fail', [CheckoutController::class, 'sslcommerzFail']);
Route::post('/payment/stripe/webhook', [CheckoutController::class, 'stripeWebhook']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    // Cart & Checkout
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'getCart']);
        Route::post('/add/{courseId}', [CartController::class, 'addToCart']);
        Route::delete('/remove/{courseId}', [CartController::class, 'removeFromCart']);
        Route::post('/coupon', [CartController::class, 'applyCoupon']);
    });
    Route::post('/checkout/initiate', [CheckoutController::class, 'initiate']);

    // Student routes
    Route::prefix('student')->group(function () {
        Route::get('/enrollments', [EnrollmentController::class, 'myEnrollments']);
        Route::post('/enroll/{courseId}', [EnrollmentController::class, 'enroll']);
        Route::get('/enrollment/{id}/progress', [EnrollmentController::class, 'progress']);
        Route::post('/lesson/{lessonId}/complete', [EnrollmentController::class, 'markLessonComplete']);
        Route::post('/lesson/{lessonId}/video-progress', [EnrollmentController::class, 'updateVideoProgress']);
        Route::get('/certificates', [CertificateController::class, 'index']);
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/wishlist/{courseId}', [WishlistController::class, 'toggle']);
        Route::get('/wishlist', [WishlistController::class, 'index']);
    });

    // Quiz routes (Student)
    Route::get('/quiz/{quizId}', [StudentQuizController::class, 'show']);
    Route::post('/quiz/{quizId}/submit', [StudentQuizController::class, 'submit']);
    Route::get('/quiz/{quizId}/attempts', [StudentQuizController::class, 'myAttempts']);

    // Reviews
    Route::post('/courses/{courseId}/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

    // Discussions
    Route::get('/lessons/{lessonId}/discussions', [DiscussionController::class, 'index']);
    Route::post('/lessons/{lessonId}/discussions', [DiscussionController::class, 'store']);
    Route::post('/discussions/{id}/reply', [DiscussionController::class, 'reply']);
    Route::put('/discussions/{id}', [DiscussionController::class, 'update']);
    Route::delete('/discussions/{id}', [DiscussionController::class, 'destroy']);
    Route::post('/discussions/{id}/upvote', [DiscussionController::class, 'upvote']);

    // Instructor routes
    Route::middleware('role:instructor|admin')->prefix('instructor')->group(function () {
        Route::apiResource('courses', InstructorCourseController::class);
        Route::post('/courses/{id}/submit', [InstructorCourseController::class, 'submit']);
        Route::apiResource('courses.sections', CurriculumController::class);
        Route::post('/sections/{sectionId}/lessons', [CurriculumController::class, 'storeLesson']);
        Route::put('/lessons/{lessonId}', [CurriculumController::class, 'updateLesson']);
        Route::delete('/lessons/{lessonId}', [CurriculumController::class, 'deleteLesson']);
        Route::post('/lessons/{lessonId}/video', [CurriculumController::class, 'uploadVideo']);
        Route::post('/lessons/{lessonId}/resources', [CurriculumController::class, 'uploadResource']);
        Route::apiResource('quizzes', InstructorQuizController::class);
        Route::post('/quizzes/{quizId}/questions', [InstructorQuizController::class, 'storeQuestion']);
        Route::put('/questions/{questionId}', [InstructorQuizController::class, 'updateQuestion']);
        Route::delete('/questions/{questionId}', [InstructorQuizController::class, 'deleteQuestion']);
        Route::get('/discussions/{id}/mark-answer', [DiscussionController::class, 'markAsAnswer']);
        Route::get('/earnings', [PayoutController::class, 'myEarnings']);
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('/dashboard/revenue-chart', [DashboardController::class, 'revenueChart']);
        Route::get('/dashboard/top-courses', [DashboardController::class, 'topCourses']);
        Route::get('/dashboard/recent-activity', [DashboardController::class, 'recentActivity']);
        Route::get('/dashboard/category-stats', [DashboardController::class, 'categoryStats']);

        Route::apiResource('categories', AdminCategoryController::class);
        Route::post('/categories/reorder', [AdminCategoryController::class, 'reorder']);

        Route::get('/courses', [AdminCourseController::class, 'index']);
        Route::get('/courses/{id}', [AdminCourseController::class, 'show']);
        Route::patch('/courses/{id}/status', [AdminCourseController::class, 'updateStatus']);
        Route::patch('/courses/{id}/featured', [AdminCourseController::class, 'featured']);
        Route::delete('/courses/{id}', [AdminCourseController::class, 'destroy']);

        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::patch('/users/{id}/status', [UserController::class, 'updateStatus']);
        Route::patch('/users/{id}/role', [UserController::class, 'updateRole']);

        Route::get('/reviews', [AdminReviewController::class, 'index']);
        Route::patch('/reviews/{id}/approve', [AdminReviewController::class, 'approve']);
        Route::patch('/reviews/{id}/reject', [AdminReviewController::class, 'reject']);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/orders/{id}', [AdminOrderController::class, 'show']);
        Route::patch('/orders/{id}/refund', [AdminOrderController::class, 'refund']);

        Route::apiResource('coupons', CouponController::class);

        Route::get('/enrollments', [AdminEnrollmentController::class, 'index']);

        Route::get('/payouts', [PayoutController::class, 'index']);
        Route::post('/payouts', [PayoutController::class, 'store']);
        Route::patch('/payouts/{id}/pay', [PayoutController::class, 'markPaid']);

        Route::apiResource('announcements', AnnouncementController::class);

        Route::get('/settings', [SettingController::class, 'index']);
        Route::put('/settings', [SettingController::class, 'update']);

        Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    });
});
```

---

# ═══════════════════════════════════════════════
# STEP 18 — MIDDLEWARE
# ═══════════════════════════════════════════════

### app/Http/Middleware/CheckUserStatus.php
- auth user এর status 'active' কিনা check করো
- banned হলে → 403 "Your account has been banned"
- inactive হলে → 403 "Your account is inactive"
- Kernel তে register করো: 'active.user'
- auth:sanctum middleware এর সাথে use করো

---

# ═══════════════════════════════════════════════
# STEP 19 — MAIL TEMPLATES
# ═══════════════════════════════════════════════

বানাও resources/views/emails/ এ (Blade + Markdown):

### WelcomeMail → নতুন user register করলে
### EnrollmentConfirmationMail → course enroll হলে
### PaymentReceiptMail → payment successful হলে
### CourseCompletionMail → course complete হলে (certificate attached)
### PasswordResetMail → forgot password

প্রতিটি Mail class বানাও app/Mail/ এ।
Queue করো: implements ShouldQueue

---

# ═══════════════════════════════════════════════
# STEP 20 — CONFIG & ENV
# ═══════════════════════════════════════════════

## .env এ add করো:

```
# bKash
BKASH_APP_KEY=
BKASH_APP_SECRET=
BKASH_USERNAME=
BKASH_PASSWORD=
BKASH_SANDBOX=true
BKASH_SANDBOX_URL=https://tokenized.sandbox.bka.sh/v1.2.0-beta
BKASH_LIVE_URL=https://tokenized.pay.bka.sh/v1.2.0-beta

# SSLCommerz
SSLCOMMERZ_STORE_ID=
SSLCOMMERZ_STORE_PASSWORD=
SSLCOMMERZ_SANDBOX=true

# Stripe
STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=

# Bunny.net CDN (video hosting)
BUNNY_STORAGE_API_KEY=
BUNNY_STORAGE_ZONE=
BUNNY_CDN_URL=

# Queue
QUEUE_CONNECTION=database

# Commission
INSTRUCTOR_COMMISSION_PERCENT=70
```

## config/lms.php বানাও:

```php
return [
    'instructor_commission' => env('INSTRUCTOR_COMMISSION_PERCENT', 70),
    'currency'              => env('DEFAULT_CURRENCY', 'BDT'),
    'certificate_path'      => 'certificates',
    'video_path'            => 'videos',
    'max_video_size_mb'     => 500,
];
```

---

# ═══════════════════════════════════════════════
# IMPORTANT NOTES FOR AI IDE
# ═══════════════════════════════════════════════

1. সব Controller এ proper try-catch এবং error response দাও
2. সব response এ consistent format রাখো:
   { success: true/false, message: "", data: {} }
3. সব Controller এ ActivityLog::record() call করো important actions এ
4. N+1 query problem avoid করতে eager loading use করো (with(), load())
5. Cache use করো dashboard stats এ: Cache::remember('stats', 300, fn() => ...)
6. Rate limiting add করো auth routes এ: throttle:5,1 (5 per minute)
7. CORS ঠিক করো config/cors.php তে Vue frontend এর জন্য
8. File upload এ validation: মimes, max size check করো
9. Sanctum token এ abilities set করো role অনুযায়ী

---

# ═══════════════════════════════════════════════
# FOLDER STRUCTURE (Final)
# ═══════════════════════════════════════════════

app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── Auth/AuthController.php
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── CourseController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── UserController.php
│   │   │   ├── ReviewController.php
│   │   │   ├── OrderController.php
│   │   │   ├── EnrollmentController.php
│   │   │   ├── CouponController.php
│   │   │   ├── PayoutController.php
│   │   │   ├── AnnouncementController.php
│   │   │   ├── SettingController.php
│   │   │   └── ActivityLogController.php
│   │   ├── Instructor/
│   │   │   ├── CourseController.php
│   │   │   ├── CurriculumController.php
│   │   │   └── QuizController.php
│   │   ├── Student/
│   │   │   ├── EnrollmentController.php
│   │   │   └── QuizController.php
│   │   ├── Payment/
│   │   │   ├── CartController.php
│   │   │   └── CheckoutController.php
│   │   └── Public/
│   │       └── CourseController.php
│   ├── Requests/
│   ├── Resources/
│   ├── Middleware/
│   └── Policies/
├── Models/ (already done ✅)
├── Services/
│   ├── CertificateService.php
│   ├── CourseStatsService.php
│   └── Payment/
│       ├── BkashService.php
│       ├── SslcommerzService.php
│       └── StripeService.php
├── Jobs/
├── Events/
├── Listeners/
├── Observers/
├── Mail/
└── Notifications/
