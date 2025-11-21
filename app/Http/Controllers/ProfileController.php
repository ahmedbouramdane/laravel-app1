<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Routing\Controller; //* To use $this->middleware() func 

class ProfileController extends Controller
{
    public function __construct()
    {
    $this->middleware(/* Authenticate::class */ 'auth')->only(['index', 'edit']);
    }

    public function index() {
        $profiles = Profile::paginate(9);
        // dd($profiles);
        return view("profile.index", compact("profiles"));
    }

    public function show(Profile $profile) {
        // Route model binding 
        /* 
        * $id = (int)$req->profile;
        * $profile = Profile::findOrFail($id); 
        */
        
        return view("profile.show", compact('profile'));
    }

    public function create() {
        
        return view("profile.create");
    }

    public function store(ProfileRequest $request) {;
        /*
        * $name = $request->name;
        * $password = $request->password;
        * $email = $request->email;
        * $bio = $request->bio;
        * Profile::create([
        *    'name' => $name,
        *   'password' => $password,
        *    'email' => $email,
        *   'bio' => $bio,
        * ]); 
        */

        //* $fields = $request->validate([]); # moved to ProfileRequest
        $request->validate([
            'bio' => "between:4,40", 
            'email' => "unique:profiles"
        ]);

        
        $fields = $request->validated();
        
        //* Store the image 
        $this->uploadImage($request, $fields);

        //* Hash the password
        $fields['password'] = Hash::make($request->post()['password']);
        
        //$ Insert dato into the DB:
        Profile::create($fields);
        //* Profile::create($request->post());

        return redirect() -> route('profiles.index')->with('success', "Your profile was created successfully.")->with("name", $request->post()['name']);
        /**
         * redirect()
         * redirect() -> route() => to_route()
         * redirect() -> action()
         * back()
        */
        
    }

    public function destroy(Profile $profile) {
        $profile->delete();
        return to_route("profiles.index")->with("success", "Your account was deleted successfully");
    }

    public function edit(Profile $profile) {
        return view('profile.edit', compact("profile"));
    }

    public function update(ProfileRequest $request, Profile $profile) {
        $validated_field = $request->validated();
        $validated_field['password'] = Hash::make($validated_field['password']);

        //* Image Upload
        $this->uploadImage($request, $validated_field);

        $profile->fill($validated_field)->save();

        return redirect()->route("profiles.show", $profile->id)->with('success', "Your profile was updated successfully");
    }

    private function uploadImage(ProfileRequest $request, array &$fields) {
        unset($fields['image']);
        if($request->hasFile('image')) {
            $fields['image'] = $request->file('image')->store('profile_imgs', 'public');
        }
    }
}
