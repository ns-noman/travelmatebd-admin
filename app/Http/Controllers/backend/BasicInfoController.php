<?php

namespace App\Http\Controllers\backend;

use App\Models\BasicInfo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BasicInfoController extends Controller
{  
    protected $breadcrumb;
    public function __construct(){$this->breadcrumb = ['title'=>'Settings'];}
    public function index()
    {
        $data['basicInfo'] = BasicInfo::first();
        $data['breadcrumb'] = $this->breadcrumb;
        return view('basic-infos.index', compact('data'));
    }

    public function edit($id)
    {
        $data['basicInfo'] = BasicInfo::find($id);
        $data['breadcrumb'] = $this->breadcrumb;
        return view('basic-infos.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $basicInfo = BasicInfo::find($id);
        $data = $request->all();

        if(isset($data['logo'])){
            $logo = 'logo-'. time().'.'.$data['logo']->getClientOriginalExtension();
            $data['logo']->move(public_path('uploads/basic-info/'), $logo);
            $data['logo'] = $logo;
            if ($basicInfo->logo) {
                $oldFile = public_path('uploads/basic-info/' . $basicInfo->logo);
                if (!empty($basicInfo->logo) && File::exists($oldFile)) {
                    File::delete($oldFile);
                }
            }
        }

        if(isset($data['favicon'])){
            $favicon = 'favicon-'. time().'.'.$data['favicon']->getClientOriginalExtension();
            $data['favicon']->move(public_path('uploads/basic-info/'), $favicon);
            $data['favicon'] = $favicon;
            if ($basicInfo->favicon) {
                $oldFile = public_path('uploads/basic-info/' . $basicInfo->favicon);
                if (!empty($basicInfo->favicon) && File::exists($oldFile)) {
                    File::delete($oldFile);
                }
            }
        }

        $basicInfo->update($data);
        return redirect()->route('basic-infos.index')->with('alert',['messageType'=>'success','message'=>'Data Updated Successfully!']);

    }

}