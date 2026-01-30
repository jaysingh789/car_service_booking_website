<?php

use App\Http\Controllers\Admin\BookingDayController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\Admin\BookingController as AdminBookingController;

Route::get('/clear-config-cache', function () {
    // Clear application cache
    Artisan::call('cache:clear');
    // Clear configuration cache
    Artisan::call('config:clear');
    // Clear route cache
    Artisan::call('route:clear');
    // Clear view cache
    Artisan::call('view:clear');
    return response()->json([
        'message' => 'Configuration and cache cleared successfully!',
    ]);
})->name('clear.config.cache');

Route::get('/run-storage-link', function () {
    try {
        Artisan::call('storage:link');
        return response()->json([
            'message' => 'The storage link has been created successfully.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'An error occurred: ' . $e->getMessage(),
        ], 500);
    }
})->name('run.storage.link');


// Frontend

Route::get('/', [BookingController::class, 'Booking'])->name('home');
Route::get('/booking', [BookingController::class, 'booking'])->name('booking');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/get-slots', [BookingController::class, 'getSlots'])->name('booking.getSlots');
Route::get('/booking/calendar', [BookingController::class, 'ajaxCalendar'])->name('booking.calendar.ajax');
Route::get('booking/thankyou/{booking_id}', [BookingController::class, 'thankyou'])->name('booking.thankyou');

//import booking csv
Route::get('/booking/import', [BookingController::class, 'import'])->name('booking.import');

Route::get('/booking/reschedule/thankyou/{booking_id}', [BookingController::class, 'thankyouReschedule'])->name('booking.thankyou.reschedule');

Route::post('booking/predict-slots', [BookingController::class, 'predictSlots'])->name('predictSlots');

Route::get('booking/history/', [BookingController::class, 'bookingHistory'])->name('booking.history');

// cancel and reschedule
Route::get('/cancel/{booking}', [BookingController::class, 'cancelBooking'])->name('booking.cancel');
Route::post('/cancel/{booking}', [BookingController::class, 'cancelBookingStore'])->name('booking.cancel.store');

Route::get('/reschedule/{booking}', [BookingController::class, 'rescheduleBooking'])->name('booking.reschedule');
Route::post('/reschedule/{booking}', [BookingController::class, 'rescheduleStore'])->name('booking.reschedule.store');


Route::get('/get-car-makers', [BookingController::class, 'getCarMakers']);
Route::get('/get-car-models/{maker_id}', [BookingController::class, 'getCarModels']);



Route::get('login', [AdminController::class, 'showLoginForm'])->name('login');

// require __DIR__ . '/auth.php';


