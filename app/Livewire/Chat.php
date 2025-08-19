<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Message;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Chat extends Component
{

    public User $user;
    public $message = '';

    public function send()
    {
        $this->validate([
            'message' => 'required'
        ]);
        Message::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $this->user->id,
            'message' => $this->message
        ]);

        $this->reset('message');
    }
    public function render()
    {
        $messages = Message::where('from_user_id', Auth::id())
                            ->orWhere('from_user_id', $this->user->id)
                            ->orWhere('to_user_id', Auth::id())
                            ->orWhere('to_user_id', $this->user->id)
                            ->get();
        return view('livewire.chat', compact('messages'));
    }
}
