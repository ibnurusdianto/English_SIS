<?php

test('guest visiting root is redirected to login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('login page renders successfully', function () {
    $this->get(route('login'))->assertOk();
});
