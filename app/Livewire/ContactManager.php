<?php

namespace App\Livewire;

use App\Models\Contact;
use App\Models\Category;
use Livewire\Component;

class ContactManager extends Component
{
    // 1. Properties to hold data
    public $search = '';         // For searching
    public $category_filter = ''; // For filtering
    
    // Form fields
    public $contact_id, $name, $email, $phone, $category_id;
    public $isEditing = false;   // Toggle between Create/Edit mode

    // 2. Validation Rules
    protected function rules()
    {
        return [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:contacts,email,' . $this->contact_id,
            'phone' => 'required',
            'category_id' => 'required'
        ];
    }

    // 3. Render the page (runs every time a property changes)
    public function render()
{
    $contacts = Contact::where('name', 'like', '%'.$this->search.'%')
        ->when($this->category_filter, function($query){
            $query->where('category_id', $this->category_filter);
        })
        ->with('category')
        ->latest()
        ->get();

    $categories = Category::all();

    // ADD ->layout(...) HERE
    return view('livewire.contact-manager', compact('contacts', 'categories'))
           ->layout('layouts.app');
}

    // 4. Create Contact
    public function store()
    {
        $this->validate();
        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'category_id' => $this->category_id
        ]);
        session()->flash('message', 'Contact Created.');
        $this->resetInput();
    }

    // 5. Edit Contact (Load data into form)
    public function edit($id)
    {
        $contact = Contact::find($id);
        $this->contact_id = $id;
        $this->name = $contact->name;
        $this->email = $contact->email;
        $this->phone = $contact->phone;
        $this->category_id = $contact->category_id;
        $this->isEditing = true;
    }

    // 6. Update Contact
    public function update()
    {
        $this->validate();
        Contact::find($this->contact_id)->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'category_id' => $this->category_id
        ]);
        session()->flash('message', 'Contact Updated.');
        $this->resetInput();
    }

    // 7. Delete Contact
    public function delete($id)
    {
        Contact::find($id)->delete();
        session()->flash('message', 'Contact Deleted.');
    }

    // Helper to clear form
    public function resetInput()
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->category_id = '';
        $this->contact_id = '';
        $this->isEditing = false;
    }
}