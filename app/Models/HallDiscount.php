<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class HallDiscount extends BaseModel
{
	protected $guarded = [];
	public function added_by() {
		return $this->belongsTo(\App\Models\User::class, 'added_by');
	}
	
	public function hall() {
		return $this->belongsTo(\App\Models\Hall::class,'hall_id');
	}
	protected static function boot() {
		parent::boot();
		static::deleting(function ($carbrand) {
		});
	}
   
}
