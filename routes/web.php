<?php

use App\Http\Controllers\AdminContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\MpesaPaymentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ContactController;
use App\Models\Schedule;
use App\Http\Controllers\AdminDiscountController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $pickupDestinations = Schedule::with('route')
        ->get()
        ->groupBy(function ($schedule) {
            return $schedule->route->start_location . '|' . $schedule->route->end_location;
        });

    $pickupLocations = [];
    $destinations = [];
    $schedule_time = [];

    foreach ($pickupDestinations as $key => $schedules) {
        [$start, $end] = explode('|', $key);
        $pickupLocations[] = $start;
        $destinations[] = $end;

        foreach ($schedules as $schedule) {
            $schedule_time[] = $schedule->scheduled_time;
        }
    }

    // Remove duplicates
    $pickupLocations = array_unique($pickupLocations);
    $destinations = array_unique($destinations);
    $schedule_time = array_unique($schedule_time);

    return view('home', compact('pickupLocations', 'destinations', 'schedule_time'));
})->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
});

// user.update-password 
Route::middleware('auth')->group(function () {
    Route::put('/user/update-password',[RegisterController::class,'updatepassword'])->name('user.update-password');
    // user.destroy
    Route::delete('/user/destroy',[RegisterController::class,'destroy'])->name('user.destroy');
// update
Route::put('/user/update',[RegisterController::class,'update'])->name('profile.update');
    

});
// AdminController resource


// AdminDiscountController resource
Route::resource('discounts', AdminDiscountController::class)->middleware('admin');
Route::get('/admincontact/search', [AdminContactController::class, 'search'])->name('admincontact.search')->middleware('admin');
Route::get('/admincontact', [AdminContactController::class, 'index'])->name('admincontact.index')->middleware('admin');
Route::delete('/admincontact/{contact}', [AdminContactController::class, 'destroy'])->name('admincontact.destroy')->middleware('admin');

// admincontact.search

Route::get('/tasks', [TaskController::class, 'showTaskView'])->name('tasks.view');
Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('payment-method.store');
Route::post('/apply-promo', [PaymentMethodController::class, 'applyPromo'])->name('payment.apply-promo');

Route::resource('home', HomeController::class);
Route::resource('contact',ContactController::class);
Route::resource('create', BookingController::class);
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::resource('available-bookings', BookingController::class);
Route::resource('AdminPanel', AdminPanelController::class)->middleware('admin');
Route::resource('bus', BusController::class)->middleware('admin');
Route::resource('route', RouteController::class)->middleware('admin');
Route::resource('schedules', ScheduleController::class)->middleware('admin');
Route::match(['get', 'post'], '/bookings/select-seats', [BookingController::class, 'selectSeats'])->name('bookings.selectSeats');
// Route::match(['get', 'post'],'/bookings/seat-selection/{busId}/{scheduledTime}/{pickupLocation}/{destination}', [BookingController::class, 'seatSelection'])->name('bookings.seatSelection');
// GET route: Display the seat selection form
// Route::get('/bookings/seat-selection/{busId}/{scheduledTime}/{pickupLocation}/{destination}', [BookingController::class, 'seatSelectionForm'])->name('bookings.seatSelectionForm');

// POST route: Handle the seat selection form submission
// Route::get('/bookings/seat-selection', [BookingController::class, 'seatSelectionForm'])->name('bookings.seatSelectionForm');
Route::get('/bookings/seat-selection/{busId}/{scheduledTime}/{pickupLocation}/{destination}', [BookingController::class, 'seatSelection'])->name('bookings.seatSelection');


Route::match(['get', 'post'],'/bookings/enter-details', [BookingController::class, 'enterDetails'])->name('bookings.enterDetails');
Route::match(['get', 'post'], '/bookings/submit-details', [BookingController::class, 'submitDetails'])->name('bookings.submitDetails');
Route::match(['get', 'post'], '/bookings/payment/{booking_id}', [BookingController::class, 'payment'])->name('bookings.payment');
Route::get('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/paypal/checkout', [PaymentController::class, 'processPayment'])->name('paypal.checkout');

Route::post('/mpesa/initiate-payment', [MpesaPaymentController::class, 'initiatePayment'])->name('mpesa.initiatePayment');
Route::post('/mpesa/callback', [MpesaPaymentController::class, 'handleCallback'])->name('mpesa.callback')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);


Route::match(['get', 'post'],'/bookings/store-payment/{booking_id}', [BookingController::class, 'storePayment'])->name('bookings.storePayment');
Route::get('/bookings/confirmation/{booking_id}', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
Route::get('/ticket/{booking_id}', [TicketController::class, 'download'])->name('ticket.download');
Route::get('/booking/history', [BookingController::class, 'bookingHistory'])->name('booking.history');
Route::post('/booking/{booking_id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
Route::post('/bookings/{booking_id}/rebook', [BookingController::class, 'rebook'])->name('bookings.rebook');
Route::get('/admin/login', [AdminController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'adminLogin']);

Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('payment-methods.create');
Route::post('/payment-methods/store', [PaymentMethodController::class, 'store'])->name('payment-methods.store');
Route::get('/payment-methods/edit/{id}', [PaymentMethodController::class, 'edit'])->name('payment-methods.edit');
Route::put('/payment-methods/update/{id}', [PaymentMethodController::class, 'update'])->name('payment-methods.update');
// payment-methods.destroy
Route::delete('/payment-methods/destroy/{id}', [PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');
Route::get('/admin/dashboard', [AdminPanelController::class, 'show'])->name('admin.dashboard');


Route::get('/admin/feedback', [AdminController::class, 'feedback'])->name('admin.feedback');
// delete feedback
Route::delete('/admin/feedback/{feedback}', [AdminController::class, 'deleteFeedback'])->name('admin.feedback.delete');
// admin.lostItemReports.delete
Route::delete('/admin/lost-item-reports/{report}', [AdminController::class, 'deleteLostItemReport'])->name('admin.lostItemReports.delete');

Route::get('/approve_bookings', [AdminPanelController::class, 'approveBookings'])->name('approve_bookings');
Route::post('/submit-feedback', [FeedbackController::class, 'submitFeedback'])->name('submitFeedback');
Route::post('/submit-lost-item-report', [FeedbackController::class, 'reportLostItem'])->name('submitLostItemReport');



