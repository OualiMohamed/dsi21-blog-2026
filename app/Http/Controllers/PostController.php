<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Récupérer la liste des utilisateurs pour le dropdown
        $authors = User::all();
        // Récupérer les catégories pour le dropdown
        $categories = Category::all();
        return view('posts.create', compact('authors', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        // The validation rules are defined in a separate method for reusability
        $request->validate($this->validationRules());

        // Récupérer l'image téléchargée et la stocker dans le dossier public/posts
        $image = Storage::disk('public')->put('posts', $request->file('image'));

        // Create a new post
        $newPost = new Post();

        // Set the post attributes from the request
        $newPost->title = $request->input('title');
        $newPost->content = $request->input('content');
        $newPost->image = $image; // Store the image path in the database
        $newPost->user_id = $request->input('user_id'); // Assuming the form has a dropdown for selecting the author
        $newPost->category_id = $request->input('category_id'); // Assuming the form has a dropdown for selecting the category

        // Save the new post to the database
        $newPost->save();
        // Redirect to the posts index page with a success message
        return redirect()->route('posts.show', $newPost->id)->with('success', 'Post created successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::with('category', 'user', 'tags')->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Récupérer le post à éditer
        $post = Post::findOrFail($id);
        // Récupérer la liste des utilisateurs pour le dropdown
        $authors = User::all();
        // Récupérer les catégories pour le dropdown
        $categories = Category::all();
        return view('posts.edit', compact('post', 'authors', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validate the incoming request data
        $request->validate($this->validationRules());

        // Récupérer le post à mettre à jour
        $post = Post::findOrFail($id);

        // Récupérer l'image téléchargée et la stocker dans le dossier public/posts
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            $oldImage = $post->image;
            if (Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($post->image);
            }
            // Stocker la nouvelle image
            $newImage = Storage::disk('public')->put('posts', $request->file('image'));
            $post->image = $newImage; // Update the image path in the database
        }
        // Update the post attributes from the request
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->user_id = $request->input('user_id'); // Assuming the form has a dropdown for selecting the author
        $post->category_id = $request->input('category_id'); // Assuming the form has a dropdown for selecting the category

        // Save the updated post to the database
        $post->save();

        // Redirect to the post show page with a success message
        return redirect()->route('posts.show', $post->id)->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Récupérer le post à supprimer
        $post = Post::findOrFail($id);

        // Supprimer l'image associée au post si elle existe
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        // Supprimer le post de la base de données
        $post->delete();

        // Rediriger vers la page d'index des posts avec un message de succès
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }

    // validation rules for creating/updating a post
    private function validationRules()
    {
        return [
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validate that the uploaded file is an image and limit the size to 2MB
        ];
    }
}
