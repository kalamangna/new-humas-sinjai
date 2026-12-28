<?php

namespace App\Controllers\Frontend;

use App\Services\Content\PostService;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\PostCategoryModel;
use App\Models\CarouselSlideModel;

class Home extends BaseController
{
    private const MIN_INDEXABLE_TAG_POSTS = 3;

    protected $postService;

    public function __construct()
    {
        $this->postService = new PostService();
    }

    public function index(): string
    {
        $data['posts'] = $this->postService->getPublicPosts()['posts'];
        $data['slides'] = (new CarouselSlideModel())->orderBy('slide_order', 'ASC')->findAll();
        $data['popular_posts'] = $this->postService->getPopularPosts(6);

        // Fetch Program Prioritas
        $data['program_posts'] = [];
        $catModel = new CategoryModel();
        $progParent = $catModel->where('slug', 'program-prioritas')->first();
        if ($progParent) {
            $childCats = $catModel->where('parent_id', $progParent['id'])->findAll();
            $catIds = array_merge([$progParent['id']], array_column($childCats, 'id'));
            
            $pcModel = new PostCategoryModel();
            $pIds = array_column($pcModel->whereIn('category_id', $catIds)->findAll(), 'post_id');
            if (!empty($pIds)) {
                $pModel = new \App\Models\PostModel();
                $progs = $pModel->whereIn('posts.id', $pIds)->where('status', 'published')->orderBy('posts.published_at', 'DESC')->limit(3)->findAll();
                $data['program_posts'] = $pModel->withCategoriesAndTags($progs);
            }
        }

        $data['trending_tags'] = (new TagModel())->getPopularTags(10);

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Beranda';

        return view('frontend/home/index', $data);
    }

    public function post($slug = null)
    {
        $post = $this->postService->getPostBySlug((string)$slug);

        if (empty($post)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cannot find the post: ' . $slug);
        }

        $data = [
            'post'          => $post,
            'tags'          => $post['tags'],
            'recent_posts'  => $this->postService->getRecentPosts(5),
            'popular_posts' => $this->postService->getPopularPosts(5),
            'related_posts' => (new \App\Models\PostModel())->getRelatedNewsOptimized(
                $post['id'],
                array_column($post['categories'] ?? [], 'id'),
                $post['title'],
                4,
                array_column($post['tags'] ?? [], 'id')
            )
        ];

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = $post['title'];
        $data['seo']['description'] = limit_char((string) ($post['content'] ?? ''), 160);
        $tagNames = array_filter(array_column($post['tags'] ?? [], 'name'));
        $data['seo']['keywords'] = !empty($tagNames) ? implode(', ', $tagNames) : $this->seoData['keywords'];
        
        // Use media helper for OG image resolution with fallback to thumbnail
        $data['seo']['image'] = getOgImage(($post['slug'] ?? '') . '.jpg', $post['thumbnail'] ?? '');
        
        $data['seo']['type'] = 'article';

        return view('frontend/posts/detail', $data);
    }

    public function category($slug)
    {
        $categoryModel = new CategoryModel();
        $category = $categoryModel->where('slug', $slug)->first();

        if (empty($category)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cannot find the category: ' . $slug);
        }

        $childCategories = $categoryModel->where('parent_id', $category['id'])->orderBy('name', 'ASC')->findAll();
        $result = $this->postService->getAdminPosts(['category' => $category['id'], 'status' => 'published'], 12);

        $data = [
            'category'        => $category,
            'childCategories' => $childCategories,
            'posts'           => $result['posts'],
            'pager'           => $result['pager'],
        ];

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Kategori: ' . $category['name'];
        $data['seo']['description'] = 'Telusuri semua berita dalam kategori ' . $category['name'] . ' di Humas Sinjai.';
        $data['seo']['keywords'] = $category['name'] . ', Berita Sinjai, Humas Sinjai';
        $data['seo']['type'] = 'website';
        if (!empty($result['posts'][0]['thumbnail'])) {
            $data['seo']['image'] = getOgImage(($result['posts'][0]['slug'] ?? '') . '.jpg', $result['posts'][0]['thumbnail']);
        }
        if (empty($result['posts'])) {
            $data['seo']['robots'] = 'noindex, follow';
        }

        return view('frontend/categories/detail', $data);
    }

