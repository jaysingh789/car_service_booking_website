<?php

namespace App\Http\Controllers;

use App\Mail\AdminPasswordReset;
use App\Models\Booking;
use App\Models\CarMaker;
use App\Models\CarModel;
use App\Models\GeneralSetting;
use App\Models\Service;

use App\Models\ServiceMenu;
use App\Models\ServiceSubmenu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;


use DB, URL, Crypt, Mail;
use Str;


class AdminController extends Controller
{

    public $perPage = 10;
    public function __construct()
    {
        $request = request();
        if (!$request->has('perPage') && Cookie::has('perPage')) {
            $request->merge([
                'perPage' => Cookie::get('perPage')
            ]);
        }

        $this->perPage = ($request->get('perPage', 10));

        Cookie::queue(Cookie::make('perPage', $this->perPage, 525_600, '/', null, false, false));
    }

    public function index()
    {

        // Dashboard counts
        $upcomingCount = Booking::whereDate('booking_day', '>=', now()->toDateString())
            ->where('status', 'confirmed')
            ->count();

        $pendingCount = Booking::where('status', 'pending')->count();
        $completedCount = Booking::where('status', 'completed')->count();
        $rejectedCount = Booking::where('status', 'cancelled')->count();

        // Upcoming bookings list
        $upcomingBookings = Booking::select(
            'bookings.*',
            'services.name as service_name'
        )
            ->leftJoin('services', 'services.id', '=', 'bookings.service_id')
            ->whereDate('booking_day', '>=', now()->toDateString())
            ->orderBy('booking_day', 'asc')
            ->orderBy('booking_time', 'asc')
            ->take(10)
            ->get();

        return view('admin.index', compact(
            'upcomingCount',
            'pendingCount',
            'completedCount',
            'rejectedCount',
            'upcomingBookings'
        ));

    }




        public function servicesMenu(Request $request)
    {


        $serviceMenus  = ServiceMenu::query();

        $serviceMenus = $serviceMenus->orderBy('short_order', 'DESC');
        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $serviceMenus = $serviceMenus->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $serviceMenus = $serviceMenus->paginate($perPage);
        }

