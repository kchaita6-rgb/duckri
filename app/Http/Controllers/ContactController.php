<?php

namespace App\Http\Controllers;
use Response;
use App\Models\contact;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
    public function index()
    {
        $data = contact::orderBy('id','desc')->paginate(10)->setPath('contacts');
        if (request()->is('backend*')) {
            return view('backend.system.contacts', compact(['data']));
        }
        return view('frontend.contacts.index',compact(['data']));
    }

    public function create()
    {
        if (request()->is('backend*')) {
            return view('backend.system.contacts_create');
        }
        return view('frontend.contacts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
         'name' => 'required',
         'email' => 'required|email',
         'phone' => 'required'
        ]);

        contact::create($request->except('_method', '_token'));
        if (request()->is('backend*')) {
            return redirect()->route('contacts.index')->with('success', 'Create Successfully');
        }
        return redirect()->back()->with('success','Create Successfully');
    }

    public function show($id)
    {
        
       $data =  contact::find($id);
       return view('frontend.contacts.show',compact(['data']));
    }

    public function edit($id)
    {
       if (request()->is('backend*')) {
           $data = contact::findOrFail($id);
           return view('backend.system.contacts_edit', compact(['data']));
       }
       $data = contact::find($id);
       return view('frontend.contacts.edit',compact(['data']));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
         'name' => 'required',
         'email' => 'required|email',
         'phone' => 'required'
        ]);

        contact::where('id',$id)->update($request->except('_method', '_token'));
        if (request()->is('backend*')) {
            return redirect()->route('contacts.index')->with('success', 'Update Successfully');
        }
        return redirect()->back()->with('success','Update Successfully');

    }

    public function destroy($id)
    {
        contact::where('id',$id)->delete();
        return redirect()->back()->with('success','Delete Successfully');
    }
}
