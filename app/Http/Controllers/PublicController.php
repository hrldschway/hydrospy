<?php

namespace App\Http\Controllers;


class PublicController extends Controller
{
  public function privacyPolicy()
  {
    return view('pages.public.privacy-policy');
  }

  public function registerAppUser()
  {
    return view('pages.public.app-users.register');
  }
}
