<?php

namespace App\Livewire\Admin\Pages\Post;

use Livewire\Component;
use Livewire\Attributes\Layout;

class IndexPost extends Component
{
    public $posts = [];

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.post.index-post');
    }
}