Route::prefix('admin')->group(function () {

    Route::get('login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminController::class, 'login']);
    Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::get('register', [AdminController::class, 'showRegistrationForm'])->name('admin.register');
    Route::post('register', [AdminController::class, 'register']);

    Route::get('password/request', [AdminController::class, 'passwordRequest'])->name('admin.password.request');
    Route::post('password/reset/link', [AdminController::class, 'passwordResetLink'])->name('admin.password.reset.link');

    Route::get('password/reset/{email}', [AdminController::class, 'passwordReset'])->name('admin.password.reset')->middleware('signed');
    Route::post('password/update', [AdminController::class, 'passwordUpdate'])->name('admin.password.update');


    Route::middleware('auth:admin')->group(function () {


        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::resource('booking_days', BookingDayController::class)->names('admin.booking_days');

        Route::get('calendar', [BookingDayController::class, 'calendar'])->name('admin.calendar');

        Route::get('calendar/day/{date}', [BookingDayController::class, 'daySlots']);

        Route::post('calendar/addslot', [BookingDayController::class, 'addSlot'])
            ->name('admin.calendar.addslot');
        Route::post('calendar/deleteslot', [BookingDayController::class, 'deleteSlot'])
            ->name('admin.calendar.deleteslot');
        Route::post('calendar/status', [BookingDayController::class, 'updateStatus'])
            ->name('admin.calendar.status');


        Route::post('admin/calendar/slot/move', [BookingDayController::class, 'moveSlot'])->name('admin.calendar.slot.move');
        Route::get('admin/calendar/slot/details', [BookingDayController::class, 'slotDetails'])->name('admin.calendar.slot.details');
        Route::post('admin/calendar/addslot', [BookingDayController::class, 'addSlot'])->name('admin.calendar.addslot');
        Route::post('admin/calendar/editslot', [BookingDayController::class, 'editSlot'])->name('admin.calendar.editslot');
        Route::post('admin/calendar/updatenote', [BookingDayController::class, 'updateNote'])->name('admin.calendar.updatenote');
        Route::post('admin/calendar/deleteslot', [BookingDayController::class, 'deleteslot'])->name('admin.calendar.deleteslot');

         Route::get('admin/calendar/dayoff/{date}', [BookingDayController::class, 'dayOff'])->name('admin.calendar.dayoff');
          Route::get('admin/calendar/dayopen/{date}', [BookingDayController::class, 'dayOpen'])->name('admin.calendar.dayopen');


Route::get('/admin/calendar/check-slot-time', [BookingDayController::class, 'checkSlotTime'])
    ->name('admin.calendar.checkSlotTime');

Route::post('/admin/calendar/complete-only', [BookingDayController::class, 'completeOnly'])
    ->name('admin.calendar.completeOnly');

Route::post('/admin/calendar/complete-with-remaining', [BookingDayController::class, 'completeWithRemaining'])
    ->name('admin.calendar.completeWithRemaining');


        Route::get('bookings', [AdminBookingController::class, 'index'])->name('admin.bookings');
        Route::get('bookings/calendar', [AdminBookingController::class, 'calendar'])->name('admin.bookings.calendar');
        Route::post('bookings/status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.updateStatus');
        Route::delete('booking/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.bookings.destroy');

        //services 



        Route::get('services/menu', [AdminController::class, 'servicesMenu'])->name('admin.serviceMenu');
        Route::post('services/menu', [AdminController::class, 'serviceMenuStore'])->name('admin.serviceMenu.store');
        Route::get('services/menu/create', [AdminController::class, 'serviceMenuCreate'])->name('admin.serviceMenu.create');
        Route::delete('services/menu/{service}', [AdminController::class, 'serviceMenuDelete'])->name('admin.serviceMenu.delete');

        Route::get('services/submenu', [AdminController::class, 'servicesSubMenu'])->name('admin.serviceSubMenu');
        Route::post('services/submenu', [AdminController::class, 'serviceSubMenuStore'])->name('admin.serviceSubMenu.store');
        Route::get('services/submenu/create', [AdminController::class, 'serviceSubMenuCreate'])->name('admin.serviceSubMenu.create');
        Route::delete('services/submenu/{service}', [AdminController::class, 'serviceSubMenuDelete'])->name('admin.serviceSubMenu.delete');

       Route::get('/get-submenus/{menu_id}', [AdminController::class, 'getSubMenus'])->name('get.submenus');


        Route::get('services', [AdminController::class, 'services'])->name('admin.service');
        Route::post('services', [AdminController::class, 'serviceStore'])->name('admin.service.store');
        Route::get('services/create', [AdminController::class, 'serviceCreate'])->name('admin.service.create');
        Route::delete('services/{service}', [AdminController::class, 'serviceDelete'])->name('admin.service.delete');

        Route::get('admins', [AdminController::class, 'admins'])->name('admin.admins');
        Route::delete('/admins/delete/{id}', [AdminController::class, 'deleteAdmins'])->name('admin.admins.delete');
        Route::get('/admins/change/{id}/{status}', [AdminController::class, 'changeAdminsStatus'])->name('admin.admins.change.status');
        Route::post('admins/save', [AdminController::class, 'adminsStore'])->name('admin.admins.store');

        Route::get('carmaker', [AdminController::class, 'carmaker'])->name('admin.carmaker');
        Route::delete('/carmaker/delete/{id}', [AdminController::class, 'carmakerDelete'])->name('admin.carmaker.delete');
        Route::get('/carmaker/change/{id}/{status}', [AdminController::class, 'changeCarmakerStatus'])->name('admin.carmaker.change.status');
        Route::post('carmaker/save', [AdminController::class, 'carmakerStore'])->name('admin.carmaker.store');

        Route::get('carmodel', [AdminController::class, 'carmodel'])->name('admin.carmodel');
        Route::delete('/carmodel/delete/{id}', [AdminController::class, 'carmodelDelete'])->name('admin.carmodel.delete');
        Route::get('/carmodel/change/{id}/{status}', [AdminController::class, 'changeCarmodelStatus'])->name('admin.carmodel.change.status');
        Route::post('carmodel/save', [AdminController::class, 'carmodelStore'])->name('admin.carmodel.store');

        Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile.edit');
        Route::patch('/profile', [AdminController::class, 'update'])->name('admin.profile.update');
        Route::post('/profile/password', [AdminController::class, 'updatePassword'])->name('admin.profile.password');

        Route::get('settings', [AdminController::class, 'setting'])->name('admin.setting');
        Route::post('settings', [AdminController::class, 'settingUpdate'])->name('admin.setting.update');


    });
});
