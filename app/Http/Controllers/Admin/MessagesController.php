<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function index()
    {
        $messages = Message::orderBy("created_at","desc")->paginate(10);
        return view("admin.messages.index", compact('messages'));

    }
    public function show(Message $message)
    {
        return view('admin.messages.show', compact('message'));
    }
    
}
