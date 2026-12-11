<?php
namespace App\Controllers;
use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    private const CATEGORIES = [
        'sports' => 'Sports',
        'entertainment' => 'Entertainment',
        'world' => 'Across the World',
    ];

    public function index()
    {
        return view('news/list', [
            'title' => 'Latest News',
            'articles' => (new ArticleModel())->orderBy('published_at', 'DESC')->findAll(4),
        ]);
    }

    public function category(string $slug)
    {
        if (!isset(self::CATEGORIES[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('news/list', [
            'title' => self::CATEGORIES[$slug],
            'articles' => (new ArticleModel())->where('category', self::CATEGORIES[$slug])->orderBy('published_at', 'DESC')->findAll(),
        ]);
    }

    public function article(string $id)
    {
        $article = (new ArticleModel())->find($id);
        if (!$article) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('news/article', ['title' => $article['title'], 'article' => $article]);
    }

    public function search()
    {
        $query = $this->request->getGet('q');
        $query = is_string($query) ? trim($query) : '';
        $articles = [];
        $error = '';
        if (mb_strlen($query) > 100) {
            $error = 'Please use 100 characters or fewer.';
        } elseif ($query !== '') {
            $articles = (new ArticleModel())->groupStart()
                ->like('title', $query)->orLike('body', $query)->orLike('category', $query)
                ->groupEnd()->orderBy('published_at', 'DESC')->findAll();
        }
        return view('news/search', compact('query', 'articles', 'error') + ['title' => 'Search News']);
    }
}
