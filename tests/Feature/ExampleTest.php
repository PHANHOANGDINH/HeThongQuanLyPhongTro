<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Chưa đăng nhập mà vào trang chủ thì bị chuyển về trang đăng nhập.
    public function test_chua_dang_nhap_bi_chuyen_ve_trang_dang_nhap(): void
    {
        $this->get('/')->assertRedirect('/dang-nhap');
    }
}
