<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use \Cviebrock\EloquentSluggable\Services\SlugService;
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
        return view('user.student.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('auth.signup');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3|max:255'
        ]);
        $validateData["slug"] = SlugService::createSlug(User::class, 'slug', $request->name);
        $validateData["password"] = bcrypt($validateData["password"]);
        $validateData["foto_profile"] = "img/userImg/defaultProfile.png";
        $validateData["roles"] = "student";
        User::create($validateData);

        return redirect("/login")->with('success', 'Sign Up Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        if ($user->slug != auth()->user()->slug && $user->roles === 'instructor' ) {
            $totalStudents = $user->courses->pluck('students')->flatten()->count();
            return view('user.instructor.show', [
                'user' => $user->load('courses.prices'),
                'totalStudents' => $totalStudents
            ]);
        }

        return view('user.student.show', [
            'user' => $user->load('enrollment.user','enrollment.prices'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        if (auth()->user()->roles === 'instructor') {
            return redirect('instructor/profile');
        }
        return view('user.student.edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        if ($user->roles == 'instructor') {
            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'headline' => 'required|string|max:50',
                'bio' => 'required|min:50|max:999',
                'foto_profile' => 'image|file|max:10240'
            ]);
        } else {
            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'headline' => 'nullable|string|max:50',
                'bio' => 'nullable|max:999',
                'foto_profile' => 'image|file|max:10240'
            ]);
        }

        $file = $request->foto_profile;
        $folder = "img/userImg/";

        if ($request->foto_profile) {
            $nama_file = rand(100, 10000).$user->id."-".$file->getClientOriginalName();
            $validateData["foto_profile"] = $file->move($folder, $nama_file);
            if ($user->foto_profile !== "img/userImg/defaultProfile.png" ) {
                unlink($user->foto_profile);
            }
        }

        User::where('id', $user->id)->update($validateData);
        return redirect("user/edit-profile")->with('success', 'Data Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


   
}
