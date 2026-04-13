<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\DeletedUser;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\SelfUodateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {       
       $users =  User::paginate(10);
       $roles = Role::all();
       return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::all();
        return view("admin.users.form", compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreUserRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUserRequest $request)
    {
        $params = $request->all();
        $pass = $params['password'];
        $params['password'] = Hash::make($pass);
        User::create($params);
        return redirect() -> route('users.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        $curr = Auth::user();
        return view('course.user.single', compact('curr'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view("admin.users.form", compact('roles', 'user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateUserRequest  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->all());
        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $params = [];
        foreach(['id', 'name', 'email', 'phone', 'role_id'] as $index){
            if($index != 'id'){
                $params[$index] = $user[$index];
            }else{
                $params['user_id'] = $user['id'];
            }            
        };
        DeletedUser::create($params);
        $user->delete();
        return redirect()->back();
    }

    public function deleted(){
        $deleted = DeletedUser::all();
        return view('admin.users.deleted', compact('deleted'));
    }

    public function selfEdit(){
        $curr = Auth::user();
        return view('course.user.selfupdate', compact('curr'));
    }

    public function selfUpdate(SelfUodateRequest $request, User $user){
        $curr = Auth::user();
        $user->update($request->all());
        return redirect()->route('cabinet', compact('curr'));
    }
}
