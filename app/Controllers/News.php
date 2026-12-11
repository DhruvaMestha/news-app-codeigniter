<?php
namespace App\Controllers;
use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    private const IMAGES = [
        'sports.jpg' => 'Woodland trail',
        'music.jpg' => 'Photographer with a camera',
        'world.jpg' => 'Paris',
        'running.jpg' => 'Mountains',
    ];

    public function publish()
    {
        if (!session()->has('user_id')) {
            return redirect()->to(site_url('login'))->with('error', 'Please log in to publish news.');
        }
        return view('news/publish', [
            'title' => 'Publish News', 'categories' => self::CATEGORIES,
            'images' => self::IMAGES, 'errors' => [], 'data' => [],
        ]);
    }

    public function store()
    {
        if (!session()->has('user_id')) {
            return redirect()->to(site_url('login'))->with('error', 'Please log in to publish news.');
        }
        $data = $this->request->getPost();
        $rules = [
            'title' => 'required|max_length[255]',
            'category' => 'required|in_list[sports,entertainment,world]',
            'summary' => 'required|max_length[500]',
            'body' => 'required|max_length[10000]',
            'image' => 'required|in_list[sports.jpg,music.jpg,world.jpg,running.jpg]',
        ];
        if (!$this->validateData($data, $rules)) {
            return view('news/publish', [
                'title' => 'Publish News', 'categories' => self::CATEGORIES,
                'images' => self::IMAGES, 'errors' => $this->validator->getErrors(),
                'data' => array_filter($data, 'is_string'),
            ]);
        }
        $article = [
            'title' => $data['title'], 'category' => self::CATEGORIES[$data['category']],
            'summary' => $data['summary'], 'body' => $data['body'],
            'image' => $data['image'], 'image_alt' => self::IMAGES[$data['image']],
            'published_at' => date('Y-m-d'),
        ];
        $id = (new ArticleModel())->insert($article);
        if (!$id) {
            return view('news/publish', [
                'title' => 'Publish News', 'categories' => self::CATEGORIES,
                'images' => self::IMAGES, 'errors' => ['Unable to publish. Please try again.'],
                'data' => $data,
            ]);
        }
        return redirect()->to(site_url('article/' . $id))->with('success', 'Your news has been published.');
    }

    private const CATEGORIES = [
        'sports' => 'Sports',
        'entertainment' => 'Entertainment',
        'world' => 'Across the World',
    ];

    public function index()
    {
        return view('news/list', [
            'title' => 'Latest News',
            'articles' => (new ArticleModel())->orderBy('published_at', 'DESC')->orderBy('id', 'DESC')->findAll(4),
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
