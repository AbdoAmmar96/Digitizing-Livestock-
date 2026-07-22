<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function store(){
        Owner::create([
            'full_name' => request()->name,
            'national_id' => request()->id,
            'phone' => request()->phone,
            'job' => request()->job
        ]);
        return redirect('/option');
    }
}
