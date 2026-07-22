<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Admin;
use App\Models\Supervisor;

class AccountController extends Controller
{
    public function index(){
        $error=array();
        return view('register-form',['error'=>$error]);
    }

    public function createAccount( )
    {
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
            'is_admin'=>'false',
        ]);
        session()->flash('message', 'تم تسجيل الحساب بنجاح');
        return redirect('/');
    }

    public function login_a(Request $request){
        $accounts = Account::all();
        $admins = Admin::all();
        $supervisors = Supervisor::all();
        $username = $request->username;

        //supervisor login
        foreach($supervisors as $supervisor){
            $password=\Hash::check($request->password, $supervisor->password);
            if($username == $supervisor->username && $password == $supervisor->password){
                session(['supervisor' => true]);
                session(['name' => $supervisor->username]);
                return redirect('/');
            }
        }
        
        //focal point login
        foreach($accounts as $account){
            $password=\Hash::check($request->password, $account->password);
            if($username == $account->username && $password == $account->password && $account->is_admin == 'true'){
                session(['loggedin_a' => true]);
                session(['name' => $account->username]);
                return redirect('/');
            }
        }

        //super admin login
        foreach($admins as $admin){
            $password=\Hash::check($request->password, $admin->password);
            if($username == $admin->username && $password == $admin->password){
                session(['login_s' => true]);
                session(['name' => $admin->username]);
                return redirect('/');
            }
        }

        session()->flash('error', 'اسم المستخدم او كلمة المرور خطأ');
        return redirect('/login-form-a');
    }

    //owner login
    public function login_u(Request $request){
        $accounts = Account::all();
        $username = $request->username;

        foreach($accounts as $account){
            $password=\Hash::check($request->password, $account->password);
            if($username == $account->username && $password == $account->password && $account->is_admin == 'false'){
                session(['loggedin_u' => true]);
                session(['name' => $account->username]);
                session(['ssn' => $account->national_id]);
                return redirect('/');
            }
        }

        session()->flash('error', 'اسم المستخدم او كلمة المرور خطأ');
        return redirect('/login-form-u');
    }

    public function logout(){
        session()->invalidate();
        return redirect('/');
    }
}
