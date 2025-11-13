<?php

namespace App\Exports;

use App\Models\Post;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PostsExport implements FromCollection, WithHeadings
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        return Post::where('user_id', $this->userId)
            ->select('id', 'content', 'created_at')
            ->get();
    }

    public function headings(): array
    {
        return ['ID', 'Content', 'Created At'];
    }
}
