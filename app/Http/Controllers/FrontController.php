<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontController extends Controller
{
    public function showPosts()
    {
        $posts = Post::simplepaginate(3);
        return view('front.posts', compact('posts'));
    }

    public function showCategoryPosts(int $id)
    {
        $posts = Post::all();
        $category = DB::table('category')->find($id);
        return view('category-posts', [compact('posts', 'category')]);
    }

    public function showPost(Post $post)
    {
        //$post = DB::table('post')->find($id);
        return view('post', [compact('post')]);// ????????
    }

}
