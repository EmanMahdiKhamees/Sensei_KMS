<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;
use App\Models\Tag;

class ArticlesIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $tag = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'tag' => ['except' => ''],
    ];

    public function render()
    {
        $query = Article::where('status', 'published')
            ->with(['ratings', 'tags'])
            ->withCount(['comments', 'ratings'])
            ->withAvg('ratings', 'rate')
            ->latest();

        if (trim($this->search) !== '') {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                    ->orWhere('short_description', 'like', "%{$this->search}%")
                    ->orWhere('content', 'like', "%{$this->search}%");
            });
        }

        if ($this->tag !== '') {
            $query->whereHas('tags', fn ($q) => $q->where('name', $this->tag));
        }

        return view('livewire.frontend.articles-index', [
            'articles' => $query->paginate(9),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedTag()
    {
        $this->resetPage();
    }
}
