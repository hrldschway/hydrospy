<?php

namespace App\Http\Controllers;

use App\Models\TextMessage;
use Illuminate\Http\Request;

class TextMessageController extends Controller
{
  public function index(Request $request)
  {
    return view('pages.text_messages.index');
  }

  public function show(TextMessage $textMessage)
  {
    return view('pages.text_messages.show', compact('textMessage'));
  }
}
