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
        return view('frontend.contacts.index',compact(['data']));
    }

    public function create()
    {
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
        return redirect()->back()->with('success','Create Successfully');
    }

    public function show($id)
    {
        
       $data =  contact::find($id);
       return view('frontend.contacts.show',compact(['data']));
    }

    public function edit($id)
    {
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
        return redirect()->back()->with('success','Update Successfully');

    }

    public function destroy($id)
    {
        contact::where('id',$id)->delete();
        return redirect()->back()->with('success','Delete Successfully');
    }
}
