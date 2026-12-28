<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'parent_id'];

    protected $afterInsert = ['clearCategoriesCache'];
    protected $afterUpdate = ['clearCategoriesCache'];
    protected $afterDelete = ['clearCategoriesCache'];

    protected function clearCategoriesCache(array $data): array
    {
        cache()->delete('global_categories');
        return $data;
    }

    public function getAllWithDetails(array $filters = [])
    {
        $builder = $this->select('categories.*, p.name as parent_name')
            ->join('categories p', 'p.id = categories.parent_id', 'left')
            ->select('(SELECT COUNT(*) FROM post_categories WHERE category_id = categories.id) as post_count');

        if (!empty($filters['search'])) {
            $builder->like('categories.name', $filters['search']);
        }

        // We want a flattened hierarchical order: Parent A, Child A1, Child A2, Parent B...
        $builder->orderBy('COALESCE(categories.parent_id, categories.id)', 'ASC', false);
        $builder->orderBy('categories.parent_id', 'ASC'); 
        $builder->orderBy('categories.name', 'ASC');

        return $builder->findAll();
    }

    public function getHierarchical()
    {
        $allCategories = $this->orderBy('name', 'ASC')->findAll();
        $categories = [];

        foreach ($allCategories as $category) {
            if ($category['parent_id'] === null) {
                $children = [];
                foreach ($allCategories as $subCategory) {
                    if ($subCategory['parent_id'] == $category['id']) {
                        $children[] = $subCategory;
                    }
                }
                $category['children'] = $children;
                $categories[] = $category;
            }
        }

        return $categories;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublishedWithCountForApi(): array
    {
        $now = date('Y-m-d H:i:s');

        $rows = $this->db->table('categories')
            ->select('categories.id, categories.name, categories.slug, categories.parent_id, COUNT(DISTINCT posts.id) as post_count')
            ->join('post_categories', 'post_categories.category_id = categories.id')
            ->join('posts', 'posts.id = post_categories.post_id')
            ->where('posts.status', 'published')
            ->where('posts.published_at <=', $now)
            ->groupBy('categories.id')
            ->having('COUNT(DISTINCT posts.id) >=', 1)
            ->orderBy('categories.name', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(static fn (array $row): array => [
            'id' => (int) $row['id'],
            'name' => $row['name'],
            'slug' => $row['slug'],
            'parent_id' => $row['parent_id'] !== null ? (int) $row['parent_id'] : null,
            'post_count' => (int) $row['post_count'],
        ], $rows);
    }
}
