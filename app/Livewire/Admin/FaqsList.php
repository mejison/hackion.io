<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Faq;
use Livewire\Component;
use Livewire\WithPagination;

class FaqsList extends Component
{
    use WithPagination;

    public $title;

    public $description;

    public $category_id;

    public $selectedModel;

    public $filterCategory = null;

    protected $listeners = ['sort-faqs' => 'sortFaqs'];

    public $orderBy = 'id';

    public $orderType = 'desc';

    public function mount()
    {
        $defaultCategory = Category::forFaq()->first();
        $this->category_id = $defaultCategory->id ?? null;
    }

    public function setOrderBy($field)
    {
        if ($this->orderBy == $field) {
            $this->orderType = $this->orderType == 'asc' ? 'desc' : 'asc';
        }
        $this->orderBy = $field;
    }

    public function setFilterCategory($categoryId = null)
    {
        $this->filterCategory = $categoryId;
    }

    public function createFAQ()
    {
        Faq::create([
            'title' => $this->title,
            'description' => $this->description,
            'pos' => Faq::max('pos') + 100,
            'category_id' => $this->category_id,
        ]);

        $this->title = '';
        $this->description = '';
        $this->category_id = '';

        $this->dispatch('faq-created');
    }

    public function selectModel($id)
    {
        $this->selectedModel = Faq::find($id);
    }

    public function selectModelForUpdate($id)
    {
        $this->selectedModel = Faq::find($id);

        $this->title = $this->selectedModel->title;
        $this->description = $this->selectedModel->description;
        $this->category_id = $this->selectedModel->category_id;
    }

    public function updateFaq()
    {
        $this->selectedModel->title = $this->title;
        $this->selectedModel->description = $this->description;
        $this->selectedModel->category_id = $this->category_id;
        $this->selectedModel->save();

        $this->dispatch('faq-updated');
    }

    public function deleteModel()
    {
        $this->selectedModel->delete();
    }

    public function sortFaqs(...$data)
    {
        foreach ($data as $datum) {
            Faq::query()
                ->where('id', $datum['id'])
                ->update([
                    'pos' => $datum['pos'],
                ]);
        }
    }

    public function render()
    {
        $faqs = Faq::query()
            ->with('category')
            ->when(!is_null($this->filterCategory), function ($query) {
                return $query->where('category_id', $this->filterCategory);
            })
            ->orderByRelation($this->orderBy, $this->orderType)
            ->paginate();

        $categories = Category::forFaq()->get();

        return view('livewire.admin.faqs-list', compact('faqs', 'categories'));
    }
}