    public function tag($slug)
    {
        $tag = (new TagModel())->where('slug', $slug)->first();

        if (empty($tag)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cannot find the tag: ' . $slug);
        }

        $postTagModel = new \App\Models\PostTagModel();
        $postIds = array_column($postTagModel->where('tag_id', $tag['id'])->findAll(), 'post_id');

        $data['posts'] = [];
        $data['pager'] = null;

        if (!empty($postIds)) {
            $postModel = new \App\Models\PostModel();
            $posts = $postModel->whereIn('posts.id', $postIds)->where('status', 'published')->orderBy('posts.published_at', 'DESC')->paginate(12);
            $data['posts'] = $postModel->withCategoriesAndTags($posts);
            $data['pager'] = $postModel->pager;
        }

        $data['tag'] = $tag;
        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Tag: ' . $tag['name'];
        $data['seo']['description'] = 'Telusuri semua berita dengan tag ' . $tag['name'] . ' di Humas Sinjai.';
        $data['seo']['keywords'] = $tag['name'] . ', Berita Sinjai, Humas Sinjai';
        $data['seo']['type'] = 'website';
        if (!empty($data['posts'][0]['thumbnail'])) {
            $data['seo']['image'] = getOgImage(($data['posts'][0]['slug'] ?? '') . '.jpg', $data['posts'][0]['thumbnail']);
        }
        $totalPublishedPosts = $data['pager'] ? (int) $data['pager']->getTotal() : count($data['posts']);
        if ($totalPublishedPosts < self::MIN_INDEXABLE_TAG_POSTS) {
            $data['seo']['robots'] = 'noindex, follow';
        }

        return view('frontend/tags/detail', $data);
    }

    public function search()
    {
        $query = (string)$this->request->getGet('q');
        $query = trim(strip_tags($query));
        if (mb_strlen($query) < 3) {
            return redirect()->back()->with('error', 'Kata kunci pencarian minimal harus 3 karakter.');
        }

        $posts = $this->postService->searchPosts($query);

        $data = [
            'posts'       => $posts,
            'query'       => $query,
        ];

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Hasil pencarian untuk: ' . $query;
        $data['seo']['robots'] = 'noindex, follow';

        return view('frontend/search/results', $data);
    }

    public function posts()
    {
        $result = $this->postService->getPublicPosts(12);
        
        $data = [
            'posts'       => $result['posts'],
            'pager'       => $result['pager'],
        ];

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Semua Berita';
        $data['seo']['description'] = 'Kumpulan berita dan informasi resmi Pemerintah Kabupaten Sinjai terbaru dan terpercaya.';
        $data['seo']['type'] = 'website';

        return view('frontend/posts/index', $data);
    }

