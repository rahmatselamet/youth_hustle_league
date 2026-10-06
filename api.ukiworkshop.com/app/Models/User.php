<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\Branch;
use App\Models\BudgetPrediction;
use App\Models\Budget;
use Storage;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nik',
        'branch_id',
        'role_id',
        'name',
        'email',
        'phone',
        'address',
        'city_id',
        'province_id',
        'dob',
        'birth_place',
        'gender',
        'clothes_size',
        'trouser_size',
        'shoe_size',
        'start_work',
        'no_stall',
        'salary_group',
        'bank_name',
        'account_number',
        'photo',
        'identity_card_number',
        'password',
        'stall_id',
        'parent_user_id', // define karu for mechanic
        'employee_grade_id',
        'employee_level_id',
        'fl_weekly_bonus',
        'fl_transportation_allowance',
        'fl_meal_allowance',
        'fl_montly_bonus',
        'status',
        'shift_id',
        'theme',
        'text_color',
        'table_color',
        'background_inherit',
        'background_type',
        'background_value',
        'background_image',
        'background_blur',
        'background_overlay',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->nik = "E". $branch->code . date('ym');
                $query = User::where("nik","like",$model->nik.'%')->orderBy("nik","desc")->first();
                if(!$query){
                    $model->nik = $model->nik . "0001";
                } else {
                    $inc = substr($query->nik,-4) + 1;
                    $model->nik = $model->nik . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                $model->save();
            }
        });

    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [

    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'field') && isValidReq($request,'key')){
            if($request->field == 'role_id'){
                $query->whereHas('role', function ($subquery) use($request) {
                    return $subquery->where('name',"ilike",'%'.$request->key.'%');
                });
            } else {
                $query->where($request->field,"ilike",'%'.$request->key.'%');
            }
        }
        if(isValidReq($request,'status')){
            if($request->status == 'active'){
                $query->whereIn("status",["Permanent","Contract","Internship"]);
            } else {
                $query->where("status",$request->status);
            }
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'role_id')){
            $query->where("role_id",$request->role_id);
        }
        if(isValidReq($request,'parent_user_id')){
            $query->where("parent_user_id",$request->parent_user_id);
        }
        if(isValidReq($request,'name')){
            $query->where("name","ilike",'%'.$request->name.'%');
        }

        if(isValidReq($request,'include_list_queue')){
            $query->selectRaw("users.*, (
                select string_agg(distinct(v.vehicle_number),',') from work_order_assignments as woa
                join work_orders wo on wo.id = woa.work_order_id
                join vehicles as v on v.id = wo.vehicle_id
                where woa.mechanic_id = users.id
                and woa.status != 'done'
                and wo.status != 'cancel'
            ) as queue");
        }
    }

    public function role(){
        return $this->belongsTo("App\Models\Role","role_id");
    }

    public function stall(){
        return $this->belongsTo("App\Models\Stall","stall_id");
    }

    public function parentUser()
    {
        return $this->hasOne(User::class, 'id','parent_user_id');
    }

    public function province(){
        return $this->belongsTo("App\Models\Province","province_id");
    }

    public function city(){
        return $this->belongsTo("App\Models\City","city_id");
    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function getPhotoAttribute($value)
    {
        // if ($value){
        //     return asset('storage/'.getOriginalName($value));
        // // }else{
        // //     return "https://www.gravatar.com/avatar/".md5($this->nik).".jpg";
        // }
        // return null;
        if (!$value) {
            return null; // biar frontend bisa fallback ke default
        }
        return asset('storage/' . $value);
    }

    public function employee_grade(){
        return $this->belongsTo("App\Models\EmployeeGrade","employee_grade_id");
    }

    public function employee_level(){
        return $this->belongsTo("App\Models\EmployeeLevel","employee_level_id");
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public static function updateUserShiftByDate($user_id, $date)
    {  
        $schedule = \App\Models\UserShiftSchedule::where('user_id', $user_id)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->first();

        if ($schedule) {
            $user = self::find($user_id);
            if ($user && $user->shift_id != $schedule->shift_id) {
                $user->shift_id = $schedule->shift_id;
                $user->save();
            }
            return $schedule->shift_id;
        } else {
            $user = self::find($user_id);
            return $user ? $user->shift_id : null;
        }
    }
}
