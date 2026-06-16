<?php

namespace App\Livewire\Admin;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Laboratory;
use App\Models\Module;
use Livewire\Component;
use Livewire\WithPagination;

class CategoriesList extends Component
{
    use WithPagination;

    public $name;

    public $active = 1;

    public $type;

    public $selectedModel;

    public $orderBy = 'id';

    public $orderType = 'desc';

    public function modalCreate()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = "";
        $this->active = 1;
        $this->type = Category::TYPE_BLOG;
    }

    public function setOrderBy($field)
    {
        if ($this->orderBy == $field) {
            $this->orderType = $this->orderType == 'asc' ? 'desc' : 'asc';
        }
        $this->orderBy = $field;
    }

    public function createCategory()
    {
        Category::create([
            'name' => $this->name,
            'active' => $this->active ?? 1,
            'type' => $this->type ?? Category::TYPE_BLOG,
        ]);

        $this->resetForm();

        $this->name = '';
        $this->active = 1;
        $this->type = Category::TYPE_BLOG;

        session()->flash('success', 'Category successfully created');

        $this->redirect(route('admin.category.index'));
    }

    public function selectModel($id)
    {
        $this->selectedModel = Category::find($id);
    }

    public function selectModelForUpdate($id)
    {
        $this->selectedModel = Category::find($id);
        $this->name = $this->selectedModel->name;
        $this->active = $this->selectedModel->active;
        $this->type = $this->selectedModel->type;
    }

    public function updateCategory()
    {
        $this->selectedModel->name = $this->name;
        $this->selectedModel->active = $this->active;
        $this->selectedModel->type = $this->type;
        $this->selectedModel->save();
        session()->flash('success', 'Category successfully updated');

        $this->redirect(route('admin.category.index'));
    }

    public function deleteModel()
    {
        Course::where('category_id', $this->selectedModel->id)->update(['category_id' => null]);
        Module::where('category_id', $this->selectedModel->id)->update(['category_id' => null]);
        Laboratory::where('category_id', $this->selectedModel->id)->update(['category_id' => null]);
        Faq::where('category_id', $this->selectedModel->id)->update(['category_id' => null]);
        BlogPost::where('category_id', $this->selectedModel->id)->update(['category_id' => null]);

        $this->selectedModel->delete();
    }

    public function render()
    {
        $categories = Category::query()
            ->orderByRelation($this->orderBy, $this->orderType)
            ->paginate();

        return view('livewire.admin.categories-list', compact('categories'));
    }
}
