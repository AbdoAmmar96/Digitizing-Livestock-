<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Account;
use App\Models\Supervisor;

class SuperAdminController extends Controller
{
    public function index(){
        $error=array();
        return view('superAdmin-form',['error'=>$error]);
    }

    public function createAccount( )
    {
        $error=array();
        $request=Request();
        if(Admin::where('email', '=',$request['email'])->count()>0){
            if( $request['email'] != NULL ){
                array_push($error,'البريد الالكتروني مسجل بالفعل');
            }
        }
        if(Admin::where('username', '=',$request['username'])->count()>0){
            array_push($error,'اسم المستخدم مسجل بالفعل');
        }
        if(Admin::where('national_id', '=',$request['ssn'])->count()>0){
            array_push($error,'الرقم القومي مستخدم بالفعل');
        }
        if($request['password']!==$request['password_confirmation']){
            array_push($error,'تأكيد كلمة المرور غير مطابق لكلمة المرور');
        }
        if(preg_match("/^[A-Za-z][A-Za-z0-9#$%^&!]{10,}/", $request["password"])==0){
            array_push($error, 'كلمة المرور يجب الا تقل عن 10 رموز و تحتوى على ارقام و رموز خاصة مثل !@#$');
        }
        if(count($error)>0){
            return view('superAdmin-form',['error'=>$error]);
        }

        $password=\Hash::make($request['password']);
        Admin::create([
            'email'=>$request['email'],
            'password'=>$password,
            'username'=>$request['username'],
            'national_id'=>$request['ssn'],
        ]);
        session()->flash('message', 'تم تسجيل الحساب بنجاح');
        return redirect('/');
    }

    public function focal_index(){
        $error=array();
        return view('focal-form',['error'=>$error]);
    }

    public function createFocal(){
        $error=array();
        $request=Request();
        if(Account::where('email', '=',$request['email'])->count()>0){
            if( $request['email'] != NULL ){
                array_push($error,'البريد الالكتروني مسجل بالفعل');
            }
        }
        if(Account::where('username', '=',$request['username'])->count()>0){
            array_push($error,'اسم المستخدم مسجل بالفعل');
        }
        if(Account::where('national_id', '=',$request['ssn'])->count()>0){
            array_push($error,'الرقم القومي مستخدم بالفعل');
        }
        if($request['password']!==$request['password_confirmation']){
            array_push($error,'تأكيد كلمة المرور غير مطابق لكلمة المرور');
        }
        if(preg_match("/^[A-Za-z][A-Za-z0-9#$%^&!]{10,}/", $request["password"])==0){
            array_push($error, 'كلمة المرور يجب الا تقل عن 10 رموز و تحتوى على ارقام و رموز خاصة مثل !@#$');
        }
        if(count($error)>0){
            return view('register-form',['error'=>$error]);
        }

        $password=\Hash::make($request['password']);
        Account::create([
            'email'=>$request['email'],
            'password'=>$password,
            'username'=>$request['username'],
            'national_id'=>$request['ssn'],
            'is_admin'=>'true',
        ]);
        session()->flash('message', 'تم تسجيل الحساب بنجاح');
        return redirect('/');
    }

    public function supervisor_index(){
        $error=array();
        return view('supervisor-form',['error'=>$error]);
    }

    public function createSupervisor(){
        $error=array();
        $request=Request();
        if(Supervisor::where('email', '=',$request['email'])->count()>0){
            if( $request['email'] != NULL ){
                array_push($error,'البريد الالكتروني مسجل بالفعل');
            }
        }
        if(Supervisor::where('username', '=',$request['username'])->count()>0){
            array_push($error,'اسم المستخدم مسجل بالفعل');
        }
        if(Supervisor::where('national_id', '=',$request['ssn'])->count()>0){
            array_push($error,'الرقم القومي مستخدم بالفعل');
        }
        if($request['password']!==$request['password_confirmation']){
            array_push($error,'تأكيد كلمة المرور غير مطابق لكلمة المرور');
        }
        if(preg_match("/^[A-Za-z][A-Za-z0-9#$%^&!]{10,}/", $request["password"])==0){
            array_push($error, 'كلمة المرور يجب الا تقل عن 10 رموز و تحتوى على ارقام و رموز خاصة مثل !@#$');
        }
        if(count($error)>0){
            return view('supervisor-form',['error'=>$error]);
        }

        $password=\Hash::make($request['password']);
        Supervisor::create([
            'email'=>$request['email'],
            'password'=>$password,
            'username'=>$request['username'],
            'national_id'=>$request['ssn'],
        ]);
        session()->flash('message', 'تم تسجيل الحساب بنجاح');
        return redirect('/');
    }

    

}
