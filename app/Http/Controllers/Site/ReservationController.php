<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use \App\Models\Reservation;
use Notification;
use Illuminate\Support\Facades\Validator;
use App\Models\GeneralSettings;
use App\Services\WhatsAppService;
use \App\Models\Hall;
use App\Rules\SlotAvailable;
use App\Http\Traits\EmailTrait;
use App\Services\LoyaltyService;
use \App\Models\LoyaltyReward;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class ReservationController extends Controller {
    use EmailTrait;
    protected $loyaltyService;
    
   public function exportPdf(Request $request)
    {
        $user = auth('web')->user();
        $month = $request->get('month');
        $year = $request->get('year');
    
        // بداية الشهر ونهايته
        $from = \Carbon\Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $to = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->toDateString();
    
        $reservations = Reservation::where('pending_vendor_id', $user->pending_vendor?->id)
            ->whereBetween('date_selected', [$from, $to])
            ->with(['hall', 'user'])
            ->orderBy('date_selected', 'asc')
            ->get();
    
        $totalAmount = $reservations->sum('grand_total');
    
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdfview', [
            'club_name'    => translateToEnglish($user->pending_vendor?->club_name),
            'reservations' => $reservations,
            'from'         => $from,
            'to'           => $to,
            'totalAmount'  => $totalAmount,
        ])->setPaper('a4', 'landscape');
    
        return $pdf->download(
            translateToEnglish($user->pending_vendor?->club_name) . '_reservations_' . $year . '_' . $month . '.pdf'
        );
    }


    public function __construct(LoyaltyService $loyaltyService)
    {
        $this->loyaltyService = $loyaltyService;
    }

    public function sendReservationEmail($order,$type,$oldData=null)
    {
        $admin = $order->pending_vendor;
        $data = [
            'name'   => $admin->club_name ?? $admin->name,
            'order'  => $order,
            'extras' => $order->products,
            'type' => $type,
            'oldData' => $oldData,
        ];
        if($type == 'new'){
            try {
                Mail::send('emails.admin_vendor_reservation_confirmed', $data, function($message) use ($admin, $order,$data) {
                    $message->to($admin->email, $admin->club_name ?? $admin->name)
                        ->subject("تأكيد حجز جديد - {$order->date_selected}");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }else if($type == 'update'){
            try {
                Mail::send('emails.admin_vendor_reservation_confirmed', $data, function($message) use ($admin, $order,$data) {
                    $message->to($admin->email, $admin->club_name ?? $admin->name)
                            ->subject("تغيير ميعاد حجز - {$order->date_selected}");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }else if($type == 'cancel'){
            try {
                Mail::send('emails.admin_vendor_reservation_confirmed', $data, function($message) use ($admin, $order,$data) {
                    $message->to($admin->email, $admin->club_name ?? $admin->name)
                            ->subject("إلغاء الحجز - {$order->date_selected}");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }
        else if($type == 'complete'){
            try {
                Mail::send('emails.admin_vendor_reservation_confirmed', $data, function($message) use ($admin, $order,$data) {
                    $message->to($admin->email, $admin->club_name ?? $admin->name)
                            ->subject("تأكيد الحجز - {$order->date_selected}");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }
    }
    
    public function sendPlayerReservationEmail($order,$type,$oldData=null)
    {
        $extras = $order->products;
        $end_time = \Carbon\Carbon::parse($order->start_time)->addHours($order->duration_hours)->format('H:i');
    
        $data = [
            'order' => $order,
            'extras' => $extras,
            'end_time' => $end_time,
            'type' => $type,
            'oldData' => $oldData,
        ];
        if($type == 'new'){
            try {
                Mail::send('emails.user_reservation_confirmed', $data, function($message) use ($order,$data) {
                    $message->to($order->user->email, $order->user->name)
                            ->subject("تأكيد الحجز - MATCHI");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }

            
        }else if($type == 'update'){
            try {
                Mail::send('emails.user_reservation_confirmed', $data, function($message) use ($order,$data) {
                    $message->to($order->user->email, $order->user->name)
                            ->subject("تغيير ميعاد الحجز - MATCHI");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }
        else if($type == 'cancel'){
            try {
                Mail::send('emails.user_reservation_confirmed', $data, function($message) use ($order,$data) {
                    $message->to($order->user->email, $order->user->name)
                            ->subject("إلغاء الحجز - MATCHI");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }
        else if($type == 'complete'){
            try {
                Mail::send('emails.user_reservation_confirmed', $data, function($message) use ($order,$data) {
                    $message->to($order->user->email, $order->user->name)
                            ->subject("تأكيد الحجز - MATCHI");
                });
            } catch (\Exception $e) {
                \Log::warning("فشل إرسال الميل لـ: ".$order->user->email." | الخطأ: ".$e->getMessage());
                // هنا تقدري تعملي إشعار داخلي أو تخزني في DB
            }
            
        }
    }

    public function store(Request $request)
    {
        \Log::info($request->all());
        $request->validate([
            'hall_id'           => 'required',
            'pending_vendor_id' => 'required|exists:pending_vendors,id',
            'current_hall_id'           => 'required|exists:halls,id',
            'date_selected'     => 'required|date|after_or_equal:today',
            'price'             => 'required|numeric|min:1',
            'slots'             => ['required', 'string', new SlotAvailable($request->current_hall_id, $request->date_selected)],
            'products'          => 'nullable|string',
            'discount_value'    => 'nullable|numeric|min:0',
            'discount_type'     => 'nullable|in:percent,amount',
        ]);
        $slots = json_decode($request->slots, true);
        sort($slots);
        if($slots){
        $minTime = $slots[0];
        }else{
            return redirect()->back()->with('error', 'يجب عليك أختيار ملعب أولا.');
        }
        $products = $request->products ? json_decode($request->products, true) : [];
        
        $today = now()->toDateString();
        $count = Reservation::where('user_id', auth('web')->user()->id)->whereDate('created_at', $today)->count();
        if ($count >= 2) {
            return back()->withErrors([
                'error' => "لا يمكنك الحجز أكثر من مرتين في نفس اليوم."
            ]);
        }

        $order = Reservation::create([
            'slots'             => json_encode($slots, JSON_UNESCAPED_UNICODE),
            'user_id'           => auth('web')->id(),
            'hall_id'           => $request->hall_id,
            'pending_vendor_id' => $request->pending_vendor_id,
            'date_selected'     => $request->date_selected,
            'start_time'        => $minTime,
            'price'             => $request->price,
            'duration_hours'    => count($slots),
            'products'          => $products,
            'discount_value'    => $request->discount_value,
            'discount_type'     => $request->discount_type,
        ]);
        $loyalty = $this->loyaltyService->checkDiscount(auth('web')->id(), $order->pending_vendor_id);

        if ($loyalty) {
            $alreadyUsed = LoyaltyReward::where('user_id', auth('web')->id())
                ->where('pending_vendor_id', $order->pending_vendor_id)
                ->where('reservation_id', $order->id)
                ->where('is_used', true)
                ->exists();
        
            if (! $alreadyUsed) {
                $reward = LoyaltyReward::create([
                    'user_id' => auth('web')->id(),
                    'pending_vendor_id' => $order->pending_vendor_id,
                    'reservation_id' => $order->id,
                    'discount_percent' => $loyalty['discount_percent'],
                    'expires_at' => now()->addDays($loyalty['expires_at']),
                    'is_used' => true,
                ]);
        
                $order->update([
                    'discount_type' => 'percent',
                    'discount_value' => $reward->discount_percent
                ]);
            }
        }

        $admins = \App\Models\User::where('account_type', 'admins')->get();
        foreach ($admins as $admin) {
            if ($admin->hasPermissionTo('reservations-list')) {
                \Notification::send($admin, new \App\Notifications\NotifyNewReservationToAdmin($order));
                // $this->sendReservationEmail($order,'new');
            }
        }
        
        // 2- العميل
        $user = $order->user;
        if ($user && $user->email) {
            $this->sendPlayerReservationEmail($order,'new'); 
        }
        // 3- صاحب الملعب
        $vendor = $order->pending_vendor;
        if ($vendor && $vendor->email) {
            $this->sendReservationEmail($order,'new');
        }
        
    
        return redirect()->back()->with('success', 'تم الحجز بنجاح، سيتم التواصل معك أقرب وقت.');
    }

public function cancelDate(Request $request)
{
    $order = Reservation::where('id',$request->reservation_id)->first();
    
    if($order){
        $order->update(['status' => 'cancelled']);
        $user = $order->user;
        if ($user && $user->email) {
            $this->sendPlayerReservationEmail($order,'cancel'); 
        }
        // 3- صاحب الملعب
        $vendor = $order->pending_vendor;
        if ($vendor && $vendor->email) {
            $this->sendReservationEmail($order,'cancel');
        }    
    }
            return redirect()->back()->with('success', 'تم إلغاء الحجز بنجاح.');
}
// public function updateDate(Request $request)
// {
//     // dd($request->all());
//     $request->validate([
//         'order_id'          => 'required|exists:reservations,id',
//         'hall_id'           => 'required|exists:halls,id',
//         'new_date'          => 'required|date|after_or_equal:today',
//         'price'             => 'required|numeric|min:0',
//         'slots'             => ['required'],
//         'discount_value'    => 'nullable|numeric|min:0',
//         'discount_type'     => 'nullable|in:percent,amount',
//         'products'          => 'nullable|array',
//     ]);

//     // Normalize slots (could come as JSON string from hidden input)
//     $slots = $request->slots;
//     if (is_string($slots)) {
//         $slots = json_decode($slots, true) ?? [];
//     }
//     if (!is_array($slots) || count($slots) < 1) {
//         return back()->withErrors(['slots' => 'يجب اختيار مواعيد صحيحة.']);
//     }

//     sort($slots);
//     $minTime = $slots[0];

//     // server-side: ensure slots are consecutive hours
//     $hours = array_map(function($s){ return intval(substr($s,0,2)); }, $slots);
//     foreach ($hours as $i => $h) {
//         if ($i > 0 && $h !== $hours[$i-1] + 1) {
//             return back()->withErrors(['slots' => 'الساعات المختارة يجب أن تكون متتالية.']);
//         }
//     }

//     $products = $request->has('products') ? $request->products : [];
//     $formattedProducts = [];
//     foreach ($products as $product) {
//         $formattedProducts[] = [
//             'qty'   => (int) ($product['qty'] ?? 0),
//             'price' => (float) ($product['price'] ?? 0),
//             'title' => $product['title'] ?? '',
//         ];
//     }

//     $order = Reservation::findOrFail($request->order_id);

//     // ensure reservation belongs to the user
//     if ($order->user_id !== auth()->id()) {
//         abort(403, 'غير مسموح');
//     }

//     // verify slots availability server side for the selected hall & date
//     $conflicts = Reservation::where('hall_id', $request->hall_id)
//         ->whereDate('date_selected', $request->new_date)
//         ->where('status', '!=', 'cancelled')
//         ->where('id', '!=', $order->id)
//         ->get();

//     $bookedSlots = [];
//     foreach ($conflicts as $c) {
//         $s = json_decode($c->slots, true) ?: [];
//         foreach ($s as $slot) $bookedSlots[] = $slot;
//     }
//     foreach ($slots as $slot) {
//         if (in_array($slot, $bookedSlots)) {
//             return back()->withErrors(['slots' => "الوقت $slot محجوز بالفعل."]);
//         }
//     }

//     \DB::beginTransaction();
//     try {
//         // recalc pricing: hall price (price param) + products
//         $productsTotal = array_reduce($formattedProducts, function($carry, $p){
//             return $carry + ($p['qty'] * $p['price']);
//         }, 0);

//         $duration = count($slots);
//         // price field from client is per hour or final hall price depending on your system
//         $hourPrice = (float) $request->price;
//         $hallTotal = $hourPrice; // if server returns final_price, use that; otherwise multiply:
//         // If your frontend sends per-hour price:
//         if (! isset($request->is_final_price) || ! $request->is_final_price) {
//             $hallTotal = $hourPrice * $duration;
//         }

//         // apply discount if present (local logic; adjust as needed)
//         $discountValue = (float) $request->discount_value ?: 0;
//         $discountType = $request->discount_type ?? null;
//         $subtotal = $hallTotal + $productsTotal;
//         if ($discountType === 'percent') {
//             $subtotal = $subtotal - ($subtotal * ($discountValue / 100));
//         } elseif ($discountType === 'amount') {
//             $subtotal = max(0, $subtotal - $discountValue);
//         }

//         $order->update([
//             'slots'             => json_encode(array_values($slots), JSON_UNESCAPED_UNICODE),
//             'hall_id'           => $request->hall_id,
//             'pending_vendor_id' => $order->pending_vendor_id,
//             'date_selected'     => $request->new_date,
//             'start_time'        => $minTime,
//             'price'             => $hourPrice,
//             'duration_hours'    => $duration,
//             'products'          => $formattedProducts,
//             'discount_value'    => $discountValue,
//             'discount_type'     => $discountType,
//             // 'grand_total'       => round($subtotal, 2),
//         ]);

//         // Loyalty System (ابقه منطقك، ولكن يتحقق الآن بعد التحديث)
//         $loyalty = $this->loyaltyService->checkDiscount($order->user_id, $order->pending_vendor_id);
//         if ($loyalty) {
//             $alreadyUsed = LoyaltyReward::where('user_id', $order->user_id)
//                 ->where('pending_vendor_id', $order->pending_vendor_id)
//                 ->where('reservation_id', $order->id)
//                 ->where('is_used', true)
//                 ->exists();

//             if (! $alreadyUsed) {
//                 $reward = LoyaltyReward::create([
//                     'user_id'          => $order->user_id,
//                     'pending_vendor_id'=> $order->pending_vendor_id,
//                     'reservation_id'   => $order->id,
//                     'discount_percent' => $loyalty['discount_percent'],
//                     'expires_at'       => now()->addDays($loyalty['expires_at']),
//                     'is_used'          => true,
//                 ]);

//                 $order->update([
//                     'discount_type'  => 'percent',
//                     'discount_value' => $reward->discount_percent
//                 ]);
//             }
//         }

//         // notifications (admins)
//         $admins = \App\Models\User::where('account_type', 'admins')->get();
//         foreach ($admins as $admin) {
//             if ($admin->hasPermissionTo('reservations-list')) {
//                 \Notification::send($admin, new \App\Notifications\NotifyUpdateReservationToAdmin($order));
//             }
//         }

//         // 2- العميل
//         $user = $order->user;
//         if ($user && $user->email) {
//             $this->sendPlayerReservationEmail($order,'update'); 
//         }
//         // 3- صاحب الملعب
//         $vendor = $order->pending_vendor;
//         if ($vendor && $vendor->email) {
//             $this->sendReservationEmail($order,'update');
//         }

//         \DB::commit();
//         return redirect()->back()->with('success', 'تم تعديل الحجز بنجاح.');
//     } catch (\Exception $e) {
//         // dd($e);
//         \DB::rollBack();
//         \Log::error('updateDate error: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
//         return redirect()->back()->with('error', 'حدث خطأ أثناء تعديل الحجز، حاول مرة أخرى.');
//     }
// }

public function updateDate(Request $request)
{
    $request->validate([
        'order_id'          => 'required|exists:reservations,id',
        'hall_id'           => 'required|exists:halls,id',
        'new_date'          => 'required|date|after_or_equal:today',
        'price'             => 'required|numeric|min:0',
        'slots'             => ['required'],
        'discount_value'    => 'nullable|numeric|min:0',
        'discount_type'     => 'nullable|in:percent,amount',
        'products'          => 'nullable|array',
    ]);

    $slots = $request->slots;
    if (is_string($slots)) {
        $slots = json_decode($slots, true) ?? [];
    }
    if (!is_array($slots) || count($slots) < 1) {
        return back()->withErrors(['slots' => 'يجب اختيار مواعيد صحيحة.']);
    }

    sort($slots);
    $minTime = $slots[0];
    $selectedDateTime = \Carbon\Carbon::parse($request->new_date . ' ' . $minTime);
    if ($selectedDateTime->isPast()) {
        return back()->withErrors(['new_date' => 'لا يمكن اختيار وقت في الماضي.']);
    }

    $hours = array_map(function($s){ return intval(substr($s,0,2)); }, $slots);
    foreach ($hours as $i => $h) {
        if ($i > 0 && $h !== $hours[$i-1] + 1) {
            return back()->withErrors(['slots' => 'الساعات المختارة يجب أن تكون متتالية.']);
        }
    }

    $products = $request->has('products') ? $request->products : [];
    $formattedProducts = [];
    foreach ($products as $product) {
        $formattedProducts[] = [
            'qty'   => (int) ($product['qty'] ?? 0),
            'price' => (float) ($product['price'] ?? 0),
            'title' => $product['title'] ?? '',
        ];
    }

    $order = Reservation::findOrFail($request->order_id);

            if(\Route::currentRouteName() == 'reservations.updateResult'){
                $user = $order->user_id;
            }else{
                $user= auth('web')->id();
            }
            
    if ($order->user_id !== $user) {
        abort(403, 'غير مسموح');
    }

    // ✅ حفظ القيم القديمة قبل التعديل
    $oldDate  = $order->date_selected;
    $oldSlots = json_decode($order->slots, true) ?? [];
    $oldStart = $order->start_time;

    // التحقق من التعارض
    $conflicts = Reservation::where('hall_id', $request->hall_id)
        ->whereDate('date_selected', $request->new_date)
        ->where('status', '!=', 'cancelled')
        ->where('id', '!=', $order->id)
        ->get();

    $bookedSlots = [];
    foreach ($conflicts as $c) {
        $s = json_decode($c->slots, true) ?: [];
        foreach ($s as $slot) $bookedSlots[] = $slot;
    }
    foreach ($slots as $slot) {
        if (in_array($slot, $bookedSlots)) {
            return back()->withErrors(['slots' => "الوقت $slot محجوز بالفعل."]);
        }
    }

    \DB::beginTransaction();
    try {
        $productsTotal = array_reduce($formattedProducts, function($carry, $p){
            return $carry + ($p['qty'] * $p['price']);
        }, 0);

        $duration = count($slots);
        $hourPrice = (float) $request->price;
        $hallTotal = $hourPrice;
        if (! isset($request->is_final_price) || ! $request->is_final_price) {
            $hallTotal = $hourPrice * $duration;
        }

        $discountValue = (float) $request->discount_value ?: 0;
        $discountType = $request->discount_type ?? null;
        $subtotal = $hallTotal + $productsTotal;
        if ($discountType === 'percent') {
            $subtotal = $subtotal - ($subtotal * ($discountValue / 100));
        } elseif ($discountType === 'amount') {
            $subtotal = max(0, $subtotal - $discountValue);
        }

        $order->update([
            'slots'             => json_encode(array_values($slots), JSON_UNESCAPED_UNICODE),
            'hall_id'           => $request->hall_id,
            'pending_vendor_id' => $order->pending_vendor_id,
            'date_selected'     => $request->new_date,
            'start_time'        => $minTime,
            'price'             => $hourPrice,
            'duration_hours'    => $duration,
            'products'          => $formattedProducts,
            'discount_value'    => $discountValue,
            'discount_type'     => $discountType,
        ]);

        // Loyalty System (منطقك هنا)

        // إشعارات الأدمن
        $admins = \App\Models\User::where('account_type', 'admins')->get();
        foreach ($admins as $admin) {
            if ($admin->hasPermissionTo('reservations-list')) {
                \Notification::send($admin, new \App\Notifications\NotifyUpdateReservationToAdmin($order));
            }
        }

        // ✅ تمرير البيانات القديمة مع الإيميل
        $oldData = [
            'old_date'  => $oldDate,
            'old_slots' => $oldSlots,
            'old_start' => $oldStart,
        ];

        // العميل
        $user = $order->user;
        if ($user && $user->email) {
            $this->sendPlayerReservationEmail($order,'update',$oldData); 
        }

        // صاحب الملعب
        $vendor = $order->pending_vendor;
        if ($vendor && $vendor->email) {
            $this->sendReservationEmail($order,'update',$oldData);
        }

        \DB::commit();
        return redirect()->back()->with('success', 'تم تعديل الحجز بنجاح.');
    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('updateDate error: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return redirect()->back()->with('error', 'حدث خطأ أثناء تعديل الحجز، حاول مرة أخرى.');
    }
}


public function getReservedSlots(Request $request)
{
    // dd($request->all());
    $date = $request->date;

    // هات IDs القاعات
    $hallIds = collect();
    if ($request->pending_vendor_id) {
        $hallIds = Hall::where('pending_vendor_id', $request->pending_vendor_id)->pluck('id');
    }
    if ($request->hall_id) {
        $hallIds = Hall::where('id', $request->hall_id)->pluck('id');
    }

    if ($hallIds->isEmpty()) {
        return response()->json(['reserved' => [], 'mine' => []]);
    }

    $totalHalls = $hallIds->count();

    // الحجوزات
    $reservations = Reservation::whereIn('hall_id', $hallIds)
        ->whereDate('date_selected', $date)
        ->where('status', '!=', 'cancelled')
        ->get(['hall_id','slots','user_id']);

    $reserved   = [];
    $mine       = [];
    $slotsCount = [];

    foreach ($reservations as $res) {
        $slotsArray = is_string($res->slots) ? json_decode($res->slots, true) : ($res->slots ?: []);
        foreach ($slotsArray as $slotTime) {
            // احفظ القاعة اللي اتحجزت في الوقت دا
            $slotsCount[$slotTime][] = $res->hall_id;

            // لو الحجز بتاعي
            if($request->orderId){
                $resrv= Reservation::findOrFail($request->orderId);
                $user = $resrv->user_id;
            }else{
                $user= auth('web')->id();
            }
            if ($res->user_id == $user) {
                $mine[] = $slotTime;
            }
        }
    }

    // دلوقتي نشوف الأوقات اللي اتحجزت فيها "كل القاعات"
    foreach ($slotsCount as $time => $hallsBooked) {
        $bookedHalls = collect($hallsBooked)->unique()->count();

        // ✅ بس اقفل الـ slot لو كل القاعات اتحجزت
        if ($bookedHalls >= $totalHalls) {
            $reserved[] = $time;
        }
    }

    return response()->json([
        'reserved' => array_values(array_unique($reserved)),
        'mine'     => array_values(array_unique($mine))
    ]);
}



    public function destroy($id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            if ($reservation->user_id !== auth()->id()) {
                abort(403, 'غير مسموح');
            }
            $reservation->delete();
            return redirect()->back()->with('success', 'تم حذف الحجز بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحذف');
        }
    }
    
//   public function getAvailableHalls(Request $request)
// {
//     // dd($request->all());
//     $date = $request->date;
//     $slots = $request->slots;
//     if (is_string($slots)) {
//         $slots = json_decode($slots, true) ?: [];
//     }
//     $sportType = $request->sport_type;
//     $club = $request->club_id;

//     $halls = Hall::where('sport_type', $sportType)
//         ->when($club, fn($q) => $q->where('pending_vendor_id', $club))
//         ->get();

//     $result = $halls->map(function($hall) use ($date, $slots) {
//         $reserved = false;
//         if (!empty($slots)) {
//             $conflict = Reservation::where('hall_id', $hall->id)
//                 ->where('date_selected', $date)
//                 ->where('status', '!=', 'cancelled')
//                 ->where(function($q) use ($slots) {
//                     foreach ($slots as $slot) {
//                         $q->orWhere('slots', 'like', '%'.$slot.'%');
//                     }
//                 })
//                 ->exists();
//             $reserved = $conflict;
//         }
//         return [
//             'id' => $hall->id,
//             'name' => $hall->name,
//             'final_price' => $hall->final_price,
//             'is_reserved' => $reserved,
//         ];
//     });

//     return response()->json(['halls' => $result]);
// }


public function getAvailableHalls(Request $request)
{
    $date = $request->date;
    $slots = $request->slots;
    if (is_string($slots)) {
        $slots = json_decode($slots, true) ?: [];
    }
    $sportType = $request->sport_type;
    $club = $request->club_id;

    $reservationId = $request->reservation_id;

    $halls = Hall::where('sport_type', $sportType)
        ->when($club, fn($q) => $q->where('pending_vendor_id', $club))
        ->get();

    $result = $halls->map(function($hall) use ($date, $slots, $reservationId) {
        $reserved = false;
        $mine = false;

        if (!empty($slots)) {
            $reservations = Reservation::where('hall_id', $hall->id)
                ->where('date_selected', $date)
                ->where('status', '!=', 'cancelled')
                ->where(function($q) use ($slots) {
                    foreach ($slots as $slot) {
                        $q->orWhere('slots', 'like', '%'.$slot.'%');
                    }
                })
                ->get(['id','user_id']);

            if ($reservations->isNotEmpty()) {
                $reserved = true;
                if ($reservations->contains('id', $reservationId)) {
                    $mine = true;
                }
            }
        }

        return [
            'id'          => $hall->id,
            'name'        => $hall->name,
            'final_price' => $hall->final_price,
            'is_reserved' => $reserved,  // محجوزة بشكل عام
            'is_mine'     => $mine,      // محجوزة بالحجز الحالي فقط
        ];
    });
    return response()->json(['halls' => $result]);
}


public function updateStatus(Request $request, $id)
{
    if($id == null){
        $id = $request->id;
    }
    $reservation = Reservation::findOrFail($id);

    // تحقق من أن صاحب الملعب هو اللي بيغير
    if ($reservation->pending_vendor_id != auth('web')->user()->pending_vendor?->id) {
        abort(403, 'غير مسموح');
    }

    $request->validate([
        'status' => 'required|in:completed,cancelled,pending',
    ]);

    // لو الحجز لسه pending => مايقدرش يرجعه pending تاني
    if ($reservation->status == 'pending' && $request->status == 'pending') {
        return back()->withErrors(['status' => 'لا يمكن إعادة الحجز إلى "جديد".']);
    }

    $reservation->update(['status' => $request->status]);

    // نحدد نوع الإيميل
    $type = $request->status === 'completed' ? 'complete' : 'cancel';

    // ابعت للعميل
    if ($reservation->user && $reservation->user->email) {
        $this->sendPlayerReservationEmail($reservation, $type);
    }

    // وابعت لصاحب الملعب نفسه
    $vendor = $reservation->pending_vendor;
    if ($vendor && $vendor->email) {
        $this->sendReservationEmail($reservation, $type);
    }

    return back()->with('success', 'تم تحديث حالة الحجز بنجاح.');
}

}