    public function categories()
    {
        $categoryModel = new CategoryModel();
        $allCategories = $categoryModel
            ->select('categories.*, COUNT(posts.id) as post_count')
            ->join('post_categories', 'post_categories.category_id = categories.id', 'left')
            ->join('posts', 'posts.id = post_categories.post_id AND posts.status = "published"', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();

        $categories = [];
        $subCategories = [];

        foreach ($allCategories as $category) {
            if ($category['parent_id'] === null) {
                $categories[] = $category;
            } else {
                $subCategories[$category['parent_id']][] = $category;
            }
        }

        $data = [
            'categories' => $categories,
            'subCategories' => $subCategories,
        ];

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Semua Kategori';
        $data['seo']['description'] = 'Daftar kategori berita dan publikasi Pemerintah Kabupaten Sinjai.';
        $data['seo']['type'] = 'website';

        return view('frontend/categories/index', $data);
    }

    public function tags()
    {
        $tagModel = new TagModel();
        $now = date('Y-m-d H:i:s');
        $data = [
            'tags' => $tagModel
                ->select('tags.*, COUNT(posts.id) as post_count')
                ->join('post_tags', 'post_tags.tag_id = tags.id')
                ->join('posts', 'posts.id = post_tags.post_id')
                ->where('posts.status', 'published')
                ->where('posts.published_at <=', $now)
                ->groupBy('tags.id')
                ->having('COUNT(posts.id) >=', self::MIN_INDEXABLE_TAG_POSTS)
                ->orderBy('post_count', 'DESC')
                ->orderBy('tags.name', 'ASC')
                ->findAll(),
        ];

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Semua Tag';
        $data['seo']['description'] = 'Daftar topik dan tag berita Pemerintah Kabupaten Sinjai.';
        $data['seo']['type'] = 'website';

        return view('frontend/tags/index', $data);
    }

    public function rss()
    {
        $postModel = new \App\Models\PostModel();
        $posts = $postModel->where('status', 'published')->orderBy('published_at', 'DESC')->limit(20)->findAll();

        $this->response->setHeader('Content-Type', 'application/rss+xml');

        $data = [
            'posts' => $posts,
        ];

        return view('frontend/rss/index', $data);
    }

    public function sitemap()
    {
        $postModel = new \App\Models\PostModel();
        $categoryModel = new CategoryModel();
        $tagModel = new TagModel();
        $profileModel = new \App\Models\ProfileModel();

        $now = date('Y-m-d H:i:s');
        $data = [
            'posts' => $postModel
                ->where('status', 'published')
                ->where('published_at <=', $now)
                ->orderBy('published_at', 'DESC')
                ->findAll(),
            'categories' => $categoryModel
                ->select('categories.name, categories.slug')
                ->join('post_categories', 'post_categories.category_id = categories.id')
                ->join('posts', 'posts.id = post_categories.post_id')
                ->where('posts.status', 'published')
                ->where('posts.published_at <=', $now)
                ->groupBy('categories.id')
                ->orderBy('categories.name', 'ASC')
                ->findAll(),
            'tags' => $tagModel
                ->select('tags.name, tags.slug')
                ->join('post_tags', 'post_tags.tag_id = tags.id')
                ->join('posts', 'posts.id = post_tags.post_id')
                ->where('posts.status', 'published')
                ->where('posts.published_at <=', $now)
                ->groupBy('tags.id')
                ->having('COUNT(posts.id) >=', self::MIN_INDEXABLE_TAG_POSTS)
                ->orderBy('tags.name', 'ASC')
                ->findAll(),
            'profiles'   => $profileModel
                ->whereIn('type', ['bupati', 'wakil-bupati', 'sekda'])
                ->where('slug IS NOT NULL')
                ->where('slug !=', '')
                ->findAll(),
        ];

        $this->response->setHeader('Content-Type', 'application/xml');
        return view('frontend/sitemap/index', $data);
    }

    public function programPrioritas()
    {
        $categoryModel = new CategoryModel();
        $parentCategory = $categoryModel->where('slug', 'program-prioritas')->first();

        if (empty($parentCategory)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cannot find the category: program-prioritas');
        }

        $childCategories = $categoryModel->where('parent_id', $parentCategory['id'])->findAll();
        $childCategoryIds = array_column($childCategories, 'id');

        $postModel = new \App\Models\PostModel();
        $data['posts'] = [];
        $data['pager'] = null;

        if (!empty($childCategoryIds)) {
            $postCategoryModel = new PostCategoryModel();
            $postIds = array_column($postCategoryModel->whereIn('category_id', $childCategoryIds)->findAll(), 'post_id');

            if (!empty($postIds)) {
                $posts = $postModel->whereIn('posts.id', $postIds)->getPosts(false, true);
                $data['posts'] = $postModel->withCategoriesAndTags($posts);
                $data['pager'] = $postModel->pager;
            }
        }

        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Program Prioritas';
        $data['seo']['description'] = 'Program prioritas Pemerintah Kabupaten Sinjai.';

        return view('frontend/pages/program_prioritas', $data);
    }

    public function error404()
    {
        $this->response->setStatusCode(404);
        $data['seo'] = $this->seoData;
        $data['seo']['title'] = 'Halaman Tidak Ditemukan';
        $data['seo']['robots'] = 'noindex, nofollow';
        return view('errors/html/error_404_frontend', $data);
    }
}