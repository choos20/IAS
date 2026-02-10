<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderByDesc('date_posted')->get();
        return view('news', compact('news'));
    }

    public function create()
    {
        return view('add_news');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $data['date_posted'] = now();
        News::create($data);
        return redirect()->route('news.index')->with('status', 'News posted.');
    }

    public function edit(News $news)
    {
        return view('edit_news', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $news->update($data);
        return redirect()->route('news.index')->with('status', 'News updated.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')->with('status', 'News deleted.');
    }
}
