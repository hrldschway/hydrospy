<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
  public function index()
  {
    return view('pages.notifications.index');
  }

  public function show(Notification $notification)
  {
    return view('pages.notifications.show', compact('notification'));
  }
}
