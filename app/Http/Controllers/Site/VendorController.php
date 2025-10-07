<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PendingVendor;
use Illuminate\Http\Request;
use Notification;
use App\Http\Traits\UploadImageTrait;
use Validator;
use App\Http\Requests\Dashboard\Category\ProductRequest; 
use App\Models\Product;
use App\Http\Traits\StoresProduct;
use App\Models\VendorPackageSubscription;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use DB;
class VendorController extends Controller {

    use UploadImageTrait;
    use StoresProduct;
    public function storeVendor(Request $request)
    {
        $currentPackage = false;
        // if (auth('web')->check()) {
        //     $currentPackage = auth('web')->user()->currentPackage;
        //     $pendingPackage = auth('web')->user()->pendingPackage;
        // }

        // if ($currentPackage) {
        //     return redirect()->back()->with('error', 'أنت الآن على باقة.');
        // }

        $rules = [
            'location_id' => 'required|integer',
            'sport_type' => 'required|string|in:paddle,both,football',
            'club_name' => 'required|string|min:2|max:255',
            'full_name' => 'required|string|min:2|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('pending_vendors', 'email'),
                
            ],
            'mobile' => [
                'required',
                'numeric',
                'regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',
                Rule::unique('pending_vendors', 'mobile'),
                
            ],
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $cleanData = $validator->validated();
        $vendor = PendingVendor::create($cleanData + ['status' => 'pending']);

        if (auth('web')->check()) {
            $vendor->added_by = auth('web')->user()->id;
            $vendor->save();
            auth('web')->user()->update(['pending_vendor_id' => $vendor->id ]);
        }

        if ($vendor) {
            $admins = User::where('account_type', 'admins')
                ->get()
                ->filter(function ($admin) {
                    return $admin->hasPermissionTo('pending_vendors-list');
                });

            Notification::send($admins, new \App\Notifications\NotifyNewVendorNotification($vendor));
        }
        return response()->json([
            'data' => 1,
        ]);
    }




    public function updateClub(Request $request, PendingVendor $club)
    {
        $request->validate([
            'club_name'       => 'required|string|max:255',
            'location_id'    => 'required|exists:locations,id',
            'sport_type' => 'required|string',
            // 'mobile' => [
            //     'required',
            //     'numeric',
            //     'regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',
            //     Rule::unique('pending_vendors', 'mobile'),
                
            // ],
            // 'another_mobile' => [
            //     'required',
            //     'numeric',
            //     'regex:/^(0?9[0-9]{7}|0?7[0-9]{7})$/',
            //     Rule::unique('pending_vendors', 'another_mobile'),
                
            // ],
        ]);
    
        $club->update([
            'club_name'         => $request->club_name,
            'location_id'       => $request->location_id,
            'sport_type'        => $request->sport_type,
            // 'mobile'            => $request->mobile,
            // 'another_mobile'    => $request->another_mobile,
        ]);
        if ($club->sport_type == 'football') {
            $club->update(['paddle_halls_count' => null]);
            $club->halls()->where('sport_type', 'paddle')->delete();
        }
        if ($club->sport_type == 'paddle') {
            $club->update(['football_halls_count' => null]);
            $club->halls()->where('sport_type', 'football')->delete();
        }
        if ($club->sport_type == 'football' || $club->sport_type == 'both') {
            $footballCount = $club->football_halls_count;
            $currentFootball = $club->halls()->where('sport_type', 'football')->count();
            if ($currentFootball > $footballCount) {
                $club->halls()
                    ->where('sport_type', 'football')
                    ->orderByDesc('id')
                    ->take($currentFootball - $footballCount)
                    ->delete();
            }
        }
        if ($club->sport_type == 'paddle' || $club->sport_type == 'both') {
            $paddleCount = $club->paddle_halls_count;
            $currentPaddle = $club->halls()->where('sport_type', 'paddle')->count();
            if ($currentPaddle > $paddleCount) {
                $club->halls()
                    ->where('sport_type', 'paddle')
                    ->orderByDesc('id')
                    ->take($currentPaddle - $paddleCount)
                    ->delete();
            }
        }
        
         $admins = User::where('account_type', 'admins')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\ClubUpdatedNotification($club));
        }
        return redirect()->back()->with('success', 'تم تحديث معلومات الملعب بنجاح ✅ ');
    }
}