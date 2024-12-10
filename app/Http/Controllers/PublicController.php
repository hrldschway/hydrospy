<?php

namespace App\Http\Controllers;


class PublicController extends Controller
{
  public function registerAppUser()
  {
    return view('pages.public.app-users.register');
  }
}
