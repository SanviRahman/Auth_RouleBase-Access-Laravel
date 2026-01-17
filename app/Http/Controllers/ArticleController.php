<?php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArticleController extends Controller
{
    // Show list of articles
    public function index()
    {
        $articles = Article::orderBy('created_at', 'ASC')->paginate(10);
        return view('articles.list', compact('articles'));
    }

    // Show create form
    public function create()
    {
        return view('articles.create');
    }

    // Store new article
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'   => 'required|min:3|max:200',
            'content' => 'required|min:10',
            'author'  => 'required|min:3|max:100',
        ]);

        if ($validator->passes()) {
            Article::create([
                'title'   => $request->title,
                'content' => $request->content,
                'author'  => $request->author,
            ]);

            return redirect()->route('articles.index')->with('success', 'Article created successfully.');
        }

        return redirect()->route('articles.create')->withErrors($validator)->withInput();
    }

    // Show edit form
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }

    // Update article
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title'   => 'required|min:3|max:200',
            'content' => 'required|min:10',
            'author'  => 'required|min:3|max:100',
        ]);

        if ($validator->passes()) {
            $article->update([
                'title'   => $request->title,
                'content' => $request->content,
                'author'  => $request->author,
            ]);

            return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
        }

        return redirect()->route('articles.edit', $id)->withErrors($validator)->withInput();
    }

    // Delete article
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
