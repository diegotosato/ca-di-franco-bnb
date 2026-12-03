<?php

test('the root redirects to the homepage', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('home'));
});
