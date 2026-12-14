<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Logo;
use Datatables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LogoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
    public function datatables(){
        $datas = Logo::orderBy('id','desc')
                            ->get();

        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
                            ->addColumn('action', function(Logo $data) {
                                return '<div class="action-list"><a href="'.route('admin.languagelogo.edit',$data->id) .'" class="edit"> <i class="fas fa-edit"></i>Edit</a><a href="javascript:;" data-href="'.route('admin.languagelogo.delete',$data->id).'" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
                            })
                            ->editColumn('header_logo',function(Logo $data){
                                $header_logo = $data->header_logo ? asset_image('assets/images/logo/'.$data->header_logo) : asset_image('assets/images/noimage.png');
                                return '<img src="'.$header_logo.'" alt="Image">';
                            })
                            ->editColumn('footer_logo',function(Logo $data){
                                $footer_logo = $data->footer_logo ? asset_image('assets/images/logo/'.$data->footer_logo) : asset_image('assets/images/noimage.png');
                                return '<img src="'.$footer_logo.'" alt="Image">';
                            })
                            ->editColumn('language_id',function(Logo $data){
                                return $language_id = $data->language_id ? $data->language->language : '';
                            })
                            
                            ->rawColumns(['action','header_logo','footer_logo','language_id'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function index(){
        return view('admin.logo.index');
    }

    public function create(){
        $data['languages'] = Language::orderBy('id','desc')->get();
        return view('admin.logo.create',$data);
    }

    public function store(Request $request){
        $rules = [
            'language_id' => 'required|unique:logos',
            'header_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ];

        $validator = Validator::make($request->all(),$rules);
        
        if($validator->fails()){
            return response()->json(array('errors'=>$validator->getMessageBag()->toArray()));
        }

        $input = $request->all();
        unset($input['header_logo'], $input['footer_logo'], $input['library_header_logo'], $input['library_footer_logo']);
        $data = new Logo();

        $header = admin_resolve_uploaded_or_library($request, 'header_logo', 'library_header_logo', 'assets/images/logo');
        if ($header) {
            $input['header_logo'] = $header;
        }
        $footer = admin_resolve_uploaded_or_library($request, 'footer_logo', 'library_footer_logo', 'assets/images/logo');
        if ($footer) {
            $input['footer_logo'] = $footer;
        }

        $data->fill($input)->save();
        $msg = 'Data added successfully';
        return response()->json($msg);

    }

    public function edit($id){
        $data['data'] = Logo::findOrFail($id);
        $data['languages'] = Language::orderBy('id','desc')->get();
        return view('admin.logo.edit',$data);
    }

    public function update(Request $request,$id){
        $data = Logo::findOrFail($id);

        $rules = [
            'language_id' => 'required|unique:logos,language_id,'.$id,
            'header_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_logo'  => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ];

        $validator = Validator::make($request->all(),$rules);
        
        if($validator->fails()){
            return response()->json(array('errors'=>$validator->getMessageBag()->toArray()));
        }

        $input = $request->all();
        unset($input['header_logo'], $input['footer_logo'], $input['library_header_logo'], $input['library_footer_logo']);

        $header = admin_resolve_uploaded_or_library($request, 'header_logo', 'library_header_logo', 'assets/images/logo', $data->header_logo);
        if ($header) {
            $input['header_logo'] = $header;
        }
        $footer = admin_resolve_uploaded_or_library($request, 'footer_logo', 'library_footer_logo', 'assets/images/logo', $data->footer_logo);
        if ($footer) {
            $input['footer_logo'] = $footer;
        }

        $data->update($input);
        $msg = 'Data updated successfully';
        return response()->json($msg);
    }

    public function delete($id){
        $data = Logo::findOrFail($id);

        admin_delete_image('assets/images/logo', $data?->header_logo);
        admin_delete_image('assets/images/logo', $data?->footer_logo);

        $data->delete();
        $msg = 'Data updated successfully';
        return response()->json($msg);
    }
}
