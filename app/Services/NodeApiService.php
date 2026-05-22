<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;

class NodeApiService {
    protected string $baseUrl;

    public function __construct() {
        $this->baseUrl = config('api.node.url');
    }
}
