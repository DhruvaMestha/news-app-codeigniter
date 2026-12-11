<?php
namespace App\Models;
use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';
    protected $allowedFields = ['title', 'category', 'summary', 'body', 'image', 'image_alt', 'published_at'];
}
