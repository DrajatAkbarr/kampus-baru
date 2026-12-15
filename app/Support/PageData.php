<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;

class PageData
{
    public static function from(LengthAwarePaginator $page, callable $map): array
    {
        return [
            'data' => $page->getCollection()->map($map)->values()->all(),
            'links' => collect($page->linkCollection())->map(fn (array $link) => [
                'label' => html_entity_decode(strip_tags((string) $link['label'])),
                'url' => $link['url'],
                'active' => $link['active'],
            ])->values()->all(),
            'from' => $page->firstItem(),
            'to' => $page->lastItem(),
            'total' => $page->total(),
            'page' => $page->currentPage(),
            'last' => $page->lastPage(),
        ];
    }
}
