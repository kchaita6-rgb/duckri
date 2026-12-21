<?php

namespace App\Http\Controllers;
use Response;
use App\Models\contact;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Controller จัดการข้อมูลการติดต่อ (Contacts CRUD)
 * ใช้ร่วมกันทั้งฝั่งหน้าบ้าน (frontend.contacts.*) และฝั่งหลังบ้าน (backend.system.contacts*)
 * โดยแยก view และพฤติกรรม redirect ด้วยเงื่อนไข request()->is('backend*')
 */
class ContactController extends Controller
{
    //
    /** แสดงรายการผู้ติดต่อแบบแบ่งหน้า (10 รายการต่อหน้า) เรียงจากใหม่ไปเก่า */
    public function index()
    {
        $data = contact::orderBy('id','desc')->paginate(10)->setPath('contacts');
        if (request()->is('backend*')) {
            return view('backend.system.contacts', compact(['data']));
        }
        return view('frontend.contacts.index',compact(['data']));
    }

    /** แสดงฟอร์มสร้างรายการผู้ติดต่อใหม่ */
    public function create()
    {
        if (request()->is('backend*')) {
            return view('backend.system.contacts_create');
        }
        return view('frontend.contacts.create');
    }

    /** ตรวจสอบความถูกต้อง (name, email, phone) และบันทึกรายการผู้ติดต่อใหม่ลงตาราง contact */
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

    /** แสดงรายละเอียดผู้ติดต่อตาม id (ฝั่งหน้าบ้าน) */
    public function show($id)
    {
        
       $data =  contact::find($id);
       return view('frontend.contacts.show',compact(['data']));
    }

    /** แสดงฟอร์มแก้ไขข้อมูลผู้ติดต่อตาม id (ฝั่งหลังบ้านใช้ findOrFail เพื่อคืน 404 หากไม่พบ) */
    public function edit($id)
    {
       if (request()->is('backend*')) {
           $data = contact::findOrFail($id);
           return view('backend.system.contacts_edit', compact(['data']));
       }
       $data = contact::find($id);
       return view('frontend.contacts.edit',compact(['data']));
    }

    /** ตรวจสอบความถูกต้องและอัปเดตข้อมูลผู้ติดต่อตาม id */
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

    /** ลบรายการผู้ติดต่อตาม id และกลับไปยังหน้าก่อนหน้า */
    public function destroy($id)
    {
        contact::where('id',$id)->delete();
        return redirect()->back()->with('success','Delete Successfully');
    }
}
