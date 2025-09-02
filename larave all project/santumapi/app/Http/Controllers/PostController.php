<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function show(){
        $posts=Post::all();
        if(empty($posts)){
            return response()->json([
                'success'=>false,
                'message'=>'Recods not Found!',
            ],401);
        }
        return response()->json([
            'success'=>true,
            'data'=>$posts,
            'message'=>'data fetched successfully!',
        ],200);
    }
    public function createPost(Request $request)
    {
        $validator=Validator::make($request->all(),[
            'title'=>'required|string',
            'description'=>'required|string',
            'image'=>'required|image|mimes:png,jpg,jpeg',
        ]);
        
        if($validator->fails())
        {
            return response()->json([
                'success'=>false,
                'message'=>'please fill the all fields',
                'error'=>$validator->errors(),
            ],401);
        }
        
        if(!empty($request->image)){
            // $imageName=$request->file('image')->store('upload','public');
            $img=$request->image;
            $ext=$img->getClientOriginalExtension();
            $imageName=time().'.'.$ext;
            $img->move(public_path().'/uploads',$imageName);
        }
        $post=Post::create([
            'user_id'=>Auth::id(),
            'title'=>$request->title,
            'description'=>$request->description,
            'image'=>$imageName
        ]);
        return response()->json([
            'success'=>true,
            'data'=>$post,
            'message'=>'New post created successfully!',
        ],200);
    }

    public function showEdit(Request $request, $id){
        $post=Post::find($id);
        if(empty($post)){
            return response()->json([
                'success'=>false,
                'message'=>'Recods not Found!',
            ],401);
        }
        return response()->json([
            'success'=>true,
            'data'=>$post,
            'message'=>'data fetched successfully!',
        ],200);
    }
    
    public function update(Request $request, $id){
        $validator=Validator::make($request->all(),[
            'title'=>'required|string',
            'description'=>'required|string',
            'image'=>'required|image|mimes:png,jpg,jpeg',
        ]);
        
        if($validator->fails())
        {
            return response()->json([
                'success'=>false,
                'message'=>'please fill the all fields',
                'error'=>$validator->errors(),
            ],401);
        }
        
        $posts=Post::find($id);
        if(empty($posts)){
            return response()->json([
                'success'=>false,
                'message'=>'post id is not correct!',
            ],401);
        }
        if(!empty($request->image)){
            // $imageName=$request->file('image')->store('upload','public');
            $path=public_path().'/uploads/';
            if($posts->image!=null && $posts->image!=''){
                $oldImage=$path.$posts->image;
                if(file_exists($oldImage)){
                    unlink($oldImage);
                }
            }
            $img=$request->image;
            $ext=$img->getClientOriginalExtension();
            $imageName=time().'.'.$ext;
            $img->move(public_path().'/uploads',$imageName);
        }else{
            $imageName=$posts->image;
        }
        $post= Post::where('id',$id)->update([
            'user_id'=>Auth::id(),
            'title'=>$request->title,
            'description'=>$request->description,
            'image'=>$imageName
        ]);
        return response()->json([
            'success'=>true,
            'message'=>'Old post updated successfully!',
        ],200);
    }

    public function delete($id){
        $posts=Post::find($id);
        if(empty($posts)){
            return response()->json([
                'success'=>false,
                'message'=>'post id is not correct!',
            ],401);
        }
        $path=public_path().'/uploads/'.$posts->image;
        unlink($path);
        
        $post=Post::where('id',$id)->delete();
        return response()->json([
            'success'=>true,
            'message'=>'post deleted successfully!',
        ],200);
    }
}
