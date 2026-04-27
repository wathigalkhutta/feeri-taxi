<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\RideController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\SupportController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\ReportController;

Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'message' => 'API is running']);
});

// Authentication Routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth Routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    // Users Routes
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::put('/{user}', [UserController::class, 'update']);
        Route::delete('/{user}', [UserController::class, 'destroy']);
        Route::get('/{user}/rides', [UserController::class, 'getRides']);
        Route::get('/{user}/payments', [UserController::class, 'getPayments']);
        Route::post('/{user}/block', [UserController::class, 'blockUser']);
        Route::post('/{user}/unblock', [UserController::class, 'unblockUser']);
    });

    // Drivers Routes
    Route::prefix('drivers')->group(function () {
        Route::get('/', [DriverController::class, 'index']);
        Route::post('/', [DriverController::class, 'store']);
        Route::get('/{driver}', [DriverController::class, 'show']);
        Route::put('/{driver}', [DriverController::class, 'update']);
        Route::delete('/{driver}', [DriverController::class, 'destroy']);
        Route::get('/{driver}/rides', [DriverController::class, 'getRides']);
        Route::get('/{driver}/earnings', [DriverController::class, 'getEarnings']);
        Route::get('/{driver}/ratings', [DriverController::class, 'getRatings']);
        Route::post('/{driver}/approve', [DriverController::class, 'approveDriver']);
        Route::post('/{driver}/reject', [DriverController::class, 'rejectDriver']);
        Route::post('/{driver}/suspend', [DriverController::class, 'suspendDriver']);
        Route::post('/{driver}/activate', [DriverController::class, 'activateDriver']);
    });

    // Rides Routes
    Route::prefix('rides')->group(function () {
        Route::get('/', [RideController::class, 'index']);
        Route::get('/{ride}', [RideController::class, 'show']);
        Route::post('/{ride}/cancel', [RideController::class, 'cancelRide']);
        Route::post('/{ride}/complete', [RideController::class, 'completeRide']);
        Route::get('/{ride}/tracking', [RideController::class, 'trackRide']);
        Route::get('/statistics/daily', [RideController::class, 'getDailyStats']);
        Route::get('/statistics/weekly', [RideController::class, 'getWeeklyStats']);
        Route::get('/statistics/monthly', [RideController::class, 'getMonthlyStats']);
    });

    // Payments Routes
    Route::prefix('payments')->group(function () {
        Route::get('/', [PaymentController::class, 'index']);
        Route::get('/{payment}', [PaymentController::class, 'show']);
        Route::post('/{payment}/refund', [PaymentController::class, 'refundPayment']);
        Route::post('/{payment}/approve', [PaymentController::class, 'approvePayment']);
        Route::post('/{payment}/reject', [PaymentController::class, 'rejectPayment']);
        Route::get('/statistics/daily', [PaymentController::class, 'getDailyStats']);
        Route::get('/statistics/weekly', [PaymentController::class, 'getWeeklyStats']);
        Route::get('/statistics/monthly', [PaymentController::class, 'getMonthlyStats']);
    });

    // Support Routes
    Route::prefix('support')->group(function () {
        Route::get('/tickets', [SupportController::class, 'getTickets']);
        Route::post('/tickets', [SupportController::class, 'createTicket']);
        Route::get('/tickets/{ticket}', [SupportController::class, 'getTicket']);
        Route::put('/tickets/{ticket}', [SupportController::class, 'updateTicket']);
        Route::post('/tickets/{ticket}/close', [SupportController::class, 'closeTicket']);
        Route::post('/tickets/{ticket}/messages', [SupportController::class, 'addMessage']);
        Route::get('/tickets/{ticket}/messages', [SupportController::class, 'getMessages']);
    });

    // Complaints Routes
    Route::prefix('complaints')->group(function () {
        Route::get('/', [ComplaintController::class, 'index']);
        Route::post('/', [ComplaintController::class, 'store']);
        Route::get('/{complaint}', [ComplaintController::class, 'show']);
        Route::put('/{complaint}', [ComplaintController::class, 'update']);
        Route::post('/{complaint}/resolve', [ComplaintController::class, 'resolveComplaint']);
        Route::post('/{complaint}/reject', [ComplaintController::class, 'rejectComplaint']);
    });

    // Settings Routes
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'getSettings']);
        Route::put('/', [SettingsController::class, 'updateSettings']);
        Route::post('/logo', [SettingsController::class, 'uploadLogo']);
        Route::post('/banner', [SettingsController::class, 'uploadBanner']);
        Route::get('/currencies', [SettingsController::class, 'getCurrencies']);
        Route::get('/countries', [SettingsController::class, 'getCountries']);
        Route::get('/car-types', [SettingsController::class, 'getCarTypes']);
        Route::post('/car-types', [SettingsController::class, 'createCarType']);
        Route::put('/car-types/{carType}', [SettingsController::class, 'updateCarType']);
        Route::delete('/car-types/{carType}', [SettingsController::class, 'deleteCarType']);
    });

    // Reports Routes
    Route::prefix('reports')->group(function () {
        Route::get('/revenue', [ReportController::class, 'getRevenueReport']);
        Route::get('/rides', [ReportController::class, 'getRidesReport']);
        Route::get('/users', [ReportController::class, 'getUsersReport']);
        Route::get('/drivers', [ReportController::class, 'getDriversReport']);
        Route::get('/complaints', [ReportController::class, 'getComplaintsReport']);
        Route::post('/export', [ReportController::class, 'exportReport']);
    });

    // Dashboard Routes
    Route::get('/dashboard/stats', function (Request $request) {
        return response()->json([
            'total_users' => 1250,
            'total_drivers' => 380,
            'total_rides' => 5420,
            'total_revenue' => 125400,
            'today_rides' => 142,
            'today_revenue' => 3450,
            'active_rides' => 28,
            'pending_complaints' => 5,
        ]);
    });

    Route::get('/dashboard/recent-activity', function (Request $request) {
        return response()->json([
            [
                'id' => 1,
                'type' => 'ride_completed',
                'description' => 'Ride completed successfully',
                'timestamp' => now(),
            ],
            [
                'id' => 2,
                'type' => 'payment_received',
                'description' => 'Payment received from customer',
                'timestamp' => now()->subHours(2),
            ],
            [
                'id' => 3,
                'type' => 'complaint_filed',
                'description' => 'New complaint filed',
                'timestamp' => now()->subHours(4),
            ],
        ]);
    });
});

// Webhook Routes (no auth required)
Route::post('/webhooks/stripe', function (Request $request) {
    // Handle Stripe webhooks
    return response()->json(['success' => true]);
});

Route::post('/webhooks/payment-gateway', function (Request $request) {
    // Handle payment gateway webhooks
    return response()->json(['success' => true]);
});

// Fallback Route
Route::fallback(function () {
    return response()->json(['error' => 'Endpoint not found'], 404);
});
