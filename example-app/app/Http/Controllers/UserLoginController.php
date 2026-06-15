<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\UserLogin;
use Illuminate\Routing\Controller as BaseController;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserLoginController extends BaseController
{
    public function inputUserlogin (Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    public function updateUserlogin(Request $request, $kduser)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:UserLogin,username,' . $kduser . ',kduser',
            'password' => 'required|min:8',
            'nama' => 'required',
            'hakakses' => 'required',
            'kdklinik' => 'required',
            'kdcabang' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'User Gagal diupdate',
                'message' => $validator->errors()
            ], 400);
        }

        $userLogin = UserLogin::find($kduser);
        if (!$userLogin) {
            return response()->json([
                'status' => 'User tidak ditemukan'
            ], 404);
        }

        $userLogin->update([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'nama' => $request->nama,
            'hakakses' => $request->hakakses,
            'kdklinik' => $request->kdklinik,
            'kdcabang' => $request->kdcabang
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diupdate',
            'data' => $userLogin
        ], 200);
    }

    public function deleteUserlogin($kduser)
    {
        $userLogin = UserLogin::find($kduser);
        if (!$userLogin) {
            return response()->json([
                'status' => 'User tidak ditemukan'
            ], 404);
        }

        $userLogin->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ], 200);
    }

    public function getAllUserlogin()
    {
        $userLogins = UserLogin::all();

        return response()->json([
            'success' => true,
            'data' => $userLogins
        ], 200);
    }

    public function getUserlogin($kduser)
    {
        $userLogin = UserLogin::find($kduser);
        if (!$userLogin) {
            return response()->json([
                'status' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $userLogin
        ], 200);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Login Gagal',
                'message' => $validator->errors()
            ], 400);
        }

        $user = UserLogin::where('username', $request->username)->first();

        if (!$user || !password_verify($request->password, $user->password)) {
            return response()->json([
                'status' => 'Login Gagal',
                'message' => 'Username atau password salah'
            ], 401);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }
}
