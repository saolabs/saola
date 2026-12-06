<?php

test('item editor renders through Laravel SSR with initial users list and modal markup', function () {
    $response = $this->get('/vn/examples/item-editor');
    $response->assertOk();
    $response->assertSee('Modal Editor &amp; Quản lý Item.', false);
    $response->assertSee('Nguyễn Văn An');
    $response->assertSee('an.nguyen@saola.dev');
    $response->assertSee('Trần Thị Bình');
    $response->assertSee('Lê Hoàng Cường');
    $response->assertSee('Tổng:');
    $response->assertSee('Thêm người dùng');
    $response->assertSee('Đảo thứ tự');

    // Verify English route
    $enResponse = $this->get('/examples/item-editor');
    $enResponse->assertOk();
    $enResponse->assertSee('Modal Editor &amp; Item Management.', false);
    $enResponse->assertSee('Total:');
    $enResponse->assertSee(__('site.item_editor_page.hero.btn_add', [], 'en'));
});

test('item editor json response returns users payload', function () {
    $response = $this->getJson('/examples/item-editor', [
        'X-Sao-Response' => 'json',
    ]);

    $response->assertOk();
    $data = $response->json();
    expect($data['data']['users'])->toHaveCount(3);
    expect($data['data']['users'][0]['name'])->toBe('Nguyễn Văn An');
});
