<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Message;

class WallController extends Controller
{

    function dashboard() {
        $messages = Message::all();
        return view('dashboard', ['messages' => $messages]);
    }

    function postMessage(Request $request) {
        //dd($request->message);
        $message = new Message();
        $message->author = Auth::id();
        $message->message = $request->message;
        $message->save();
        return redirect()->route('dashboard');
    }

    function deleteMessage(Request $request) {
        $message = Message::findOrFail($request->id);
        if($message->author != Auth::id()) {
            abort(404);
        }
        $message->delete();
        return redirect()->route('dashboard')->with ;
    }

    function formUpdateMessage(Request $request) {
        $message = Message::findOrFail($request->id);
        if($message->author != Auth::id()) {
            abort(404);
        }
        return view('formUpdateMessage', ['message' => $message]);
    }

    function updateMessage(Request $request) {
        $message = Message::findOrFail($request->id);
        if($message->author != Auth::id()) {
            abort(404);
        }
        $message->message = $request->message;
        $message->save();
        return redirect()->route('dashboard');
    }
}
