<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
                // dd('hello from index crud');

                // send request

                //all requests
                // dd($request->all());

                //age only & degult value
                // $age=($request->input('age','not defiend'));
                // dd($age);


                // $data=($request->only('name','age','city')); // only this
                // //ecept -> عكسها
                // dd($data);


                //response

                return response()->json([
                    'name'=>'im mahmoud ahmed'
                ]);

                // redirect to page
                // return redirect()->route('login');

                // link to test request,response = http://localhost/laravel/myApp/public/cruds?name=mahmoud&age=21&city=cairo
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        dd('hello from creat crud');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