        return view('admin.serviceMenu', compact('serviceMenus'));
    }

    public function serviceMenuCreate(Request $request)
    {

        $id = $request->id;
        $service = ServiceMenu::where('id', $id)->first();
        return view('admin.serviceMenuCreate', compact('service'));

    }

    public function serviceMenuStore(Request $request)
    {
        $id = $request->id;
        $service = $id ? ServiceMenu::findOrFail($id) : new ServiceMenu();

        $service->name = $request->name;
        $service->short_order = $request->short_order;

        // ✅ Upload image to public/images/services
        if ($request->hasFile('image')) {

            // ✅ Delete old image if updating
            if ($id && $service->image && file_exists(public_path('images/services/' . $service->image))) {
                unlink(public_path('images/services/' . $service->image));
            }

            // ✅ New image name
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            // ✅ Move to public path
            $file->move(public_path('images/services'), $filename);

            // Save only filename OR full path (your choice)
            $service->image = $filename;
        }


        $service->save();

        return redirect()->route('admin.serviceMenu')->with('success', $id ? 'Service menu updated successfully' : 'Service menu added successfully');
    }

    public function serviceMenuDelete($service)
    {
        $id = $service;
        $service = ServiceMenu::findOrFail($id);

        // ✅ Delete image from public folder
        if ($service->image && file_exists(public_path('images/services/' . $service->image))) {
            unlink(public_path('images/services/' . $service->image));
        }


        $service->delete();

        return redirect()->back()->with('success', 'service menu request deleted successfully');
    }



    public function servicesSubMenu(Request $request)
    {


        $serviceMenus  = ServiceSubmenu::query();

        $serviceMenus = $serviceMenus->orderBy('short_order', 'DESC');

        if($request->service_menu_id){
            $serviceMenus = $serviceMenus->where('service_menu_id',$request->service_menu_id);
        }

        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $serviceMenus = $serviceMenus->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $serviceMenus = $serviceMenus->paginate($perPage);
        }

        $menus = ServiceMenu::all();

        return view('admin.serviceSubMenu', compact('serviceMenus', 'menus'));
    }

    public function serviceSubMenuCreate(Request $request)
    {
       

        $id = $request->id;
        $menus = ServiceMenu::all();
        $service = ServiceSubmenu::where('id', $id)->first();
        return view('admin.serviceSubMenuCreate', compact('service', 'menus'));

    }

    public function serviceSubMenuStore(Request $request)
    {
        $id = $request->id;
        $service = $id ? ServiceSubmenu::findOrFail($id) : new ServiceSubmenu();

        $service->service_menu_id = $request->service_menu_id;
        $service->name = $request->name;
        $service->short_order = $request->short_order;

        // ✅ Upload image to public/images/services
        if ($request->hasFile('image')) {

            // ✅ Delete old image if updating
            if ($id && $service->image && file_exists(public_path('images/services/' . $service->image))) {
                unlink(public_path('images/services/' . $service->image));
            }

            // ✅ New image name
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            // ✅ Move to public path
            $file->move(public_path('images/services'), $filename);

            // Save only filename OR full path (your choice)
            $service->image = $filename;
        }


        $service->save();

        return redirect()->route('admin.serviceSubMenu')->with('success', $id ? 'Service sub-menu updated successfully' : 'Service sub-menu added successfully');
    }

    public function serviceSubMenuDelete($service)
    {
        $id = $service;
        $service = ServiceSubmenu::findOrFail($id);

        // ✅ Delete image from public folder
        if ($service->image && file_exists(public_path('images/services/' . $service->image))) {
            unlink(public_path('images/services/' . $service->image));
        }


        $service->delete();

        return redirect()->back()->with('success', 'service sub-menu request deleted successfully');
    }


    public function getSubMenus($menu_id)
{
    $submenus = ServiceSubmenu::where('service_menu_id', $menu_id)->get();

    return response()->json($submenus);
}


    public function services(Request $request)
    {


        $services  = Service::query();
        //short order
        $services = $services->orderBy('short_order', 'DESC');
        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $services = $services->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $services = $services->paginate($perPage);
        }

        return view('admin.service', compact('services'));
    }

    public function serviceCreate(Request $request)
    {

        $id = $request->id;
        $service = Service::where('id', $id)->first();
        $serviceMenus = ServiceMenu::all();
        return view('admin.serviceCreate', compact('service', 'serviceMenus'));

    }

    public function serviceStore(Request $request)
    {
        $id = $request->id;
        $service = $id ? Service::findOrFail($id) : new Service();

        $service->name = $request->name;
        $service->service_menu_id = $request->service_menu_id;
        $service->service_submenu_id = $request->service_submenu_id;
        $service->description = $request->description;
        $service->time = $request->time;
        $service->price = json_encode($request->price);
        $service->short_order = $request->short_order;

        // ✅ Upload image to public/images/services
        if ($request->hasFile('image')) {

            // ✅ Delete old image if updating
            if ($id && $service->image && file_exists(public_path('images/services/' . $service->image))) {
                unlink(public_path('images/services/' . $service->image));
            }

            // ✅ New image name
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            // ✅ Move to public path
            $file->move(public_path('images/services'), $filename);

            // Save only filename OR full path (your choice)
            $service->image = $filename;
        }


        $service->save();

        return redirect()->route('admin.service')->with('success', $id ? 'Service updated successfully' : 'Service added successfully');
    }

    public function serviceDelete($service)
    {
        $id = $service;
        $service = Service::findOrFail($id);

        // ✅ Delete image from public folder
        if ($service->image && file_exists(public_path('images/services/' . $service->image))) {
            unlink(public_path('images/services/' . $service->image));
        }


        $service->delete();

        return redirect()->back()->with('success', 'service request deleted successfully');
    }


    public function carmaker(Request $request)
    {

        $makers = CarMaker::query();
        if ($request->search) {
            $makers = $makers->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->status != null) {
            $makers = $makers->where('status', $request->status);
        }



        $makers = $makers->orderBy('name', 'ASC');

        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $makers = $makers->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $makers = $makers->paginate($perPage);
        }
        // we have to put condition here for user 
        return view('admin.carmaker', compact('makers'));
    }


    public function changeCarmakerStatus(Request $request)
    {


        $id = $request->id;
        $status = $request->status;
        $maker = CarMaker::where('id', $id)->first();
        $maker->status = !$status;

        $maker->save();

        return redirect()->back()->with('success', 'Carmaker status changed successfully');
    }


    public function carmakerDelete(Request $request)
    {

        $id = $request->id;
        $maker = CarMaker::where('id', $id)->first();
        if ($maker) {
            // Then delete the category
            $maker->delete();
        }

        return redirect()->back()->with('success', 'Carmaker  deleted successfully');
    }


    public function carmakerStore(Request $request)
    {

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('car_makers', 'name')->ignore($request->makerId), // Exclude the current ID
            ]
        ]);

        $maker = $request->makerId ? CarMaker::where('id', $request->makerId)->first() : new CarMaker();

        $message = $request->makerId ? 'Maker  updated  successfully' : 'Maker  added successfully';
        $maker->name = $request->name;
        $maker->save();

        return redirect()->back()->with('success', $message);

    }



    public function carmodel(Request $request)
    {

        $makers = CarMaker::get();

        $models = CarModel::query();
        if ($request->search) {
            $models = $models->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->maker) {
            $models = $models->whereHas('maker', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->maker . '%');
            });
        }


        if ($request->status != null) {
            $models = $models->where('status', $request->status);
        }

        $models = $models->orderBy('name', 'ASC'); // we have to put condition here for user 

        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $models = $models->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $models = $models->paginate($perPage);
        }



        return view('admin.carmodel', compact('models', 'makers'));
    }


    public function changeCarmodelStatus(Request $request)
    {


        $id = $request->id;
        $status = $request->status;
        $model = CarModel::where('id', $id)->first();
        $model->status = !$status;

        $model->save();

        return redirect()->back()->with('success', 'Car model status changed successfully');
    }


    public function carmodelDelete(Request $request)
    {

        $id = $request->id;
        $model = CarModel::where('id', $id)->first();
        if ($model) {
            $model->delete();
        }

        return redirect()->back()->with('success', 'Car model  deleted successfully');
    }


    public function carmodelStore(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'makerId' => 'required|integer|exists:car_makers,id', // Validate categoryId
        ]);


        $model = $request->modelId ? CarModel::where('id', $request->modelId)->first() : new CarModel();
        $message = $request->modelId ? 'Model  updated  successfully' : 'Model  added successfully';

        $model->name = $request->name;
        $model->size = $request->size;
        $model->car_maker_id = $request->makerId;
        $model->save();

        return redirect()->back()->with('success', $message);

    }

    public function admins(Request $request)
    {

        $admins = Admin::query();
        if ($request->search) {
            $admins = $admins->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->status != null) {
            $admins = $admins->where('status', $request->status);
        }


        $admins = $admins->orderBy('id', 'ASC');

        $perPage = $request->get('perPage', 10); // Default to 10 if not set
        if ($perPage === 'all') {
            $admins = $admins->get(); // Get all records
        } else {
            $perPage = (int) $perPage;
            $admins = $admins->paginate($perPage);
        }
        // we have to put condition here for user
        return view('admin.admins', compact('admins'));
    }

    public function changeAdminsStatus(Request $request)
    {


        $id = $request->id;
        $status = $request->status;
        $admin = Admin::where('id', $id)->first();
        $admin->status = !$status;

        $admin->save();

        return redirect()->back()->with('success', 'Admin status changed successfully');
    }


    public function deleteAdmins(Request $request)
    {
        $id = $request->id;
        $admin = Admin::find($id);

        if ($admin) {
            $isCurrentAdmin = Auth::guard('admin')->id() === $admin->id;

            $admin->delete();

            // If the logged-in admin deleted themselves → logout
            if ($isCurrentAdmin) {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('admin.login')->with('success', 'Your account has been deleted.');
            }
        }

        return redirect()->back()->with('success', 'Admin deleted successfully');
    }


    public function adminsStore(Request $request)
    {



        $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255'
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('admins', 'email')->ignore($request->adminId),
            ],
            'password' => 'nullable|string|min:8', // Optional, allow up to 500 characters
        ]);

        $admin = $request->adminId ? Admin::where('id', $request->adminId)->first() : new Admin();

        $message = $request->adminId ? 'Admin  updated  successfully' : 'Admin  added successfully';
        $admin->name = $request->name;
        $admin->email = $request->email;
        if ($request->password) {
            $admin->password = Hash::make(trim($request->password));
            $admin->password_text = trim($request->password);
        }

        $admin->save();

        return redirect()->back()->with('success', $message);

    }

    public function profile(Request $request)
    {

        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }
    public function update(Request $request)
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'profilePicture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Maximum size of 2MB
        ]);


        $user = auth('admin')->user();
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profilePicture')) {

            $file = $request->file('profilePicture');
            $destinationPath = 'storage/user'; // You can set any folder in public/storage

            $salt = uniqid();
            $uniqueHash = generateUniqueHash($salt);

            //    $fileName = $uniqueHash . '.jpg' . $file->getClientOriginalExtension();
            $fileName = $uniqueHash . '.jpg';


            $file->move(public_path($destinationPath), $fileName);
            $user->profilePicture = $fileName;

            $imagePath = storage_path('app/public/user/' . $fileName);
            $storagePath = storage_path('app/public');

        }
        $user->save();

        return redirect()->back()->with('status', 'profile-updated');
    }


    public function updatePassword(Request $request)
    {


        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                Password::min(8) // Minimum length of 8 characters
                    ->letters() // At least one letter
                    ->mixedCase() // At least one uppercase and one lowercase letter
                    ->numbers() // At least one number
                    ->symbols(),
                'confirmed'
            ],
        ]);

        auth('admin')->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    public function showLoginForm()
    {

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Add status check
        $credentials['status'] = 1;

        if (Auth::guard('admin')->attempt($credentials)) {
            //update last login
            $user = Auth::guard('admin')->user();
            $user->login_at = Carbon::now();
            $user->save();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or account inactive.'
        ]);
    }

    public function showRegistrationForm()
    {
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.login');
    }


    public function setting(Request $request)
    {
        $setting = GeneralSetting::first();
        return view('admin.setting', compact('setting'));
    }



    public function settingUpdate(Request $request)
    {


        $setting = GeneralSetting::first();
        $setting->websiteName = $request->websiteName;
        $setting->websiteUrl = $request->websiteUrl;
        $setting->websiteLogo = $request->websiteLogo;
        $setting->heroText = $request->heroText;

        $setting->companyHeadlineText = $request->companyHeadlineText;
        $setting->privateHeadlineText = $request->privateHeadlineText;

        $setting->useCategoryCounter = $request->useCategoryCounter;
        $setting->useEventType = $request->useEventType;

        $setting->websiteType = $request->websiteType;
        $setting->websiteTheme = $request->websiteTheme;

        $setting->websiteBrand = $request->websiteBrand;
        $setting->websiteTitle = $request->websiteTitle;
        $setting->websiteDescription = $request->websiteDescription;
        $setting->websiteTag = $request->websiteTag;



        $setting->websiteFontawesomeLink = $request->websiteFontawesomeLink;
        $setting->googleApiKey = $request->googleApiKey;
        $setting->googleMapId = $request->googleMapId;
        $setting->mitidVerification = $request->mitidVerification;
        $setting->mitidCriiptoDomain = $request->mitidCriiptoDomain;
        $setting->mitidCriiptoClient = $request->mitidCriiptoClient;
        $setting->mitidLoginCount = $request->mitidLoginCount;
        $setting->mitidLoginDay = $request->mitidLoginDay;
        $setting->stripeSecretKey = $request->stripeSecretKey;
        $setting->stripePublicKey = $request->stripePublicKey;

        $setting->securePayment = $request->securePayment;
        $setting->securePaymentLink = $request->securePaymentLink;

        $setting->save();

        return redirect()->back()->with('success', 'Setting updated!');
    }


    public function passwordRequest(Request $request)
    {
        return view('admin.auth.forgot-password');
    }

    public function passwordResetLink(Request $request)
    {
        // Validate email input
        $request->validate([
            'email' => 'required|email|exists:admins,email',
        ]);

        $token = Str::random(60); // Generate random token


        $encryptedLink = URL::temporarySignedRoute(
            'admin.password.reset', // Route name for accepting the invite
            now()->addMinutes(60), // Expiration time
            ['email' => Crypt::encrypt($request->email)]
        );

        // // Delete old token (if exists)
        // Send email with reset link
        Mail::to($request->email)->send(new AdminPasswordReset($request->email, $encryptedLink));

        return back()->with('status', 'Password reset link sent!');
    }

    public function passwordReset($encryptedId)
    {

        $inviteId = Crypt::decrypt($encryptedId);
        return view('admin.auth.reset-password', compact('inviteId', 'encryptedId'));

    }

    public function passwordUpdate(Request $request)
    {

        $request->validate([
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|confirmed|min:6',
            'token' => 'required'
        ]);

        try {
            $email = Crypt::decrypt($request->token);
            if ($email == $request->email) {
                // Update admin password
                Admin::where('email', $request->email)->update([
                    'password' => Hash::make($request->password),
                ]);

                return redirect('/admin/login')->with('status', 'Password has been reset successfully.');
            } else {
                return redirect()->back()->with('error', 'Password reset link is invalid.');
            }

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Password reset link is invalid.');
        }


    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

}