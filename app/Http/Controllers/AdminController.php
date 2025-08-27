<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Feedback;
use App\Models\LostItemReport;

class AdminController extends Controller
{
        // Show the admin login form
        public function showAdminLoginForm()
        {
            return view('auth.admin-login');
        }
    
        // Process admin login
        public function adminLogin(Request $request)
        {
            // Validate the admin's credentials
            $credentials = $request->only('email', 'password');
    
            if (Auth::attempt($credentials)) {
                // The admin is logged in, redirect them to the admin dashboard
                return redirect()->route('AdminPanel.index');
            } else {
                // If the admin's login attempt fails, redirect them back to the admin login page with an error message
                return redirect()->route('admin.login')->with('error', 'Admin login failed. Please check your credentials.');
            }
}
    public function feedback()
    {
                // Retrieve feedback details from the database
                $feedbacks = Feedback::all();

                // Retrieve lost item report details from the database
                $lostItemReports = LostItemReport::all();
       
                // Pass the data to the view
                return view('admin.feedback', compact('feedbacks', 'lostItemReports'));
        
    }
    public function deleteFeedback($id)
    {
       try{ // Find the feedback by ID and delete it
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        // Redirect back to the feedback page with a success message
        return redirect()->route('admin.feedback')->with('success', 'Feedback deleted successfully.');
    }catch (\Exception $e) {
        // Handle any errors that occur during the deletion process
        return redirect()->route('admin.feedback')->with('error', 'Failed to delete feedback. Please try again.');  
    }  
} 
    public function deleteLostItemReport($id)
    {
        try {
            // Find the lost item report by ID and delete it
            $report = LostItemReport::findOrFail($id);
            $report->delete();

            // Redirect back to the feedback page with a success message
            return redirect()->route('admin.feedback')->with('success', 'Lost item report deleted successfully.');
        } catch (\Exception $e) {
            // Handle any errors that occur during the deletion process
            return redirect()->route('admin.feedback')->with('error', 'Failed to delete lost item report. Please try again.');
        }
    }


}