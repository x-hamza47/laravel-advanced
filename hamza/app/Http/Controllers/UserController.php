<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::with('posts')->find(1);
        if($user){
            return $user;
        }
        return "No User Found";
    } 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fixme: Old Method | Without Events
        // $user = User::find(5)->delete();
        // Post::where('user_id',4)->delete(); // * Remove this line when using Model Events or Observers
        $user = User::active()->get();
        return $user;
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

    // ! Authentication Start
    public function register(Request $req)
    {
        $data = $req->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|integer',
            'role' => 'required|string|in:admin,guest',
            'password' => 'required|min:3|max:8',
            'city' => 'required|string|in:Karachi,Lahore,Islamabad',
            'status' => 'required|string|',
        ]);

        $user = User::create($data);

        if ($user) {
            return redirect('/');
        }
    }
    // Info: Authentication Login
    public function login(Request $req)
    {
        $credentials = $req->validate([
            'email' => 'required|email',
            'password' => 'required|min:3|max:8',
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['invalid' => 'Invalid Credentials']);
    }

    // * Comment out or remove this method once the middleware is working in ValidUser
    // public function dashboardPage(){
    //     if(Auth::check()){
    //         return view('dashboard');
    //     }else{
    //         return redirect('/');
    //     }
    // }

    // Note: Use this method with middleware ValidUser
    public function dashboardPage()
    {
        // return view('index');
        return redirect()->route('employee.index');
    }

    public function logout()
    {
        Auth::logout();
        return view('auth.login');
    }
    // ?? Authentication End


}
