<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class Notification extends Component
{
    // タイトルと通知を受け取るプロパティ
    public $title;
    public $content;

    // child-eventイベントを受け取るメソッド
    #[On('child-event')]
    public function handleChildEvent($msg)
    {
        $this->content = '親からの送信：' . $msg;
    }
    
    public function render()
    {
        return view('livewire.notification');
    }
}
