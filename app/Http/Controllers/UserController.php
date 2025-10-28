<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
  // Danh sách tất cả NPP
  public function index()
  {
    $users = User::with('parent')->paginate(15);
    return view('users.index', compact('users'));
  }

  // Chi tiết NPP
  public function show($id)
  {
    $user = User::with('children', 'orders', 'rewards')->find($id);
    $descendants = $user->getAllDescendants();

    return view('users.show', compact('user', 'descendants'));
  }
}
