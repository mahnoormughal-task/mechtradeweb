<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $contracts = $user->contracts()->latest()->get();
        $listings = $user->listings()->latest()->get();
        $bids = $user->bids()->with('listing')->latest()->get();

        // Fetch Login Activities
        $logins = \App\Models\LoginActivity::where('user_id', $user->id)->latest()->limit(5)->get();

        // Aggregate activities for the "Activity" tab
        $activities = collect();

        foreach ($contracts as $contract) {
            $activities->push([
                'type' => 'contract',
                'title' => 'Contract Signed',
                'description' => 'You created a contract: ' . $contract->title,
                'date' => $contract->created_at,
                'icon' => 'fas fa-file-signature',
                'link' => route('profile'), // Or contract details if available
                'amount' => $contract->amount,
            ]);
        }

        foreach ($bids as $bid) {
            $activities->push([
                'type' => 'bid',
                'title' => 'Bid Submitted',
                'description' => 'You placed a bid on: ' . ($bid->listing->title ?? 'Unknown Listing'),
                'date' => $bid->created_at,
                'icon' => 'fas fa-gavel',
                'link' => route('profile'),
                'amount' => $bid->amount,
            ]);
        }

        foreach ($listings as $listing) {
            $activities->push([
                'type' => 'market',
                'title' => 'Listing Created',
                'description' => 'You listed an item: ' . $listing->title,
                'date' => $listing->created_at,
                'icon' => 'fas fa-shopping-cart',
                'link' => route('marketplace'),
                'amount' => $listing->price,
            ]);
        }

        foreach ($logins as $login) {
            $activities->push([
                'type' => 'security',
                'title' => 'Login Detected',
                'description' => 'Logged in from IP: ' . $login->ip_address,
                'date' => $login->created_at,
                'icon' => 'fas fa-sign-in-alt',
                'link' => null,
                'amount' => null,
            ]);
        }

        // Sort by date descending
        $activities = $activities->sortByDesc('date')->values();

        return view('profile', compact('user', 'contracts', 'listings', 'bids', 'activities', 'logins'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'bio' => 'nullable|string|max:1000',
            'gender' => 'nullable|string|max:50',
            'pronouns' => 'nullable|string|max:50',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'website_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|string|min:8|different:current_password',
        ]);

        // Update basic info
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->dob = $request->dob;
        $user->bio = $request->bio;
        $user->gender = $request->gender;
        $user->pronouns = $request->pronouns;
        $user->twitter_url = $request->twitter_url;
        $user->linkedin_url = $request->linkedin_url;
        $user->website_url = $request->website_url;
        $user->portfolio_url = $request->portfolio_url;

        // Handle profile picture
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profiles', 'public');
            $user->profile_picture = $path;
        }

        // Handle cover photo
        if ($request->hasFile('cover_photo')) {
            $path = $request->file('cover_photo')->store('covers', 'public');
            $user->cover_photo = $path;
        }

        // Handle password change
        if ($request->filled('new_password')) {
            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
            }
            $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}
