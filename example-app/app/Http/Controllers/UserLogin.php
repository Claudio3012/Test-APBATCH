<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\UserLogin;
use Illuminate\Routing\Controller as BaseController;

class UserLoginController extends BaseController
{
    public function inputUserlogin (Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kduser' => 'required|unique:UserLogin,kduser',
            'username' => 'required|unique:UserLogin,username',
            'password' => 'required|min:8',
            'nama' => 'required',
            'hakakses' => 'required',
            'kdklinik' => 'required',
            'kdcabang' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'User Gagal dibuat',
                'message' => $validator->errors()
            ], 400);
        }

        $lastUser = UserLogin::orderBy('kduser', 'desc')->first();
        if ($lastUser) {
            $lastNumber = (int) substr($lastUser->kduser, 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $kduser = 'USR' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        $userLogin = UserLogin::create([
            'kduser' => $kduser,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nama' => $request->nama,
            'hakakses' => $request->hakakses,
            'kdklinik' => $request->kdklinik,
            'kdcabang' => $request->kdcabang
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data' => $userLogin
        ], 201);
    }
}
