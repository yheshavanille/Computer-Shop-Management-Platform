<?php

namespace App\Livewire\Admin\Pages\Post;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

class EditPost extends Component
{
    use WithFileUploads;
    public Post $post;
    public $title;
    public $slug;
    public $content;
    public $image;
    public $is_published = false;

    public function mount(Post $post)
    {
        $this->post = $post;

        $this->title = $post->title;
        $this->slug = $post->slug;
        $this->content = $post->content;
        $this->is_published = $post->is_published;
    }

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $this->post->id,
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ];
    }

    public function update()
    {
        $this->validate();

        $imagePath = $this->post->image;

        if ($this->image) {
            $imagePath = $this->image->store('posts', 'public');
        }

        $this->post->update([
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'image' => $imagePath,
            'is_published' => $this->is_published,
        ]);

        session()->flash('success', 'Post updated successfully!');
        return redirect()->route('admin.post.index');
    }


    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.post.edit-post');
    }
}
