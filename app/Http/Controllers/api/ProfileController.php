<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller {
    
    public function getProfile(Request $request) {
        $user = User::all();

        return response()->json([auth()->user()]);
    }

    public function setProfile(Request $request) {
        $user = auth()->user();

        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }

        $user->save();

        return response()->json([
            'message' => 'Profil frissítve'
        ]);
    }

    public function changePassword(Request $request) {
        $user = auth()->user();
        $user->password = bcrypt($request->password);
        $user->save();

        return response()->json([
            'message' => 'Jelszó megváltoztatva'
        ]);
    }

    public function destroyAccount() {
        $user = auth()->user();
        $user->delete();

        return response()->json([
            'message' => 'Fiók törölve'
        ]);
    }
}
