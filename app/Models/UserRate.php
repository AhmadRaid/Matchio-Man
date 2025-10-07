<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
class UserRate extends BaseModel {

	protected $guarded = [];
	public function added_by() {
		return $this->belongsTo(\App\Models\User::class, 'added_by');
	}

}
