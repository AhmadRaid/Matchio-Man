<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Category\HallRequest;
use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Reservation;
use Carbon\Carbon;
class HallController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:halls-list|halls-create|halls-edit|halls-delete', ['only' => ['index','store']]);
        $this->middleware('permission:halls-list', ['only' => ['show']]);
        $this->middleware('permission:halls-create', ['only' => ['create','store']]);
        $this->middleware('permission:halls-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:halls-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $searchQuery = trim($request->query('search'));
        $per_page = $request->input('per_page', 10);
        $sortBy = $request->input('sortBy', 'ASC');

        $query = Hall::where(function ($query) use ($searchQuery) {
            $query->where('name_'.\App::getLocale(), 'like', '%' . $searchQuery . '%');
        })->when($request->query('status'), function ($query, $status) {
            $query->where('status', $status);
        })->orderBy('order', $sortBy);
        if ($per_page === 'all') {
            $result = $query->get(); 
        } else {
            $result = $query->paginate((int) $per_page);
            $result->withQueryString();
        }

        $fields = ['id', 'name_'.\App::getLocale(), 'status'];
        $model = 'halls';
        $queryParameters = $request->query();
        if ($request->ajax()) {
            return response()->json([
                'html' => view('components.crud-table', compact('result', 'fields', 'queryParameters', 'model'))->render(),
            ]);
        }
        return view('admin.halls.index', compact('result', 'fields', 'queryParameters', 'model'));
    }


    public function create()
    {
        $item = new Hall() ;
        $model= 'halls';
        return view('admin.halls.create' , compact('item','model'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'pending_vendor_id'        => 'required|exists:pending_vendors,id',
            'added_by'                 => 'required|exists:users,id',
            'sport_type'               => 'required|array',
            'sport_type.*.type'        => 'required|in:football,paddle',
            'sport_type.*.name_ar'     => 'required|string|max:255',
            'sport_type.*.name_en'     => 'required|string|max:255',
            'sport_type.*.morning_price' => 'required|numeric|min:0',
            'sport_type.*.evening_price' => 'nullable|numeric|min:0',
        ]);
    
        foreach ($request->sport_type as $hallData) {
            $prices = [
                [
                    'morning' => (float) ($hallData['morning_price'] ?? 0),
                    'evening' => (float) ($hallData['evening_price'] ??  (float) ($hallData['morning_price'] ?? 0)),
                ]
            ];
            Hall::create([
                'added_by'          => $request->added_by,
                'pending_vendor_id' => $request->pending_vendor_id,
                'name_ar'           => $hallData['name_ar'],
                'name_en'           => $hallData['name_en'],
                'sport_type'        => $hallData['type'],
                'price_per_hour'    => $prices,
            ]);
        }
    
        return back()->with('success', trans('messages.AddSuccessfully'));
    }


    public function show(Hall $hall)
    {
        // abort(404);
        $model= 'halls';

        $businessHours = [];
        $hiddenDays = [];
        $working_hours = $hall->pending_vendor->working_hours;
        foreach ($working_hours as $wh) {
            $dayNum = \Carbon\Carbon::parse($wh->day)->dayOfWeek; // 0=Sunday, 1=Monday, ...

            if ($wh->type === 'off') {
                $hiddenDays[] = $dayNum;
                continue;
            }

            if ($wh->morning_from && $wh->morning_to) {
                $businessHours[] = [
                    'daysOfWeek' => [$dayNum],
                    'startTime' => $wh->morning_from,
                    'endTime'   => $wh->morning_to
                ];
            }

            if ($wh->evening_from && $wh->evening_to) {
                $businessHours[] = [
                    'daysOfWeek' => [$dayNum],
                    'startTime' => $wh->evening_from,
                    'endTime'   => $wh->evening_to
                ];
            }
        }
        return view('admin.halls.show', compact('hall','model', 'businessHours', 'hiddenDays') );
    }

    public function edit(Hall $hall)
    {
        $item = $hall;
        $model= 'halls';
        return view('admin.halls.edit' , compact('item','model'));
    }

    public function update(Request $request, Hall $hall)
    {
        $request->validate([
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'morning_price'  => 'required|numeric|min:0',
            'evening_price'  => 'nullable|numeric|min:0',
        ]);
        $prices = [
            [
                'morning' => (float) ($request->morning_price ?? 0),
                'evening' => (float) ($request->evening_price ?? (float) ($request->morning_price ?? 0)),
            ]
        ];
    
        $hall->update([
            'name_ar'        => $request->name_ar,
            'name_en'        => $request->name_en,
            'price_per_hour' => $prices,
        ]);
    
        return redirect()->back()->with('success', trans('messages.UpdateSuccessfully'));
    }


    public function destroy(Hall $hall)
    {
        $hall->delete();      
        return redirect()->back()->with('success',trans('messages.DeleteSuccessfully'));
    }

    public function deleteAll(Request $request)
    {
        $ids = $request->ids;
        if (!is_array($ids)) {
            $ids = explode(",", $ids);
        }
        $ids = array_filter($ids, fn($id) => is_numeric($id));
    
        if (empty($ids)) {
            return response()->json(['error' => 'لم يتم تحديد عناصر للحذف.'], 400);
        }
    
        Hall::whereIn('id', $ids)->delete();
        
        return response()->json(['success'=> trans('messages.RecordsDeleteSuccessfully')]);
    }
    public function changeStatus(Hall $hall){
        $status = request('status');
        $hall->update(['status' =>$status]); 
        if( $status == 'show'){
            return response()->json(['success' => true, 'message' => trans('messages.ShowSuccessfully')]);

        }else{
            return response()->json(['success' => false, 'message' => trans('messages.HideSuccessfully')]);
        }  
    }

    public function getBookings($hallId)
    {
        $bookings = Reservation::where('hall_id', $hallId)->get();
        $events = $bookings->map(function ($booking) {
            $startDateTime = Carbon::parse($booking->date_selected . ' ' . $booking->start_time);
            $endDateTime   = (clone $startDateTime)->addHours($booking->duration_hours);
            return [
                'title' => $booking->user->name,
                'start' => $startDateTime->format('Y-m-d\TH:i:s'),
                'end'   => $endDateTime->format('Y-m-d\TH:i:s'),
                'color' => '#28a745',
                'url'   => route('reservations.show', $booking->id)
            ];
        });
        return response()->json($events);
    }

}