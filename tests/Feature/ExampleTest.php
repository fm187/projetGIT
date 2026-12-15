<?php

it('redirects guests to registration from the home page', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('register'));
});
