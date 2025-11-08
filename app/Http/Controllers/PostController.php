<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // OK
use App\Models\Post;

class PostController extends Controller 
{
    /**
     * Home Page
     */
    public function index()
    {
        return view('home', [
            'title' => 'Home',
            'posts' => Post::latest()->get() 
        ]);
    }

    /**
     * Category Page
     */
    public function category($slug)
    {
        $categoryName = $slug == 'data-science' ? 'Data Science' : 'Network Security';
        
        return view('category', [
            'title' => $categoryName,
            'posts' => Post::where('category', $categoryName)->latest()->get()
        ]);
    }

    public function writerPosts($writer_name)
    {
        $name = str_replace('-', ' ', ucwords($writer_name));
    
        $posts = Post::where('writer', $name)->latest()->get();

        return view('writer-detail', [
            'title' => 'Posts by ' . $name,
            'writerName' => $name,
            'posts' => $posts
        ]);
    }

    /**
     * Detail Page
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        return view('detail', [
            'title' => $post->title,
            'post' => $post
        ]);
    }

    public function popular(Request $request)
    {
        $allPopularPosts = Post::latest()->take(6)->get(); 
        
        $currentPage = $request->input('page', 1); 

        $perPage = 3;
        $offset = ($currentPage - 1) * $perPage;

        $postsForPage = $allPopularPosts->slice($offset, $perPage);

        return view('popular', [
            'title' => 'Popular Articles',
            'posts' => $postsForPage,
            'currentPage' => (int) $currentPage, 
            'totalPages' => ceil($allPopularPosts->count() / $perPage),
        ]);
    }

}