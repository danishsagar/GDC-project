<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{


        public function index(){
            $articles = Article::all();
            return view('admin.article.index', compact('articles'));
        }

        public function create(){
            return view('admin.article.create');
        }


        public function store(Request $request){
            $request->validate([
                'title' => 'required',
                'content' => 'required',
            ]);

            Article::create([
                'title' => $request->title,
                'content' => $request->content,
                'user_id' => Auth::id(),
            ]);

           return redirect()->route('admin.article.index')->with('success', 'Article created successfully.');
        }



        public function edit(Article $article){
            return view('admin.article.edit', compact('article'));
        }


        public function update(Request $request, Article $article){
           $request->validate([
             'title' => 'required',
            'content' => 'required',
             'description' => 'nullable',
            ]);

            $article->update([
                'title' => $request->title,
                'content' => $request->content,
                'description' => $request->description,
            ]);

            return redirect()->route('admin.article.index')->with('success', 'Article updated successfully.');
        }

        public function destroy(Article $article){
            $article->delete();
           return redirect()->route('admin.article.index')->with('success', 'Article deleted successfully.');
        }



}