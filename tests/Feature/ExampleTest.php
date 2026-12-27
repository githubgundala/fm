<?php

test('redirects guests to the login page', function () {
    $this->get('/')->assertRedirect('/login');
});
