<?php

namespace App\Livewire\Admin\Pages\Post;

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CreatePost extends Component
{
    public $title;
    public $slug;
    public $content;
    public $image;
    public $is_published = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:posts,slug',
        'content' => 'required|string',
        'image' => 'nullable|image|max:2048',
        'is_published' => 'boolean',
    ];

    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'image' => $this->image ? $this->image->store('posts', 'public') : null,
            'is_published' => $this->is_published,
        ]);

        session()->flash('success', 'Post created successfully!');
        return redirect()->route('admin.post.create'); // Redirect to the posts index page after creation
    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.post.create-post');
    }
}
