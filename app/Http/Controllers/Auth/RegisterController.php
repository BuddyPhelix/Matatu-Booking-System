<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    /**
     * Handle the registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
         
        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        // Additional logic or actions after registration

        return redirect('/dashboard');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
{
    // Validate the registration data
    return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'role' => 'user', // Set the default role to 'user'
    ]);
 event(new Registered($user));

        // Log in the user after registration
 Auth::login($user);
    
        return $user;
    }

    // updatepassword
    public function updatepassword(Request $request)
    {
      
        $user = $request->user();

        // Validate the current password
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'same:password'],
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        // password_confirmation
        if($request->input('password') !== $request->input('password_confirmation')) {
            return redirect()->back()->withErrors(['password' => 'Password confirmation does not match.']);
        }

        // Update the password
        $user->password = Hash::make($request->input('password'));
        $user->save();
// if($user->role== 'admin'){
//     return redirect('admin.dashboard')->with('status', 'Password updated successfully.');
// }
      return redirect('dashboard')->with('status', 'Password updated successfully.');
    }
    // destroy
    public function destroy(Request $request)
    {
        $user = $request->user();

        // Validate the password
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (!Hash::check($request->input('password'), $user->password)) {
            return redirect()->back()->withErrors(['password' => 'Password is incorrect.']);
        }

        // Delete the user
        $user->delete();

        return redirect('/')->with('status', 'Account deleted successfully.');
    }
    // update name,email ,profile_photo
    public function update(Request $request)
    {
try{
    $user = $request->user();

    // Validate the request data
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', ],
    ]);

    // Update the user's name and email
    $user->name = $request->input('name');
    $user->email = $request->input('email');
    $destinationPath = public_path('storage/profile_photos/'); // Path to storage directory
    if ($request->hasFile('photo')) {
        $image = $request->file('photo');
        $path=$image->move($destinationPath, $image->getClientOriginalName());
        $path =  $image->getClientOriginalName();
     
       
        $user = $request->user();
        $user->profile_photo_url = $path;
      
    }

    // Save the changes
    $user->save();

    return redirect()->back()->with('status', 'Profile updated successfully.');
}catch(\Exception $e) {
    dd($e);
    return redirect()->back()->withErrors(['error' => 'An error occurred while updating the profile.']);
    }
    // updatepassword
} 

}
